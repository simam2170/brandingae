{{--
Premium Support Chat Component
Props: $chatMessagesUrl, $chatUnreadUrl, $chatSendUrl
--}}
<style>
    .chat-window {
        background: linear-gradient(145deg, #0f1117 0%, #151820 100%);
        border: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(99, 102, 241, 0.12);
    }

    .chat-bubble-admin {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.88);
    }

    .chat-bubble-user {
        background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
        color: #fff;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .chat-input {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.9);
        transition: border-color 0.2s;
    }

    .chat-input:focus {
        border-color: rgba(99, 102, 241, 0.5);
        outline: none;
    }

    .chat-input::placeholder {
        color: rgba(255, 255, 255, 0.25);
    }

    .fab-btn {
        background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
        box-shadow: 0 8px 30px rgba(99, 102, 241, 0.5), 0 0 0 0 rgba(99, 102, 241, 0.4);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .fab-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 40px rgba(99, 102, 241, 0.6);
    }

    .fab-btn:active {
        transform: scale(0.95);
    }

    .chat-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .chat-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .chat-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }
</style>

<div x-data="{
        open: false,
        messages: [],
        newMessage: '',
        sending: false,
        unread: 0,
        timerId: null,

        init() {
            this.checkUnread();
            this.timerId = setInterval(() => {
                if (this.open) { this.poll(); }
                else { this.checkUnread(); }
            }, 3500);
        },
        checkUnread() {
            fetch('{{ $chatUnreadUrl }}', { headers: {'X-Requested-With':'XMLHttpRequest'} })
                .then(r => r.json()).then(d => { this.unread = d.unread || 0; }).catch(() => {});
        },
        poll() {
            fetch('{{ $chatMessagesUrl }}', { headers: {'X-Requested-With':'XMLHttpRequest'} })
                .then(r => r.json()).then(d => {
                    this.messages = d.messages || [];
                    this.$nextTick(() => this.scrollDown());
                }).catch(() => {});
        },
        openChat() {
            this.open = true;
            this.unread = 0;
            fetch('{{ $chatMessagesUrl }}?open=true', { headers: {'X-Requested-With':'XMLHttpRequest'} })
                .then(r => r.json()).then(d => {
                    this.messages = d.messages || [];
                    this.$nextTick(() => this.scrollDown());
                }).catch(() => {});
        },
        send() {
            const msg = this.newMessage.trim();
            if (!msg || this.sending) return;
            this.sending = true;
            const csrf = document.querySelector('meta[name=csrf-token]');
            fetch('{{ $chatSendUrl }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf ? csrf.content : '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ message: msg })
            }).then(r => r.json()).then(() => {
                this.newMessage = '';
                this.sending = false;
                this.poll();
            }).catch(() => { this.sending = false; });
        },
        scrollDown() {
            const el = this.$refs.body;
            if (el) el.scrollTop = el.scrollHeight;
        },
        isAdmin(m) { return m.sender_type && m.sender_type.includes('Admin'); },
        fmt(ts) {
            if (!ts) return '';
            return new Date(ts).toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
        }
    }" class="fixed bottom-6 right-6 z-[9999]"
    style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">

    {{-- ░░ CHAT WINDOW ░░ --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-300 origin-bottom-right"
        x-transition:enter-start="opacity-0 scale-90 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200 origin-bottom-right"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-90 translate-y-4" style="display:none; width:330px; height:460px;"
        class="absolute bottom-16 right-0 rounded-2xl overflow-hidden flex flex-col chat-window">
        {{-- Header --}}
        <div class="flex items-center gap-3 px-4 py-3.5 flex-shrink-0"
            style="background: rgba(255,255,255,0.03); border-bottom: 1px solid rgba(255,255,255,0.06);">
            {{-- Avatar --}}
            <div class="relative flex-shrink-0">
                <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0"
                    style="background: linear-gradient(135deg, #6366f1, #7c3aed);">
                    <svg class="w-4 h-4 text-white hover:scale-105 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-[#0f1117]"
                    style="background: #22c55e;"></div>
            </div>
            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <p class="text-white font-bold text-sm">Support BrandingAja</p>
                <p class="text-xs flex items-center gap-1.5" style="color:rgba(255,255,255,0.4);">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Online · Kami siap membantu
                </p>
            </div>
            {{-- Close --}}
            <button @click="open = false"
                class="w-8 h-8 rounded-xl flex items-center justify-center hover:bg-white/10 transition-colors"
                style="color: rgba(255,255,255,0.4);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Messages Body --}}
        <div x-ref="body" class="flex-1 overflow-y-auto py-5 px-4 space-y-4 chat-scrollbar">

            {{-- Welcome / Empty --}}
            <div x-show="messages.length === 0"
                class="flex flex-col items-center justify-center h-full text-center space-y-3 py-6">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                    style="background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.2);">
                    <svg class="w-7 h-7" style="color: #818cf8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white/60">Mulai percakapan</p>
                    <p class="text-xs text-white/30 mt-1">Pesan kamu bersifat pribadi & aman 🔒</p>
                </div>
            </div>

            {{-- Messages --}}
            <template x-for="msg in messages" :key="msg.id">
                <div :class="isAdmin(msg) ? 'flex items-end gap-2' : 'flex items-end gap-2 flex-row-reverse'">

                    {{-- Avatar --}}
                    <div class="flex-shrink-0 w-7 h-7 rounded-xl flex items-center justify-center text-xs font-bold"
                        :style="isAdmin(msg)
                             ? 'background:linear-gradient(135deg,#6366f1,#7c3aed); color:#fff;'
                             : 'background:rgba(255,255,255,0.08); color:rgba(255,255,255,0.5);'">
                        <span x-text="isAdmin(msg) ? '★' : 'U'"></span>
                    </div>

                    {{-- Bubble --}}
                    <div class="max-w-[75%] space-y-1">
                        <div :class="isAdmin(msg) ? 'chat-bubble-admin' : 'chat-bubble-user'"
                            class="px-3.5 py-2.5 rounded-2xl text-[13.5px] leading-relaxed"
                            :style="isAdmin(msg) ? 'border-bottom-left-radius:6px' : 'border-bottom-right-radius:6px'">
                            <span x-text="msg.message" class="whitespace-pre-wrap break-words"></span>
                        </div>
                        <p :class="isAdmin(msg) ? 'text-left pl-1' : 'text-right pr-1'" class="text-[10px]"
                            style="color:rgba(255,255,255,0.22);" x-text="fmt(msg.created_at)"></p>
                    </div>
                </div>
            </template>
        </div>

        {{-- Input --}}
        <div class="px-3 pb-3 pt-2.5 flex-shrink-0"
            style="border-top: 1px solid rgba(255,255,255,0.06); background: rgba(0,0,0,0.2);">
            <div class="flex items-center gap-2">
                <input type="text" x-model="newMessage" @keydown.enter.prevent="send()" placeholder="Ketik pesan..."
                    class="flex-1 chat-input text-[13.5px] px-3.5 py-2.5 rounded-xl" :disabled="sending"
                    autocomplete="off">
                <button @click="send()" :disabled="!newMessage.trim() || sending"
                    class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 transition-all"
                    :style="!newMessage.trim() || sending
                        ? 'background:rgba(99,102,241,0.3); cursor:not-allowed;'
                        : 'background:linear-gradient(135deg,#6366f1,#7c3aed); cursor:pointer; box-shadow:0 4px 15px rgba(99,102,241,0.4);'">
                    <svg x-show="!sending" class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <svg x-show="sending" class="w-4 h-4 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                </button>
            </div>
            <p class="text-center mt-2.5 text-[9px]" style="color:rgba(255,255,255,0.18);">
                🔒 Percakapan ini bersifat pribadi — hanya kamu & Tim Support yang dapat melihat
            </p>
        </div>
    </div>

    {{-- ░░ FAB BUTTON ░░ --}}
    <button @click="open ? (open = false) : openChat()"
        class="relative w-12 h-12 rounded-[14px] fab-btn flex items-center justify-center">
        {{-- Unread Badge --}}
        <span x-show="!open && unread > 0" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
            class="absolute -top-1.5 -right-1.5 min-w-[18px] h-4.5 px-1.5 rounded-full text-[9px] font-black text-white flex items-center justify-center border-2 border-[#151820] animate-bounce"
            style="background:#ef4444;" x-text="unread > 9 ? '9+' : unread"></span>

        {{-- Chat icon --}}
        <svg x-show="!open" class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>

        {{-- X icon --}}
        <svg x-show="open" class="w-5 h-5 text-white animate-in" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

</div>