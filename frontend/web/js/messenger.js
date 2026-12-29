(() => {
    'use strict';
    const root = document.querySelector('.asue-messenger');
    if (!root) return;
    const $ = selector => root.querySelector(selector);
    const config = JSON.parse(root.dataset.config);
    const icon = name => `<svg aria-hidden="true"><use href="#ms-i-${name}"/></svg>`;
    const escape = value => String(value ?? '').replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character]));
    const safeUrl = value => {
        try {
            const url = new URL(value, location.href);
            return url.origin === location.origin && ['http:', 'https:'].includes(url.protocol) ? url.href : '';
        } catch { return ''; }
    };
    const avatar = person => {
        const image = (person.image && safeUrl(person.image)) || '/images/icons/user-avatar.png';
        return `<div class="avatar" style="background:#f0e1e6;color:#8e1930" aria-hidden="true"><img src="${escape(image)}" alt=""></div>`;
    };
    const time = value => {
        const date = new Date(String(value).replace(' ', 'T'));
        return Number.isNaN(date.valueOf()) ? '' : date.toLocaleTimeString('hy-AM', {hour:'2-digit',minute:'2-digit'});
    };
    let chats = [], selected = null, messages = [], files = [], filter = 'all';
    let hasMore = false, beforeId = null, loadingHistory = false, sending = false, selectionVersion = 0;
    let choices = [], results = [], resultIndex = -1, kind = 'private', memberTarget = null;
    let searchTimer, searchRequest, searchVersion = 0, listVersion = 0;
    const drafts = new Map();
    const wide = matchMedia('(min-width:1280px)');

    async function request(url, data, options = {}) {
        const headers = {'Accept':'application/json','X-Requested-With':'XMLHttpRequest'};
        const init = {credentials:'same-origin',headers,...options};
        if (data !== undefined) {
            const body = data instanceof FormData ? data : new FormData();
            if (!(data instanceof FormData)) Object.entries(data).forEach(([key,value]) => {
                if (Array.isArray(value)) value.forEach(item => body.append(`${key}[]`, item));
                else body.append(key, value);
            });
            body.set(yii.getCsrfParam(), yii.getCsrfToken());
            init.method = 'POST'; init.body = body;
        }
        const response = await fetch(url, init);
        const type = response.headers.get('content-type') || '';
        if (!type.includes('application/json')) throw new Error('Մուտք գործեք կրկին կամ թարմացրեք էջը։');
        const payload = await response.json();
        if (!response.ok || payload.success === false) {
            const details = Object.values(payload.errors || {}).flat().filter(value => typeof value === 'string');
            throw new Error(details.join(' ') || payload.message || 'Հարցումը չհաջողվեց։ Փորձեք կրկին։');
        }
        return payload;
    }
    const api = (action, data, options) => request(config.api + action, data, options);
    function showError(error) { $('#chat-error').textContent = error.message; $('#chat-error').hidden = false; }
    function clearError() { $('#chat-error').hidden = true; }
    function updateComposer() {
        $('#message-input').disabled = !selected || sending || loadingHistory;
        $('.send').disabled = !selected || sending || loadingHistory;
        $('#attach').disabled = !selected || sending;
        const characters = Array.from($('#message-input').value);
        if (characters.length > 255) $('#message-input').value = characters.slice(0,255).join('');
        $('#message-count').textContent = Math.min(characters.length,255);
        const input = $('#message-input'); input.style.height = '39px';
        input.style.height = Math.max(39, Math.min(input.scrollHeight,125)) + 'px';
    }
    function renderList() {
        const query = $('#search').value.trim().toLocaleLowerCase();
        $('#all-count').textContent = chats.reduce((sum,chat) => sum + chat.unread,0) || '';
        const list = $('#chat-list'); list.replaceChildren();
        let total = 0;
        for (const type of ['group','private']) {
            const matches = chats.filter(chat => chat.type === type && (filter === 'all' || filter === type) && chat.name.toLocaleLowerCase().includes(query));
            if (!matches.length) continue;
            const label = document.createElement('div'); label.className = 'section-label';
            label.innerHTML = `${type === 'group' ? 'ԽՄԲԵՐ' : 'ԱՆՁՆԱԿԱՆ ԶՐՈՒՅՑՆԵՐ'}<span>${matches.length}</span>`; list.append(label);
            matches.forEach(chat => {
                const button = document.createElement('button'); button.className = `chat-row${selected?.id === chat.id ? ' active' : ''}`;
                button.dataset.chat = chat.id; button.setAttribute('aria-pressed',String(selected?.id === chat.id));
                const last = chat.lastMessage;
                const preview = last ? (last.senderId === config.self.id ? 'Դուք՝ ' : '') + (last.text || 'Կցված ֆայլ') : 'Սկսեք զրույցը';
                button.innerHTML = `${avatar(chat)}<div class="chat-copy"><div class="chat-top"><span class="chat-name">${escape(chat.name)}</span><span class="chat-time">${time(last?.createdAt)}</span></div><div class="chat-preview"><p>${escape(preview)}</p>${chat.unread ? `<span class="unread">${chat.unread}</span>` : ''}</div></div>`;
                button.addEventListener('click',() => openChat(chat.id)); list.append(button); total++;
            });
        }
        if (!total) list.innerHTML = '<p class="empty">Զրույց չի գտնվել։</p>';
    }
    async function refreshList() {
        const version = ++listVersion;
        const data = await api('list');
        if (version !== listVersion) return;
        chats = data.chats;
        const current = chats.find(chat => chat.id === selected?.id);
        if (current) { selected = {...selected,...current}; renderDetails(); }
        renderList();
    }
    async function syncSelected() {
        if (!selected || sending || loadingHistory || document.hidden) return;
        const id = selected.id, version = selectionVersion;
        const data = await api('history',{conversationId:id});
        if (version !== selectionVersion) return;
        const recent = new Map(data.messages.map(message => [message.id,message]));
        const oldestRecent = Math.min(...data.messages.map(message => message.id));
        messages = data.messages.length ? [...messages.filter(message => message.id < oldestRecent),...recent.values()].sort((a,b) => a.id-b.id) : [];
        selected = data.chat; renderMessages(); renderDetails();
    }
    function fileMarkup(file) {
        const url = safeUrl(file.url);
        return `<div class="message-file"><span class="file-icon">${icon('file')}</span><div class="file-copy"><strong>${url ? `<a href="${escape(url)}" target="_blank" rel="noopener">${escape(file.name)}</a>` : escape(file.name)}</strong><small>Կցված ֆայլ</small></div></div>`;
    }
    function renderMessages(preserveScroll = false) {
        const log = $('#messages'), oldHeight = log.scrollHeight, oldTop = log.scrollTop;
        log.replaceChildren();
        if (hasMore) {
            const older = document.createElement('button'); older.type = 'button'; older.className = 'load-older';
            older.textContent = 'Նախորդ հաղորդագրությունները'; older.disabled = loadingHistory;
            older.addEventListener('click',loadOlder); log.append(older);
        }
        if (!messages.length) log.innerHTML += '<p class="empty">Գրեք առաջին հաղորդագրությունը։</p>';
        let day = '';
        messages.forEach(message => {
            const currentDay = String(message.createdAt || '').split(' ')[0];
            if (day !== currentDay) {
                const divider = document.createElement('div'); divider.className = 'date-divider'; divider.textContent = currentDay;
                log.append(divider); day = currentDay;
            }
            const mine = message.senderId === config.self.id;
            const row = document.createElement('div'); row.className = `message${mine ? ' mine' : ''}`; row.dataset.messageId = message.id;
            row.innerHTML = `${mine ? '' : avatar(message.user)}<div class="message-content">${!mine && selected.type === 'group' ? `<p class="sender">${escape(message.user.name)}</p>` : ''}${message.text ? `<div class="bubble">${escape(message.text)}</div>` : ''}${message.files.map(file => `<div class="bubble">${fileMarkup(file)}</div>`).join('')}<div class="message-meta"><time>${escape(time(message.createdAt))}</time>${mine ? '<span>Ուղարկված</span><button type="button" class="message-delete">Ջնջել</button>' : ''}</div></div>`;
            row.querySelector('.message-delete')?.addEventListener('click',() => deleteMessage(message)); log.append(row);
        });
        log.scrollTop = preserveScroll ? oldTop + log.scrollHeight - oldHeight : log.scrollHeight;
    }
    function renderDetails() {
        const box = $('#details-content');
        if (!selected) { box.innerHTML = '<p class="empty">Ընտրեք զրույցը։</p>'; return; }
        const shared = messages.flatMap(message => message.files);
        box.innerHTML = `<div class="group-profile">${avatar(selected)}<h3>${escape(selected.name)}</h3><p>${selected.type === 'group' ? 'Խմբային' : 'Անձնական'} զրույց</p></div><div class="details-label">Մասնակիցներ<span>${selected.members.length}</span></div>${selected.members.map(person => `<div class="member">${avatar(person)}<div class="member-name">${escape(person.name)}<small>${person.id === config.self.id ? 'Դուք' : escape(person.role)}</small></div></div>`).join('')}${selected.canAddMembers ? '<button type="button" class="add-members" data-add-members>+ Ավելացնել մասնակիցներ</button>' : ''}<div class="details-label">Բեռնված ֆայլեր<span>${shared.length}</span></div>${shared.map(file => `<div class="shared-file">${fileMarkup(file)}</div>`).join('') || '<p class="group-description">Այս հաղորդագրություններում ֆայլեր չկան։</p>'}`;
        if (selected.canRemovePrivate) box.insertAdjacentHTML('beforeend','<button type="button" class="add-members" data-remove-private>Ջնջել անձնական զրույցը</button>');
    }
    function setInfo(open) {
        if (wide.matches) { $('#workspace').classList.toggle('details-hidden',!open); $('#workspace').classList.remove('details-open'); }
        else $('#workspace').classList.toggle('details-open',open);
        $('#toggle-info').setAttribute('aria-expanded',String(open)); $('#details').inert = !open;
    }
    async function openChat(id, updateHistory = true) {
        if (sending) return;
        clearError();
        if (selected) drafts.set(selected.id,{text:$('#message-input').value,files});
        const version = ++selectionVersion;
        selected = chats.find(chat => chat.id === Number(id)) || null; messages = []; hasMore = false;
        files = drafts.get(Number(id))?.files || []; $('#message-input').value = drafts.get(Number(id))?.text || '';
        renderPending(); loadingHistory = true; updateComposer(); setInfo(false);
        $('#chat-title').textContent = selected?.name || 'Բեռնում…'; $('#chat-status').textContent = '';
        $('#header-avatar').innerHTML = selected ? avatar(selected) : '';
        $('#messages').innerHTML = '<p class="empty">Հաղորդագրությունները բեռնվում են…</p>';
        $('#workspace').classList.add('chat-open'); renderList(); renderDetails();
        try {
            const data = await api('history',{conversationId:id});
            if (version !== selectionVersion) return;
            selected = data.chat; messages = data.messages; hasMore = data.hasMore; beforeId = data.beforeId;
            $('#chat-title').textContent = selected.name; $('#header-avatar').innerHTML = avatar(selected);
            $('#chat-status').textContent = `${selected.members.length} մասնակից · ${selected.type === 'group' ? 'Խմբային' : 'Անձնական'} զրույց`;
            const index = chats.findIndex(chat => chat.id === selected.id); if (index >= 0) chats[index] = selected;
            renderMessages(); renderDetails(); renderList();
            if (updateHistory) {
                const url = new URL(location.href); url.searchParams.set('conversationId',selected.id); history.pushState({},'',url);
            }
        } catch (error) { if (version === selectionVersion) { selected = null; showError(error); $('#messages').innerHTML = '<p class="empty">Չհաջողվեց բեռնել զրույցը։</p>'; } }
        finally { if (version === selectionVersion) { loadingHistory = false; updateComposer(); } }
    }
    async function loadOlder() {
        if (loadingHistory || !hasMore || !selected) return;
        const id = selected.id, version = selectionVersion; loadingHistory = true; updateComposer();
        try {
            const data = await api('history',{conversationId:id,beforeId});
            if (version !== selectionVersion) return;
            const existing = new Set(messages.map(message => message.id));
            messages = [...data.messages.filter(message => !existing.has(message.id)),...messages];
            hasMore = data.hasMore; beforeId = data.beforeId; renderMessages(true); renderDetails();
        } catch (error) { if (version === selectionVersion) showError(error); }
        finally { if (version === selectionVersion) { loadingHistory = false; updateComposer(); $('.load-older')?.removeAttribute('disabled'); } }
    }
    function renderPending() {
        const box = $('#attachments'); box.replaceChildren(); box.hidden = !files.length;
        files.forEach((file,index) => {
            const chip = document.createElement('div'); chip.className = 'attachment-chip';
            const name = document.createElement('span'); name.textContent = file.name;
            const remove = document.createElement('button'); remove.type = 'button'; remove.textContent = '×';
            remove.setAttribute('aria-label',`Հեռացնել ${file.name}`); remove.disabled = sending;
            remove.addEventListener('click',() => { files.splice(index,1); renderPending(); }); chip.append(name,remove); box.append(chip);
        });
    }
    function normalizeSocket(data) {
        const object = data.messageObj;
        if (!object?.message || !object.user) return null;
        return {id:Number(object.message.id),conversationId:Number(object.message.conversation_id),senderId:Number(object.user.id),
            user:{id:Number(object.user.id),name:object.user.full_name || 'ՀՊՏՀ',image:object.user.image || null},
            text:object.message.message,createdAt:object.message.created_at,files:object.uploadedFiles || []};
    }
    function appendMessage(message) {
        if (messages.some(existing => existing.id === message.id)) return;
        messages.push(message); messages.sort((a,b) => a.id - b.id); renderMessages(); renderDetails();
    }
    $('#composer').addEventListener('submit',async event => {
        event.preventDefault(); if (!selected || sending || loadingHistory) return;
        clearError(); const text = $('#message-input').value.trim();
        if (Array.from(text).length < 1 || Array.from(text).length > 255) { showError(new Error('Հաղորդագրությունը պետք է պարունակի 1–255 նիշ։')); return; }
        const body = new FormData(); body.append('ConversationForm[message]',text); body.append('ConversationForm[conversationId]',selected.id);
        files.forEach(file => body.append('ConversationForm[files][]',file));
        const id = selected.id; sending = true; updateComposer(); renderPending();
        try {
            const data = await request(config.sendUrl,body);
            const message = normalizeSocket(data); if (!message) throw new Error('Սերվերի պատասխանը սխալ է։ Թարմացրեք զրույցը։');
            if (selected?.id === id) { $('#message-input').value = ''; files = []; drafts.delete(id); renderPending(); appendMessage(message); }
            // Reuse the connection already created by the site's socket.js.
            if (typeof socket !== 'undefined' && socket.connected) socket.emit('private-message',{userId:config.self.id,data});
            await refreshList();
        } catch (error) { showError(error); }
        finally { sending = false; updateComposer(); renderPending(); $('#message-input').focus(); }
    });
    async function deleteMessage(message) {
        if (!confirm('Ջնջե՞լ այս հաղորդագրությունը։')) return;
        try {
            await request(config.removeUrl,{messageId:message.id});
            messages = messages.filter(item => item.id !== message.id); renderMessages(); renderDetails();
            if (typeof socket !== 'undefined' && socket.connected) socket.emit('remove-message',{messageId:message.id});
            await refreshList();
        } catch (error) { showError(error); }
    }
    $('#message-input').maxLength = 510;
    $('#message-input').addEventListener('input',updateComposer);
    $('#message-input').addEventListener('keydown',event => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) { event.preventDefault(); $('#composer').requestSubmit(); }
    });
    $('#attach').addEventListener('click',() => $('#file-input').click());
    $('#file-input').addEventListener('change',event => {
        const additions = [...event.target.files]; event.target.value = '';
        if (files.length + additions.length > 10 || additions.some(file => file.size > 10*1024*1024 || !/\.(jpe?g|png|pdf|docx?|xlsx?)$/i.test(file.name))) {
            showError(new Error('Մինչև 10 ֆայլ, յուրաքանչյուրը՝ մինչև 10 ՄԲ։ Թույլատրվում են JPG, PNG, PDF, DOC, DOCX, XLS, XLSX։')); return;
        }
        files.push(...additions); renderPending();
    });
    function hideEmoji() { $('#emoji-picker').hidden = true; $('#emoji').setAttribute('aria-expanded','false'); }
    $('#emoji').addEventListener('click',() => { const picker = $('#emoji-picker'); picker.hidden = !picker.hidden; $('#emoji').setAttribute('aria-expanded',String(!picker.hidden)); });
    ['😊','✨','👍','❤️','🙏','📚'].forEach(emoji => {
        const button = document.createElement('button'); button.type = 'button'; button.textContent = emoji;
        button.addEventListener('click',() => { const input = $('#message-input'); if (Array.from(input.value).length + Array.from(emoji).length <= 255) input.setRangeText(emoji,input.selectionStart,input.selectionEnd,'end'); hideEmoji(); input.focus(); updateComposer(); }); $('#emoji-picker').append(button);
    });
    root.addEventListener('click',event => { if (!event.target.closest('#emoji,#emoji-picker')) hideEmoji(); });
    root.addEventListener('error',event => {
        const image = event.target;
        if (image instanceof HTMLImageElement && image.closest('.avatar') && !image.src.endsWith('/images/icons/user-avatar.png')) {
            image.src = '/images/icons/user-avatar.png';
        }
    },true);
    $('#search').addEventListener('input',renderList);
    root.querySelectorAll('[data-chat-filter]').forEach(button => button.addEventListener('click',() => {
        filter = button.dataset.chatFilter; root.querySelectorAll('[data-chat-filter]').forEach(other => { other.classList.toggle('active',other === button); other.setAttribute('aria-pressed',String(other === button)); }); renderList();
    }));
    $('#toggle-info').addEventListener('click',() => setInfo($('#toggle-info').getAttribute('aria-expanded') !== 'true'));
    $('#close-info').addEventListener('click',() => { setInfo(false); $('#toggle-info').focus(); });
    $('#details-scrim').addEventListener('click',() => setInfo(false)); wide.addEventListener('change',() => setInfo(false));
    $('#back').addEventListener('click',() => { $('#workspace').classList.remove('chat-open'); setInfo(false); });
    window.addEventListener('popstate',() => { const id = Number(new URL(location.href).searchParams.get('conversationId')); if (id) openChat(id,false); else $('#back').click(); });

    function cancelSearch() { clearTimeout(searchTimer); searchRequest?.abort(); searchRequest = null; searchVersion++; }
    function closeResults() { results = []; resultIndex = -1; $('#contact-results').replaceChildren(); $('#contact-results').hidden = true; $('#contact-search').setAttribute('aria-expanded','false'); $('#contact-search').removeAttribute('aria-activedescendant'); }
    function renderChoices() {
        const box = $('#selected-contacts'); box.replaceChildren();
        choices.forEach(person => {
            const chip = document.createElement('div'); chip.className = 'selected-contact';
            const name = document.createElement('span'); name.textContent = person.name;
            const remove = document.createElement('button'); remove.type = 'button'; remove.textContent = '×'; remove.setAttribute('aria-label',`Հեռացնել ${person.name}`);
            remove.addEventListener('click',() => { choices = choices.filter(other => other.id !== person.id); renderChoices(); $('#contact-search').focus(); }); chip.append(name,remove); box.append(chip);
        });
    }
    function choose(person) {
        choices = kind === 'private' ? [person] : [...choices.filter(other => other.id !== person.id),person];
        cancelSearch(); closeResults(); renderChoices(); $('#contact-search').value = ''; $('#contact-status').textContent = 'Ընտրված է։ Կարող եք որոնել այլ մասնակիցների։'; $('#dialog-error').textContent = ''; $('#contact-search').focus();
    }
    $('#contact-search').addEventListener('input',() => {
        cancelSearch(); closeResults(); const key = $('#contact-search').value.trim();
        if (key.length < 2) { $('#contact-status').textContent = 'Մուտքագրեք առնվազն 2 տառ։'; return; }
        const version = searchVersion; $('#contact-status').textContent = 'Որոնում…'; searchRequest = new AbortController(); const controller = searchRequest;
        searchTimer = setTimeout(async () => {
            try {
                const data = await api('search',{key},{signal:controller.signal});
                if (version !== searchVersion || !$('#new-dialog').open) return;
                const excluded = new Set([...choices.map(person => person.id),...(memberTarget?.members.map(person => person.id) || [])]);
                results = data.users.filter(person => !excluded.has(person.id));
                const box = $('#contact-results');
                results.forEach((person,index) => {
                    const row = document.createElement('div'); row.className = 'contact-result'; row.id = `ms-contact-${index}`; row.setAttribute('role','option'); row.setAttribute('aria-selected','false');
                    row.innerHTML = `${avatar(person)}<div><strong>${escape(person.name)}</strong><small>${escape(person.role)}</small></div><span>+</span>`;
                    row.addEventListener('mousedown',event => event.preventDefault()); row.addEventListener('click',() => choose(person)); box.append(row);
                });
                box.hidden = !results.length; $('#contact-search').setAttribute('aria-expanded',String(!!results.length)); $('#contact-status').textContent = results.length ? `${results.length} արդյունք · ընտրեք ցանկից` : 'Համապատասխան օգտատեր չի գտնվել։';
            } catch (error) { if (error.name !== 'AbortError' && version === searchVersion) $('#contact-status').textContent = error.message; }
        },280);
    });
    $('#contact-search').addEventListener('keydown',event => {
        if (['ArrowDown','ArrowUp'].includes(event.key)) {
            event.preventDefault(); if (!results.length) return;
            resultIndex = (resultIndex + (event.key === 'ArrowDown' ? 1 : -1) + results.length) % results.length;
            [...$('#contact-results').children].forEach((row,index) => row.setAttribute('aria-selected',String(index === resultIndex)));
            const row = $('#contact-results').children[resultIndex]; $('#contact-search').setAttribute('aria-activedescendant',row.id); row.scrollIntoView({block:'nearest'});
        } else if (event.key === 'Enter') { event.preventDefault(); if (resultIndex >= 0) choose(results[resultIndex]); }
        else if (event.key === 'Escape' && results.length) { event.preventDefault(); event.stopPropagation(); cancelSearch(); closeResults(); }
    });
    function setupDialog() {
        cancelSearch(); closeResults(); choices = []; renderChoices(); $('#contact-search').value = ''; $('#dialog-error').textContent = ''; $('#contact-status').textContent = 'Մուտքագրեք առնվազն 2 տառ։';
        $('.dialog-tabs').hidden = !!memberTarget; $('#group-name-label').hidden = kind !== 'group' || !!memberTarget; $('#group-name').required = kind === 'group' && !memberTarget;
        $('#dialog-title').textContent = memberTarget ? 'Ավելացնել մասնակիցներ' : 'Նոր զրույց'; $('#start-chat').textContent = memberTarget ? 'Ավելացնել մասնակիցներին →' : 'Սկսել զրույցը →';
        root.querySelectorAll('[data-kind]').forEach(button => { button.classList.toggle('active',button.dataset.kind === kind); button.setAttribute('aria-pressed',String(button.dataset.kind === kind)); });
    }
    $('#new-chat').hidden = !config.canCreate;
    $('#new-chat').addEventListener('click',() => { memberTarget = null; kind = 'private'; setupDialog(); $('#new-dialog').showModal(); $('#contact-search').focus(); });
    $('#details-content').addEventListener('click',event => { if (!event.target.closest('[data-add-members]')) return; memberTarget = selected; kind = 'group'; setupDialog(); $('#new-dialog').showModal(); $('#contact-search').focus(); });
    $('#details-content').addEventListener('click',async event => {
        if (!event.target.closest('[data-remove-private]') || !selected || sending) return;
        if (!confirm('Ջնջե՞լ այս անձնական զրույցը և նրա բոլոր հաղորդագրությունները։')) return;
        try {
            const id = selected.id; await api('remove-private',{conversationId:id});
            selectionVersion++; selected = null; messages = []; files = []; drafts.delete(id); hasMore = false;
            $('#message-input').value = ''; $('#chat-title').textContent = 'Ընտրեք զրույցը'; $('#chat-status').textContent = ''; $('#header-avatar').replaceChildren();
            $('#messages').innerHTML = '<p class="empty">Ընտրեք զրույցը ձախ ցանկից։</p>';
            renderPending(); renderDetails(); updateComposer(); setInfo(false); $('#workspace').classList.remove('chat-open');
            const url = new URL(location.href); url.searchParams.set('conversationId',0); history.replaceState({},'',url);
            await refreshList();
        } catch (error) { showError(error); }
    });
    root.querySelectorAll('[data-kind]').forEach(button => button.addEventListener('click',() => { kind = button.dataset.kind; setupDialog(); }));
    $('#close-dialog').addEventListener('click',() => $('#new-dialog').close()); $('#new-dialog').addEventListener('close',() => { cancelSearch(); closeResults(); });
    $('#new-form').addEventListener('submit',async event => {
        event.preventDefault(); if (!choices.length) { $('#dialog-error').textContent = 'Որոնեք և ընտրեք զրուցակիցներին։'; return; }
        const action = memberTarget ? 'add-members' : kind === 'group' ? 'create-group' : 'private';
        const data = memberTarget ? {conversationId:memberTarget.id,members:choices.map(person => person.id)} : kind === 'group' ? {name:$('#group-name').value.trim(),members:choices.map(person => person.id)} : {userId:choices[0].id};
        $('#start-chat').disabled = true;
        try { const result = await api(action,data); await refreshList(); await openChat(result.conversationId); $('#new-dialog').close(); $('#group-name').value = ''; }
        catch (error) { $('#dialog-error').textContent = error.message; }
        finally { $('#start-chat').disabled = false; }
    });
    root.addEventListener('keydown',event => { if (event.key === 'Escape') { hideEmoji(); setInfo(false); } });

    const header = document.querySelector('.module-header');
    if (header) new ResizeObserver(() => root.style.setProperty('--messenger-header-height',header.getBoundingClientRect().height+'px')).observe(header);
    function connectionState() {
        const connected = typeof socket !== 'undefined' && socket.connected;
        root.dataset.connected = String(connected);
        $('#connection-status').textContent = connected ? 'Միացված է' : 'Կապը վերականգնվում է…';
    }
    if (typeof socket !== 'undefined') {
        const notificationSound = new Audio('/sounds/notification-sound.mp3');
        socket.on('connect',() => { connectionState(); syncSelected().then(refreshList).catch(showError); }); socket.on('disconnect',connectionState);
        socket.on('message',async data => {
            const message = normalizeSocket(data); if (!message) return;
            if (message.senderId !== config.self.id && selected?.id !== message.conversationId) {
                notificationSound.play().catch(() => {});
            }
            if (selected?.id === message.conversationId && !loadingHistory) {
                appendMessage(message);
                // Mark incoming messages read through the authenticated history endpoint.
                if (!document.hidden) {
                    try { await api('history',{conversationId:selected.id}); } catch (error) { showError(error); }
                }
            }
            refreshList().catch(showError);
        });
        socket.on('remove-message',data => {
            if (messages.some(message => message.id === Number(data.messageId))) {
                messages = messages.filter(message => message.id !== Number(data.messageId));
                if (selected) { renderMessages(); renderDetails(); }
            }
            refreshList().catch(showError);
        });
    }
    document.addEventListener('visibilitychange',() => {
        if (!document.hidden) syncSelected().then(refreshList).catch(showError);
    });
    connectionState(); updateComposer(); setInfo(false);
    $('#chat-title').textContent = 'Ընտրեք զրույցը'; $('#messages').innerHTML = '<p class="empty">Ընտրեք զրույցը ձախ ցանկից կամ ստեղծեք նորը։</p>';
    refreshList().then(() => { if (config.conversationId) return openChat(config.conversationId,false); }).catch(showError);
})();
