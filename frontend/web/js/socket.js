const socket = io(`${window.location.protocol}//${window.location.hostname}:3001`, {
    reconnection: true
});

socket.on('connect', function () {
    console.log('Socket.IO connected');

    if (userId !== null) {
        socket.emit('join', userId);
    }
});

socket.on('broadcast', function (data) {
    console.log('Received:', data);
});

socket.on('notification', function (data) {
    console.log('Received:', data);
});


