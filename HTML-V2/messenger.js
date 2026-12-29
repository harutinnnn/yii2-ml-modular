(() => {
    'use strict';
    const $ = selector => document.querySelector(selector);
    const icon = name => `<svg aria-hidden="true"><use href="#i-${name}"/></svg>`;
    const escape = text => String(text).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const people = [
        {id:'anna',name:'Աննա Մարտիրոսյան',initials:'ԱՄ',color:'#e4e9f2',ink:'#68799b',role:'Դասախոս',online:true},
        {id:'davit',name:'Դավիթ Հարությունյան',initials:'ԴՀ',color:'#ece6dc',ink:'#a18a65',role:'Ուսանող',online:true},
        {id:'lilit',name:'Լիլիթ Ավետիսյան',initials:'ԼԱ',color:'#e8e4f2',ink:'#9480b0',role:'Ուսանող',online:false},
        {id:'support',name:'IT աջակցություն',initials:'IT',color:'#dceee6',ink:'#689681',role:'Աջակցության թիմ',online:true}
    ];
    const self = {name:'Մարիամ Սարգսյան',initials:'ՄՍ',color:'#f2e6e9',ink:'#8e1930',role:'Դուք',online:true};
    const message = (sender,text,time='10:24') => ({sender,text,time});
    const chats = [
        {id:'management',type:'group',name:'Կառավարման ամբիոն',initials:'ԿԱ',color:'#f0e1e6',ink:'#9a526a',unread:2,time:'10:42',members:['anna','davit','lilit'],description:'Կառավարման ամբիոնի ընդհանուր զրույցը։ Այստեղ կիսվում ենք ուսումնական նյութերով, հարցերով և կարևոր տեղեկություններով։',pin:'Գիտական ակտիվության տվյալները՝ մինչև օգոստոսի 22-ը։',messages:[message('anna','Բարի լույս, սիրելի՛ ուսանողներ։ ☀️\nԽնդրում եմ մինչև օգոստոսի 22-ը ներկայացնել գիտական ակտիվության տվյալները։','10:24'),message('anna','Հաշվետվության ձևանմուշը կարող եք գտնել փաստաթղթերի բաժնում։','10:25'),message('davit','Բարև Ձեզ։ Թիմային նախագծերի արդյունքները նո՞ւյնպես ներառենք։','10:31'),message('self','Բարի լույս։ Շնորհակալություն տեղեկության համար։\nԻմ հաշվետվությունը կուղարկեմ այսօր։','10:35'),message('anna','Այո՛, Դավիթ։ Կարող եք ներառել նաև թիմային նախագծերը՝ նշելով ձեր մասնակցությունը։','10:42')]},
        {id:'council',type:'group',name:'Ուսանողական խորհուրդ',initials:'ՈւԽ',color:'#e8e4f2',ink:'#8d79a7',unread:1,time:'09:48',members:['davit','lilit'],description:'Միջոցառումներ, նոր գաղափարներ և համալսարանական առօրյա։',pin:'Հանդիպում՝ ուրբաթ, ժամը 14:00-ին։',messages:[message('lilit','Ողջույն բոլորին։ Ուրբաթ օրվա հանդիպմանը քննարկելու ենք նոր միջոցառման ծրագիրը։','09:40'),message('davit','Ես կպատրաստեմ առաջարկների ցանկը։ Միացե՛ք ձեր գաղափարներով։ ✨','09:48')]},
        {id:'course',type:'group',name:'Կառավարում · 3-րդ կուրս',initials:'Կ3',color:'#dfebe9',ink:'#678d87',unread:0,time:'Երեկ',members:['davit','lilit'],description:'Մեր կուրսի զրույցը՝ դասերի, առաջադրանքների և փոխօգնության համար։',messages:[message('davit','Վաղվա սեմինարին պատրաստվե՞լ եք։ Ես հավաքել եմ քննարկման հարցերը։','16:20'),message('self','Այո՛, առաջին երկու թեման պատրաստ են։ Մնացածը միասին քննարկենք։','16:24')]},
        ...people.map((person,index)=>({id:person.id,type:'private',name:person.name,initials:person.initials,color:person.color,ink:person.ink,unread:index===0?1:0,time:['10:18','09:30','Երեկ','Երեկ'][index],members:[person.id],description:person.role,messages:index===0?[message('anna','Մարիամ ջան, բարև։ Դիտել եմ քո աշխատանքը, լավ առաջընթաց ունես։','10:12'),message('self','Շնորհակալություն։ Կարո՞ղ ենք վաղը քննարկել եզրափակիչ մասը։','10:15'),message('anna','Իհարկե։ Ժամը 12:00-ին հարմա՞ր է քեզ։','10:18')]:[message(person.id,['','Հանդիպե՞նք գրադարանում՝ նախագծի վրա աշխատելու։','Շնորհակալություն օգնության համար։ 🌿','Բարև Ձեզ։ Ինչո՞վ կարող ենք օգնել։'][index],index===1?'09:30':'16:10')]}))
    ];
    let selected=chats[0],filter='all',pending=[],dialogKind='private';
    let chosenContacts=[],contactResults=[],contactIndex=-1,searchTimer=null,searchRequest=null,searchVersion=0,memberTarget=null;
    const drafts=new Map();
    const urls=[];
    const wide=window.matchMedia('(min-width:1280px)');
    const avatar=(person,online=false)=>`<div class="avatar${online?' online':''}" style="background:${person.color};color:${person.ink}" aria-hidden="true">${escape(person.initials)}</div>`;
    const clock=()=>new Date().toLocaleTimeString('hy-AM',{hour:'2-digit',minute:'2-digit',hour12:false});
    function renderList(){
        const query=$('#search').value.trim().toLocaleLowerCase();
        const results=chats.filter(chat=>(filter==='all'||chat.type===filter)&&chat.name.toLocaleLowerCase().includes(query));
        $('#all-count').textContent=chats.reduce((sum,chat)=>sum+chat.unread,0)||'';
        $('#chat-list').replaceChildren();
        for(const type of ['group','private']){
            const matches=results.filter(chat=>chat.type===type);if(!matches.length)continue;
            const label=document.createElement('div');label.className='section-label';label.innerHTML=`${type==='group'?'ԽՄԲԵՐ':'ԱՆՁՆԱԿԱՆ ԶՐՈՒՅՑՆԵՐ'}<span>${matches.length}</span>`;$('#chat-list').append(label);
            matches.forEach(chat=>{
                const last=chat.messages.at(-1);const button=document.createElement('button');button.className=`chat-row${chat===selected?' active':''}`;button.dataset.chat=chat.id;button.setAttribute('aria-pressed',String(chat===selected));
                const preview=last?(last.sender==='self'?'Դուք՝ ':'')+(last.text||'Կցված ֆայլ'):'Սկսեք զրույցը';
                button.innerHTML=`${avatar(chat,chat.type==='private'&&people.find(p=>p.id===chat.id)?.online)}<div class="chat-copy"><div class="chat-top"><span class="chat-name">${escape(chat.name)}</span><span class="chat-time">${escape(chat.time)}</span></div><div class="chat-preview"><p>${escape(preview)}</p>${chat.unread?`<span class="unread" aria-label="${chat.unread} չկարդացված">${chat.unread}</span>`:''}</div></div>`;
                button.addEventListener('click',()=>openChat(chat));$('#chat-list').append(button);
            });
        }
        if(!results.length)$('#chat-list').innerHTML='<p class="empty">Զրույց չի գտնվել։ Փորձեք այլ անուն։</p>';
    }
    function fileMarkup(file){return `<div class="message-file"><span class="file-icon">${icon('file')}</span><div class="file-copy"><strong>${file.url?`<a href="${file.url}" download="${escape(file.name)}">${escape(file.name)}</a>`:escape(file.name)}</strong><small>${escape(file.size)} · Կցված ֆայլ</small></div></div>`;}
    function renderMessages(){
        const log=$('#messages');log.innerHTML='<div class="date-divider">Այսօր · Զրույցի նախադիտում</div>';
        if(!selected.messages.length){const empty=document.createElement('p');empty.className='empty';empty.textContent='Այստեղ սկսվում է ձեր զրույցը։ Գրեք առաջին հաղորդագրությունը։';log.append(empty);}
        selected.messages.forEach(item=>{
            const mine=item.sender==='self';const sender=mine?self:people.find(person=>person.id===item.sender)||people[0];
            const row=document.createElement('div');row.className=`message${mine?' mine':''}`;
            row.innerHTML=`${mine?'':avatar(sender)}<div class="message-content">${!mine&&selected.type==='group'?`<p class="sender">${escape(sender.name)}</p>`:''}<div class="bubble">${item.file?fileMarkup(item.file):escape(item.text)}</div><div class="message-meta"><time>${escape(item.time)}</time>${mine?'<span>Ավելացված</span>':''}</div></div>`;
            log.append(row);
        });
        log.scrollTop=log.scrollHeight;
    }
    function renderDetails(){
        const members=selected.members.map(id=>people.find(person=>person.id===id)).filter(Boolean);
        const files=selected.messages.filter(m=>m.file).map(m=>m.file);
        $('#details-content').innerHTML=`<div class="group-profile">${avatar(selected)}<h3>${escape(selected.name)}</h3><p>${selected.type==='group'?`${members.length+1} մասնակից · Ուսումնական խումբ`:'Անձնական զրույց'}</p></div><p class="group-description">${escape(selected.description)}</p><div class="details-label">${selected.type==='group'?'Մասնակիցներ':'Զրուցակից'}<span>${members.length+(selected.type==='group'?1:0)}</span></div>${members.map(person=>`<div class="member">${avatar(person)}<div class="member-name">${escape(person.name)}<small>${escape(person.role)}</small></div>${person.online?'<i aria-label="Առցանց"></i>':''}</div>`).join('')}${selected.type==='group'?`<div class="member">${avatar(self)}<div class="member-name">${self.name}<small>Դուք</small></div><i aria-label="Առցանց"></i></div>`:''}<div class="details-label">Ընդհանուր ֆայլեր<span>${files.length}</span></div>${files.length?files.map(file=>`<div class="shared-file"><span class="file-icon">${icon('file')}</span><div class="file-copy"><strong><a href="${file.url}" download="${escape(file.name)}">${escape(file.name)}</a></strong><small>${escape(file.size)}</small></div></div>`).join(''):'<p class="group-description">Կցված ֆայլերը կհայտնվեն այստեղ։</p>'}<p class="preview-note">ՀՊՏՀ · Ներքին հաղորդակցում<br>Այս նախադիտման հաղորդագրությունները չեն ուղարկվում այլ օգտատերերի։</p>`;
        if(selected.type==='group')$('#details-content .group-description').insertAdjacentHTML('afterend','<button type="button" class="add-members" data-add-members>+ Ավելացնել մասնակիցներ</button>');
    }
    function resizeInput(){const input=$('#message-input');input.style.height='39px';input.style.height=Math.max(39,Math.min(input.scrollHeight,125))+'px';}
    function renderPending(){const box=$('#attachments');box.replaceChildren();box.hidden=!pending.length;pending.forEach((file,index)=>{const chip=document.createElement('div');chip.className='attachment-chip';const name=document.createElement('span');name.textContent=file.name;const remove=document.createElement('button');remove.type='button';remove.textContent='×';remove.setAttribute('aria-label',`Հեռացնել ${file.name}`);remove.addEventListener('click',()=>{pending.splice(index,1);renderPending();});chip.append(name,remove);box.append(chip);});}
    function openChat(chat,showOnMobile=true){
        drafts.set(selected.id,{text:$('#message-input').value,files:pending});selected=chat;selected.unread=0;
        const draft=drafts.get(chat.id);pending=draft?.files||[];$('#message-input').value=draft?.text||'';renderPending();resizeInput();
        $('#header-avatar').innerHTML=avatar(chat);$('#chat-title').textContent=chat.name;
        const online=people.find(person=>person.id===chat.id)?.online;
        $('#chat-status').innerHTML=chat.type==='group'?`<i></i>${chat.members.length+1} մասնակից · Խմբային զրույց`:`${online?'<i></i>':''}${online?'Առցանց':'Վերջերս առցանց'}`;
        $('#pinned').hidden=!chat.pin;$('#pinned-text').textContent=chat.pin||'';
        if(showOnMobile)$('#workspace').classList.add('chat-open');setInfo(false);renderList();renderMessages();renderDetails();
    }
    function setInfo(open){if(wide.matches){$('#workspace').classList.toggle('details-hidden',!open);$('#workspace').classList.remove('details-open');}else{$('#workspace').classList.toggle('details-open',open);}$('#toggle-info').setAttribute('aria-expanded',String(open));$('#details').inert=!open;}
    $('#toggle-info').addEventListener('click',()=>setInfo($('#toggle-info').getAttribute('aria-expanded')!=='true'));
    $('#close-info').addEventListener('click',()=>{setInfo(false);$('#toggle-info').focus();});$('#details-scrim').addEventListener('click',()=>setInfo(false));
    wide.addEventListener('change',()=>setInfo(false));
    $('#back').addEventListener('click',()=>{$('#workspace').classList.remove('chat-open');setInfo(false);[...document.querySelectorAll('[data-chat]')].find(row=>row.dataset.chat===selected.id)?.focus();});
    $('#search').addEventListener('input',renderList);
    document.querySelectorAll('[data-chat-filter]').forEach(button=>button.addEventListener('click',()=>{filter=button.dataset.chatFilter;document.querySelectorAll('[data-chat-filter]').forEach(other=>{other.classList.toggle('active',other===button);other.setAttribute('aria-pressed',String(other===button));});renderList();}));
    $('#message-input').addEventListener('input',resizeInput);
    $('#message-input').addEventListener('keydown',event=>{if(event.key==='Enter'&&!event.shiftKey&&!event.isComposing){event.preventDefault();$('#composer').requestSubmit();}});
    $('#attach').addEventListener('click',()=>$('#file-input').click());
    $('#file-input').addEventListener('change',event=>{pending.push(...event.target.files);event.target.value='';renderPending();});
    function hideEmoji(){ $('#emoji-picker').hidden=true;$('#emoji').setAttribute('aria-expanded','false'); }
    $('#emoji').addEventListener('click',()=>{const box=$('#emoji-picker');box.hidden=!box.hidden;$('#emoji').setAttribute('aria-expanded',String(!box.hidden));});
    for(const emoji of ['😊','✨','👍','❤️','🙏','📚']){const button=document.createElement('button');button.type='button';button.textContent=emoji;button.setAttribute('aria-label',emoji);button.addEventListener('click',()=>{const input=$('#message-input');input.setRangeText(emoji,input.selectionStart,input.selectionEnd,'end');hideEmoji();input.focus();resizeInput();});$('#emoji-picker').append(button);}
    document.addEventListener('click',event=>{if(!event.target.closest('#emoji, #emoji-picker'))hideEmoji();});
    $('#composer').addEventListener('submit',event=>{
        event.preventDefault();const text=$('#message-input').value.trim();if(!text&&!pending.length)return;
        const time=clock();if(text)selected.messages.push(message('self',text,time));
        pending.forEach(file=>{const url=URL.createObjectURL(file);urls.push(url);selected.messages.push({sender:'self',time,file:{name:file.name,size:file.size<1024*1024?`${Math.max(1,Math.round(file.size/1024))} KB`:`${(file.size/1024/1024).toFixed(1)} MB`,url}});});
        selected.time=time;pending=[];$('#message-input').value='';drafts.delete(selected.id);resizeInput();renderPending();renderMessages();renderList();renderDetails();hideEmoji();$('#message-input').focus();
    });
    function cancelContactSearch(){clearTimeout(searchTimer);searchRequest?.abort();searchRequest=null;searchVersion++;$('#contact-results').removeAttribute('aria-busy');}
    function closeContactResults(){contactResults=[];contactIndex=-1;$('#contact-results').replaceChildren();$('#contact-results').hidden=true;$('#contact-search').setAttribute('aria-expanded','false');$('#contact-search').removeAttribute('aria-activedescendant');}
    function renderChosenContacts(){
        const box=$('#selected-contacts');box.replaceChildren();
        chosenContacts.forEach(person=>{const chip=document.createElement('div');chip.className='selected-contact';const name=document.createElement('span');name.textContent=person.name;const remove=document.createElement('button');remove.type='button';remove.textContent='×';remove.setAttribute('aria-label',`Հեռացնել ${person.name}`);remove.addEventListener('click',()=>{chosenContacts=chosenContacts.filter(other=>other.id!==person.id);renderChosenContacts();scheduleContactSearch();$('#contact-search').focus();});chip.append(name,remove);box.append(chip);});
    }
    function chooseContact(person){
        if(!people.some(other=>other.id===person.id))people.push(person);
        if(dialogKind==='private')chosenContacts=[person];else if(!chosenContacts.some(other=>other.id===person.id))chosenContacts.push(person);
        renderChosenContacts();cancelContactSearch();closeContactResults();$('#contact-search').value='';$('#contact-status').textContent=dialogKind==='group'?'Որոնեք և ավելացրեք հաջորդ մասնակցին։':'Զրուցակիցն ընտրված է։ Կարող եք սկսել զրույցը։';$('#dialog-error').textContent='';$('#contact-search').focus();
    }
    function showContactResults(users){
        closeContactResults();contactResults=users;const box=$('#contact-results');
        users.forEach((person,index)=>{const option=document.createElement('div');option.className='contact-result';option.id=`contact-option-${index}`;option.setAttribute('role','option');option.setAttribute('aria-selected','false');option.innerHTML=`${avatar(person)}<div><strong>${escape(person.name)}</strong><small>${escape(person.role)}</small></div><span aria-hidden="true">+</span>`;option.addEventListener('mousedown',event=>event.preventDefault());option.addEventListener('click',()=>chooseContact(person));box.append(option);});
        box.hidden=!users.length;$('#contact-search').setAttribute('aria-expanded',String(!!users.length));
        $('#contact-status').textContent=users.length?`${users.length} արդյունք · ընտրեք ցանկից`:'Համապատասխան օգտատեր չի գտնվել։';
    }
    async function searchContacts(query,version){
        searchRequest=new AbortController();const controller=searchRequest;
        try{
            const url=new URL(document.body.dataset.contactSearchUrl,location.href);url.searchParams.set('q',query);
            const response=await fetch(url,{signal:controller.signal,headers:{Accept:'application/json'},credentials:'same-origin'});
            if(!response.ok)throw new Error('Search request failed');const data=await response.json();
            if(data.success===false||!Array.isArray(data.users))throw new Error('Invalid search response');
            if(version!==searchVersion||!$('#new-dialog').open)return;
            const normalized=query.toLocaleLowerCase();const excluded=new Set([...chosenContacts.map(person=>person.id),...(memberTarget?.members||[])]);
            const users=data.users.filter(user=>user&&user.id!=null&&typeof user.name==='string').map(user=>({id:String(user.id),name:user.name,role:typeof user.role==='string'?user.role:[user.faculty,user.chair].filter(value=>typeof value==='string'&&value).join(' · ')||'ՀՊՏՀ',initials:user.name.trim().split(/\s+/).map(part=>part[0]).slice(0,2).join(''),color:'#e8e4f2',ink:'#8d79a7',online:false})).filter(user=>!excluded.has(user.id)&&user.name.toLocaleLowerCase().includes(normalized));
            showContactResults([...new Map(users.map(user=>[user.id,user])).values()].slice(0,10));
        }catch(error){if(error.name!=='AbortError'&&version===searchVersion){closeContactResults();$('#contact-status').textContent=location.protocol==='file:'?'AJAX որոնման համար բացեք էջը տեղական վեբ սերվերով։':'Որոնումը չհաջողվեց։ Փորձեք կրկին։';}}
        finally{if(version===searchVersion)$('#contact-results').removeAttribute('aria-busy');}
    }
    function scheduleContactSearch(){
        cancelContactSearch();closeContactResults();const query=$('#contact-search').value.trim();
        if(query.length<2){$('#contact-status').textContent='Մուտքագրեք առնվազն 2 տառ։';return;}
        $('#contact-status').textContent='Որոնում…';$('#contact-results').setAttribute('aria-busy','true');const version=searchVersion;
        searchTimer=setTimeout(()=>searchContacts(query,version),280);
    }
    function renderContacts(){
        cancelContactSearch();closeContactResults();chosenContacts=[];renderChosenContacts();$('#contact-search').value='';$('#contact-status').textContent='Մուտքագրեք առնվազն 2 տառ։';
        $('#group-name-label').hidden=dialogKind!=='group'||!!memberTarget;$('#group-name').required=dialogKind==='group'&&!memberTarget;
        $('#contact-label').textContent=dialogKind==='group'?'Գտեք և ավելացրեք մասնակիցներին':'Գտեք զրուցակցին';
        $('#dialog-title').textContent=memberTarget?'Ավելացնել մասնակիցներ':'Նոր զրույց';$('.dialog-tabs').hidden=!!memberTarget;
        $('#start-chat').textContent=memberTarget?'Ավելացնել մասնակիցներին →':'Սկսել զրույցը →';$('#dialog-error').textContent='';
        document.querySelectorAll('[data-kind]').forEach(button=>{button.classList.toggle('active',button.dataset.kind===dialogKind);button.setAttribute('aria-pressed',String(button.dataset.kind===dialogKind));});
    }
    $('#contact-search').addEventListener('input',scheduleContactSearch);
    $('#contact-search').addEventListener('keydown',event=>{
        if(event.key==='ArrowDown'||event.key==='ArrowUp'){
            event.preventDefault();if(!contactResults.length)return;
            contactIndex=(contactIndex+(event.key==='ArrowDown'?1:-1)+contactResults.length)%contactResults.length;
            [...$('#contact-results').children].forEach((option,index)=>option.setAttribute('aria-selected',String(index===contactIndex)));
            const option=$('#contact-results').children[contactIndex];$('#contact-search').setAttribute('aria-activedescendant',option.id);option.scrollIntoView({block:'nearest'});
        }else if(event.key==='Enter'){event.preventDefault();if(contactIndex>=0)chooseContact(contactResults[contactIndex]);}
        else if(event.key==='Escape'&&!$('#contact-results').hidden){event.preventDefault();event.stopPropagation();cancelContactSearch();closeContactResults();}
    });
    $('#new-chat').addEventListener('click',()=>{memberTarget=null;dialogKind='private';renderContacts();$('#new-dialog').showModal();$('#contact-search').focus();});
    $('#close-dialog').addEventListener('click',()=>$('#new-dialog').close());$('#new-dialog').addEventListener('close',()=>{cancelContactSearch();closeContactResults();});
    $('#details-content').addEventListener('click',event=>{if(!event.target.closest('[data-add-members]'))return;memberTarget=selected;dialogKind='group';renderContacts();$('#new-dialog').showModal();$('#contact-search').focus();});
    document.querySelectorAll('[data-kind]').forEach(button=>button.addEventListener('click',()=>{dialogKind=button.dataset.kind;renderContacts();}));
    $('#new-form').addEventListener('submit',event=>{event.preventDefault();const members=chosenContacts.map(person=>person.id);if(!members.length){$('#dialog-error').textContent='Որոնեք և ցանկից ընտրեք առնվազն մեկ զրուցակից։';return;}let chat;
        if(memberTarget){memberTarget.members=[...new Set([...memberTarget.members,...members])];chat=memberTarget;}
        else if(dialogKind==='private'){const person=chosenContacts[0];chat=chats.find(chat=>chat.type==='private'&&chat.id===person.id);if(!chat){chat={...person,type:'private',unread:0,time:clock(),members:[person.id],description:person.role,messages:[]};chats.unshift(chat);}}
        else{const name=$('#group-name').value.trim();if(!name){$('#dialog-error').textContent='Մուտքագրեք խմբի անվանումը։';return;}chat={id:'group-'+Date.now(),type:'group',name,initials:name.slice(0,2).toUpperCase(),color:'#e8e4f2',ink:'#8d79a7',members,unread:0,time:clock(),description:'Ձեր նոր խումբը՝ գաղափարների և քննարկումների համար։',messages:[]};chats.unshift(chat);}
        filter='all';$('#search').value='';document.querySelector('[data-chat-filter="all"]').click();openChat(chat);$('#new-dialog').close();$('#group-name').value='';$('#message-input').focus();
    });
    document.addEventListener('keydown',event=>{if(event.key==='Escape'){hideEmoji();setInfo(false);}});
    window.addEventListener('beforeunload',()=>urls.forEach(url=>URL.revokeObjectURL(url)));
    openChat(selected,false);if(wide.matches)setInfo(true);
})();
