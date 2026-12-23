// Send a message


const $el = $('#user-messages');

const messageLength = 255;

const coversationMessages = $('#conversation-messages');

function sendMessage(e, id) {

    const message = $('#chat-message');

    const formData = new FormData();
    formData.append('ConversationForm[message]', message.val().trim());
    formData.append('ConversationForm[conversationId]', parseInt(conversationId));

    const files = $('#message-attachments')[0].files;

    for (let i = 0; i < files.length; i++) {
        formData.append('ConversationForm[files][]', files[i]);
    }

    formData.append(
        yii.getCsrfParam(),
        yii.getCsrfToken()
    );


    if (parseInt(conversationId)) {

        if (id && message.val().trim().length > 3) {

            $.ajax({
                type: 'POST',
                url: '/' + lang + '/send-message',
                data: formData,
                dataType: 'json',
                // Required for FormData
                processData: false,
                contentType: false,

                beforeSend: function () {
                    $(e).prop('disabled', true);
                },

                success: function (data) {

                    if (data.success) {
                        message.val('');
                        $('.message-text-length span').html(0)
                        $('#message-attachments').val('');
                        $('#attachments').val('');

                        socket.emit('private-message', {
                            userId: userId,
                            data: data
                        });

                        addMessage(data);
                        $(e).prop('disabled', false);

                    } else {

                        if (Object.keys(data.errors).length) {
                            let message = '';

                            $.each(data.errors, function (key, value) {
                                if (key == 'files') {
                                    $.each(value, function (key1, val1) {
                                        message += `${val1}`;
                                    });
                                } else {
                                    message += `${value.join(', ')}`;
                                }

                            });
                            showMessageAlert(message);
                        }

                        if (data.message.length) {
                            showMessageAlert(`${data.message}`)
                        }
                    }
                },

                error: function (xhr) {
                    console.error('Upload error:', xhr.responseText);
                    $(e).prop('disabled', false);
                },

                complete: function () {
                    $(e).prop('disabled', false);
                }
            });


        } else {

            showMessageAlert('Minimum message lengt more 3 symbols');

        }
    } else {
        showMessageAlert('You are not choose the conversation!');
    }
}

socket.on('message', function (data) {

    showMessageNotification(data);
    if (data.messageObj.message.conversation_id == conversationId) {
        addMessage(data);
    } else {

    }
});


socket.on('remove-message', function (data) {
    $('[data-message-id=' + data.messageId + ']').slideUp(300)
    setTimeout(function (){
        $('[data-message-id=' + data.messageId + ']').remove()
    },310)
    console.log('remove-message', data)
});


function showMessageNotification(data) {
    let convId = data.messageObj.message.conversation_id;
    $(".converation-item[data-id=" + convId + "]").addClass('new-message')
    playNotificationSound();


}

function addMessage(data) {

    let files = "";

    if (data.messageObj.uploadedFiles) {

        files += '<div class="message-files">';
        data.messageObj.uploadedFiles.forEach(file => {
            files += '<div class="message-file-item">';
            files += ` <a href="${file.url}" target="_blank">`;
            files += `      <img src="${file.icon}" alt=""/>`;
            files += '</div>';
        })
        files += '</div>';
    }


    const currentUser = data.messageObj.user.id === userId;

    const avatarImg = `
        <div class="message-user-img">
            <img src="/images/icons/user-avatar.png" alt="">
        </div>
    `;
    let deleteIcon = '';
    if (currentUser) {
        deleteIcon = `<i class="fas fa-times-circle remove-conversation-message" onclick="removeMessage(this,${data.messageObj.message.id})"></i>`
    }

    $('#user-messages').append(
        `
        <div class="user-message-item not-read ${currentUser ? 'current-user' : ''}">
            ${avatarImg}
            ${deleteIcon}
             <div class="message-info flex flex-column">
                <div class="user-message-item-header">
                    <strong class="user-message-item-name">
                         ${data.messageObj.user.full_name}
                    </strong>
                    <div class="user-message-date">
                        ${data.messageObj.message.created_at}
                    </div>
                </div>
                <div>
                    <div>
                        ${data.messageObj.message.message}
                    </div>
                        ${files}
                </div>
             </div>
        </div>
        `
    );

    $('#user-messages').animate({
        scrollTop: $('#user-messages')[0].scrollHeight
    }, 500);
}


function showMessageAlert(message) {
    $(coversationMessages).html(message);
    $(coversationMessages).removeClass('hidden');
}

function removeMessage(e, messageId) {
    if (confirm('Are you sure?')) {

        $.ajax({
            type: 'POST',
            url: '/' + lang + '/remove-message',
            data: {
                messageId: messageId
            },
            dataType: 'json',
            beforeSend: function () {
                $(e).prop('disabled', true);
            },

            success: function (data) {

                if (data.success) {
                    $(e).closest('.user-message-item').remove();
                }

                socket.emit('remove-message', {
                    messageId: messageId,
                });
            },

            error: function (xhr) {
                console.error('Upload error:', xhr.responseText);
                $(e).prop('disabled', false);
            },

            complete: function () {
                $(e).prop('disabled', false);
            }
        });

    }
}


