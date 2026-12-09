<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Chat</title>
    <style>
        body { font-family: sans-serif; max-width: 640px; margin: 2rem auto; }
        #messages { border: 1px solid #ccc; height: 400px; overflow-y: auto; padding: .5rem; }
        form { display: flex; gap: .5rem; margin-top: .5rem; }
        input[name=body] { flex: 1; }
    </style>
</head>
<body>
    <h1>Chat</h1>
    <div id="messages"></div>

    <form id="form">
        <input name="username" placeholder="Nama" required maxlength="50">
        <input name="body" placeholder="Pesan" required maxlength="500">
        <button>Kirim</button>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/8.4.0/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.16.1/echo.iife.js"></script>
    <script>
        const list = document.getElementById('messages');
        const form = document.getElementById('form');

        function render(m) {
            const div = document.createElement('div');
            div.textContent = `${m.username}: ${m.body}`;
            list.appendChild(div);
            list.scrollTop = list.scrollHeight;
        }

        fetch('/api/messages').then(r => r.json()).then(items => items.forEach(render));

        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: @json(config('broadcasting.connections.reverb.key')),
            wsHost: window.location.hostname,
            wsPort: 8080,
            forceTLS: false,
            enabledTransports: ['ws'],
        });

        window.Echo.channel('chat').listen('.message.sent', render);

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(form));
            await fetch('/api/messages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data),
            });
            form.body.value = '';
        });
    </script>
</body>
</html>
