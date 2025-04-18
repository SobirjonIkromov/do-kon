import './bootstrap';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

let count = 0;

Echo.channel('telegram-messages')
    .listen('.message.received', (e) => {
        count++;
        const badge = document.getElementById('notification-count');
        if (badge) {
            badge.innerText = count;
            badge.style.display = 'inline-block';
        }
    });