function removePrivateChat(e, converationId) {
    $(e).preventDefault();
    $(e).stopPropagation();
}


function openPrivateChat(e, userId) {

    if (confirm('Are you sure?')) {


        $.ajax({
            type: 'post',
            url: '/' + lang + '/find-and-create-private-chat',
            data: {
                userId: userId
            },
            dataType: 'json',
            beforeSend: function (data) {

            },
            success: function (data) {
                getConversations()
            },
            error: function (error) {

            }
        })

        clearSearhField($('.clear-user-search'))
    }
}


function diplayFindedUsers(usersList) {
    $('.users-suggest-list').html('')
    $.each(usersList, function (i, user) {

        $('.users-suggest-list').append(
            `
            <div class="find-user-item" onclick="openPrivateChat(this,${user.id})">
                <div>
                    ${user.name} 
                </div>
                <div>
                    ${user.faculty || ''} - ${user.chair || ''}
                </div>
                
            </div> 
            `
        )
    })
}


function clearSearhField(e) {
    $('.clear-user-search').addClass('d-none')
    $('.users-suggest-list').html('')
    $('#user-search-field').val('')
}


function getConversationMessages(convId, e) {
    $.ajax({
        type: 'get',
        url: '/' + lang + '/get-conversations/' + convId,
        dataType: 'html',
        beforeSend: function (data) {

        },
        success: function (data) {

            $('#messages-panel').html(data)

            $('.converation-item').removeClass('active')
            $(e).addClass('active')

            console.log(e)

            conversationId = convId;

            setTimeout(function () {
                $('#user-messages').animate({
                    scrollTop: $('#user-messages')[0].scrollHeight
                }, 500);
            }, 100)

            const url = new URL(window.location.href);
            url.searchParams.set('conversationId', convId);
            window.history.pushState({}, '', url);
        },
        error: function (error) {

        }

    })
}

function removeConversation(convId) {

    if (confirm('Are you sure?')) {

        $.ajax({
            type: 'get',
            url: '/' + lang + '/remove-conversation/' + convId,
            dataType: 'json',
            beforeSend: function (data) {

            },
            success: function (data) {


                $('#user-messages').html('')
                $('.converation-item').removeClass('active')

                conversationId = convId;

                const url = new URL(window.location.href);
                url.searchParams.set('conversationId', convId);
                window.history.pushState({}, '', url);

            },
            error: function (error) {

            }
        })
    }
}

function getConversations() {
    $.ajax({
        type: 'get',
        url: '/' + lang + '/get-user-conversations',
        dataType: 'html',
        beforeSend: function (data) {

        },
        success: function (data) {


            $('#user-private-and-group-chats').html(data)
            $('.converation-item').removeClass('active')

            // conversationId = 0;

            const url = new URL(window.location.href);
            url.searchParams.set('conversationId', 0);
            window.history.pushState({}, '', url);

        },
        error: function (error) {

        }
    });
}

let searchTimeout = null;
$(document).ready(function () {

    getConversations()
    setTimeout(function () {
        if (conversationId) {
            getConversationMessages(conversationId, $(".converation-item[data-id=" + conversationId + "]"))
        }
    }, 1500);

    $(document).on('click', '.remove-conversation-item', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const convId = $(this).closest('.converation-item').attr('data-id');
        removeConversation(convId);
    });

    $(document).on('click', '.converation-item', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('new-message');

        getConversationMessages($(this).attr('data-id'), this);


    });

    $(document).on('input','#user-search-field', function () {

        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }

        const searchKey = $(this).val();
        if (searchKey.length > 0) {

            $('.clear-user-search').removeClass('d-none');

            searchTimeout = setTimeout(function () {

                $.ajax({
                    type: 'post',
                    url: '/' + lang + '/find-user',
                    data: {
                        key: searchKey
                    },
                    dataType: 'json',
                    beforeSend: function (data) {

                    },
                    success: function (data) {

                        if (data.success) {
                            diplayFindedUsers(data.users)
                        }


                    },
                    error: function (error) {

                    }
                })


            }, 1000);
        }
    });


    $(document).on('input','#chat-message', function () {
        const messageLengthCurrent = $(this).val().length;
        if (messageLengthCurrent <= messageLength) {

            $('.message-text-length span').html(messageLengthCurrent);
        } else {
            $(this).val($(this).val().substr(0, messageLength));
            $('.message-text-length span').html(messageLength);
        }
    })


    $(document).on("keydown","#chat-message", function (e) {

        if (e.key === "Enter" && e.shiftKey) {
            e.preventDefault();

            sendMessage($('#send-message-btn'), conversationId);
        }
    });


})


const notificationSound = new Audio('/sounds/notification-sound.mp3');
notificationSound.volume = 1;

function playNotificationSound() {
    notificationSound.currentTime = 0;
    notificationSound.play().catch(console.warn);
}