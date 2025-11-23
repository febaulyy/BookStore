@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="relative min-h-screen py-6 px-4">

    {{-- Tombol Dashboard --}}
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 rounded-lg shadow hover:bg-gray-200 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-800" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Dashboard
        </a>
    </div>

    {{-- Header Chat --}}
    <div class="w-full py-6 px-5 border-l-8 border-blue-600 rounded-r-3xl flex justify-between items-center bg-gray-50 mb-6">
        <div class="flex items-center gap-4">
            <div class="text-5xl">💬</div>
            <div>
                <h2 class="text-gray-800 text-2xl font-bold">Chat Admin</h2>
                <p class="text-gray-700/80">Kelola percakapan dengan user secara langsung.</p>
            </div>
        </div>
    </div>

    {{-- Container Chat --}}
    <div class="flex gap-6 h-[70vh]">

        {{-- Sidebar User --}}
        <div class="w-1/4 bg-white rounded-3xl shadow overflow-y-auto p-4">
            <h4 class="font-bold text-gray-700 mb-4">👥 Daftar User</h4>
            @foreach($users as $u)
                <a href="{{ route('user.chat', ['user_id' => $u->id]) }}"
                   class="flex justify-between items-center px-4 py-2 rounded-lg transition hover:bg-blue-50 {{ request('user_id') == $u->id ? 'bg-blue-100 font-semibold text-blue-700' : 'text-gray-800' }}">
                    <span>{{ $u->name }}</span>
                    @php
                        $unread = \App\Models\Message::where('sender_id', $u->id)
                            ->where('receiver_id', auth()->id())
                            ->where('is_read', false)
                            ->count();
                    @endphp
                    @if($unread > 0)
                        <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">{{ $unread }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Area Chat --}}
        <div class="flex-1 flex flex-col bg-white rounded-3xl shadow overflow-hidden">
            @if($selectedUser)
                <div class="bg-blue-600 text-white px-6 py-3 font-semibold flex items-center">
                    Chat dengan {{ $selectedUser->name }}
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3 flex flex-col" id="chat-box">
                    @forelse($messages as $msg)
                        <div class="p-3 rounded-2xl break-words max-w-[60%]
                            {{ $msg->sender_id == auth()->id() 
                                ? 'bg-blue-500 text-white self-end rounded-br-md' 
                                : 'bg-gray-200 text-gray-900 self-start rounded-bl-md' }}">
                            <div>{{ $msg->message }}</div>
                            <div class="text-xs mt-1 opacity-70 text-right">{{ $msg->created_at->format('H:i') }}</div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Belum ada pesan.</p>
                    @endforelse
                </div>

                <form action="{{ route('user.chat.send') }}" method="POST" class="flex p-4 gap-2 border-t border-gray-200">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}">
                    <input type="text" name="message" placeholder="Ketik pesan..." required
                        class="flex-1 px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">Kirim</button>
                </form>
            @else
                <div class="flex-1 flex items-center justify-center text-gray-500">
                    Pilih user di sebelah kiri untuk mulai chat.
                </div>
            @endif
        </div>

    </div>

</div>

<script>
    const chatBox = document.getElementById('chat-box');
    if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection
