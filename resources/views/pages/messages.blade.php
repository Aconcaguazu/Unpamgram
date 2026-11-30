@extends('layouts.app')
@section('title', 'Unpamgram - Messages')

@section('content')
<div class="flex w-full h-[calc(100dvh-56px)] md:h-screen overflow-hidden bg-navy-bg">

    <!-- Panel Daftar Percakapan -->
    <section class="{{ request()->filled('user') ? 'hidden md:flex' : 'flex' }} w-full md:w-[360px] h-full border-r border-navy-border flex-col bg-navy-bg shrink-0">
        <div class="px-5 pt-4 pb-3 flex justify-between items-center border-b border-navy-border">
            <div class="flex items-center gap-2 text-base font-bold">
                <a href="{{ route('home') }}" class="md:hidden mr-1 text-slate-300"><i class="fa-solid fa-arrow-left"></i></a>
                <span>{{ Auth::user()->username }}</span>
            </div>
            <span class="text-[11px] text-unpam-blue font-semibold">DM Internal UNPAM</span>
        </div>

        <div class="flex-1 overflow-y-auto divide-y divide-navy-border/40">
            @forelse($contacts as $contact)
            <a href="{{ route('messages', ['user' => $contact->username]) }}"
               class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-white/5 {{ $activeUser && $activeUser->id === $contact->id ? 'bg-white/10' : '' }}">
                <img src="{{ $contact->avatar_url }}" alt="{{ $contact->username }}" class="w-12 h-12 rounded-full object-cover shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-100 truncate">{{ $contact->name }}</span>
                        <span class="text-[10px] text-slate-500 shrink-0">{{ $contact->prodi }}</span>
                    </div>
                    <div class="text-xs text-slate-400 truncate mt-0.5">
                        @if($contact->last_message)
                            {{ $contact->last_message->sender_id === Auth::id() ? 'Kamu: ' : '' }}
                            {{ $contact->last_message->body ?: '📎 Mengirim lampiran foto' }}
                        @else
                            Mulai obrolan dengan {{ '@' . $contact->username }}
                        @endif
                    </div>
                </div>
                @if($contact->unread_count > 0)
                    <span class="bg-unpam-blue text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shrink-0">{{ $contact->unread_count }}</span>
                @endif
            </a>
            @empty
            <div class="p-8 text-center text-xs text-slate-400">
                Belum ada mahasiswa lain yang terdaftar.
            </div>
            @endforelse
        </div>
    </section>

    <!-- Area Ruang Chat -->
    <main class="{{ request()->filled('user') ? 'flex' : 'hidden md:flex' }} flex-1 flex-col h-full bg-navy-bg">
        @if($activeUser)
        <header class="h-14 md:h-[60px] border-b border-navy-border flex justify-between items-center px-4 md:px-5 shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('messages') }}" class="md:hidden text-slate-200 text-lg mr-1">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <a href="{{ route('profile.user', $activeUser->username) }}" class="flex items-center gap-3">
                    <img src="{{ $activeUser->avatar_url }}" alt="{{ $activeUser->name }}" class="w-9 h-9 rounded-full object-cover">
                    <div>
                        <div class="text-xs font-semibold text-white">{{ $activeUser->name }}</div>
                        <div class="text-[11px] text-slate-400">{{ '@' . $activeUser->username }} • {{ $activeUser->prodi }}</div>
                    </div>
                </a>
            </div>
        </header>

        @if($errors->any())
            <div class="mx-4 mt-3 p-2.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <div id="chatMessagesBody" class="flex-1 p-4 md:p-5 overflow-y-auto flex flex-col gap-2.5">
            @forelse($messages as $msg)
                @php $isMe = $msg->sender_id === Auth::id(); @endphp
                <div class="max-w-[78%] sm:max-w-[60%] flex flex-col {{ $isMe ? 'self-end items-end' : 'self-start items-start' }}">
                    @if($msg->attachment)
                        <img src="{{ asset('storage/' . $msg->attachment) }}" alt="Attachment" class="w-56 rounded-xl border border-navy-border mb-1">
                    @endif
                    @if($msg->body)
                        <div class="{{ $isMe ? 'bg-unpam-blue text-white rounded-br-sm' : 'bg-navy-card border border-navy-border text-slate-100 rounded-bl-sm' }} px-4 py-2.5 rounded-2xl text-xs md:text-sm leading-relaxed break-words">
                            {{ $msg->body }}
                        </div>
                    @endif
                    <span class="text-[10px] text-slate-500 mt-1">{{ $msg->created_at->format('H:i') }}</span>
                </div>
            @empty
                <div class="my-auto text-center text-xs text-slate-400">
                    Kirim pesan pertama ke <strong class="text-white">{{ $activeUser->name }}</strong>
                </div>
            @endforelse
        </div>

        <footer class="p-3 md:p-4 shrink-0 border-t border-navy-border/50">
            <form id="chatSendForm" action="{{ route('messages.send', $activeUser) }}" method="POST" enctype="multipart/form-data"
                  class="flex items-center border border-navy-border rounded-full px-4 py-2 bg-navy-search gap-3">
                @csrf
                <label class="cursor-pointer text-slate-300 hover:text-unpam-blue shrink-0" title="Kirim Foto">
                    <i class="fa-regular fa-image text-base"></i>
                    <input type="file" id="chatAttachmentInput" name="attachment" accept="image/*" class="hidden">
                </label>
                <input type="text" id="chatBodyInput" name="body" autocomplete="off" placeholder="Tulis pesan ke {{ $activeUser->username }}..."
                       class="flex-1 bg-transparent border-none text-slate-100 text-xs md:text-sm outline-none">
                <button type="submit" id="chatSubmitBtn" class="text-unpam-blue font-semibold text-xs hover:text-white shrink-0">Kirim</button>
            </form>
        </footer>
        @else
        <div class="m-auto text-center text-xs text-slate-400">
            Pilih mahasiswa di sebelah kiri untuk mulai berkirim pesan.
        </div>
        @endif
    </main>
</div>

@push('scripts')
<script>
    const chatBody = document.getElementById('chatMessagesBody');
    if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;

    const chatForm = document.getElementById('chatSendForm');
    const chatAttachment = document.getElementById('chatAttachmentInput');
    const chatInput = document.getElementById('chatBodyInput');
    const chatSubmitBtn = document.getElementById('chatSubmitBtn');

    chatAttachment?.addEventListener('change', () => {
        if (chatAttachment.files.length > 0) {
            if (chatSubmitBtn) chatSubmitBtn.textContent = 'Mengirim...';
            chatForm.submit();
        }
    });

    chatForm?.addEventListener('submit', (e) => {
        if (!chatInput.value.trim() && (!chatAttachment || chatAttachment.files.length === 0)) {
            e.preventDefault();
            return;
        }
        if (chatSubmitBtn) {
            chatSubmitBtn.textContent = 'Mengirim...';
            chatSubmitBtn.disabled = true;
        }
    });
</script>
@endpush
@endsection