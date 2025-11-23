@extends('layouts.user')

@section('content')

<style>
    .chat-area {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 5px 14px rgba(0,0,0,0.15);
        height: 78vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .chat-header {
        background-color: #2563eb;
        color: white;
        padding: 1rem 1.3rem;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .chat-messages {
        flex: 1;
        padding: 1.2rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f8fafc;
    }
    .chat-bubble {
        padding: 0.7rem 1rem;
        border-radius: 18px;
        max-width: 65%;
        word-wrap: break-word;
        font-size: 0.95rem;
        line-height: 1.4;
    }
    .from-user {
        background-color: #3b82f6;
        color: #ffffff;
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }
    .from-admin {
        background-color: #e5e7eb;
        color: #111827;
        align-self: flex-start;
        border-bottom-left-radius: 4px;
    }
    .chat-time {
        font-size: 0.7rem;
        opacity: 0.7;
        margin-top: 4px;
        text-align: right;
    }
    .chat-form {
        display: flex;
        gap: 0.6rem;
        padding: 1rem;
        background: #ffffff;
        border-top: 1px solid #e5e7eb;
    }
    .chat-form input[type="text"] {
        flex: 1;
        border-radius: 9999px;
        border: 1px solid #cbd5e1;
        padding: 0.55rem 1rem;
    }
    .chat-form button {
        background-color: #2563eb;
        color: white;
        border-radius: 9999px;
        padding: 0.55rem 1.2rem;
        border: none;
        font-weight: 600;
    }
    .chat-form button:hover {
        background-color: #1d4ed8;
    }

    .chatbot-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        background: #eff6ff;
        padding: 0.8rem 1rem;
        border-bottom: 1px solid #dbeafe;
    }
    .chatbot-buttons button {
        background: #bfdbfe;
        border: none;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        font-weight: 600;
        color: #1e3a8a;
    }
    .chatbot-buttons button:hover {
        background: #93c5fd;
    }
</style>

<div class="max-w-4xl mx-auto">
    <div class="chat-area">

        <div class="chat-header">💬 Chat dengan Admin</div>

        <div class="chatbot-buttons">
            <button onclick="askChatbot('Bagaimana status pesanan saya?')">📦 Cek Status Pesanan</button>
            <button onclick="askChatbot('Bagaimana cara membayar?')">💳 Cara Pembayaran</button>
            <button onclick="askChatbot('Bagaimana cara menghubungi admin?')">📞 Kontak Admin</button>
            <button onclick="askChatbot('Ada promo?')">🎁 Promo</button>
        </div>

        <div class="chat-messages" id="chat-box">
            @forelse ($messages as $msg)
                <div class="chat-bubble {{ $msg->sender_id === auth()->id() ? 'from-user' : 'from-admin' }}">
                    <div>{{ $msg->message }}</div>
                    <div class="chat-time">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            @empty
                <p class="text-gray-600 text-center mt-10">Belum ada pesan.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('user.chat.send') }}" class="chat-form">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $admin->id }}">
            <input type="text" name="message" placeholder="Tulis pesan..." required>
            <button type="submit">Kirim</button>
        </form>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    function askChatbot(question) {
        const userBubble = document.createElement('div');
        userBubble.className = 'chat-bubble from-user';
        userBubble.innerHTML = `<div>${question}</div>`;
        chatBox.appendChild(userBubble);

        fetch("{{ route('user.chat.send') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                receiver_id: "{{ $admin->id }}",
                message: question
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const botBubble = document.createElement('div');
                botBubble.className = 'chat-bubble from-admin';
                botBubble.innerHTML = `<div>${data.message}</div><div class="chat-time">${data.time}</div>`;
                chatBox.appendChild(botBubble);
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });
    }
</script>

@endsection
