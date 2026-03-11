<!-- Chatbot -->
<script>
    window.MINARA_CHATBOT_CONFIG = {
        wsUrl: @json(config('minara-chatbot.ws_url')),
        saveUrl: @json(config('minara-chatbot.save_url')),
        suggestedUrl: @json(config('minara-chatbot.suggested_url')),
        source: @json(config('minara-chatbot.source')),
        botName: @json(config('minara-chatbot.bot_name')),
        panelTitle: @json(config('minara-chatbot.panel_title')),
        greeting: @json(config('minara-chatbot.greeting')),
        logoUrl: @json(config('minara-chatbot.logo_url')),
        defaultSuggested: @json(config('minara-chatbot.default_suggested')),
    };
</script>

<div
    x-data="{
        open: false,
        socket: null,
        input: '',
        isStreaming: false,

        wsStatus: 'offline',

        // internal flags
        _pendingPayload: null,
        _errorShown: false,
        _suggestedLoaded: false,
        suggestedQuestions: (window.MINARA_CHATBOT_CONFIG.defaultSuggested || []).slice(0, 4),

        messages: [
            {
                from: 'bot',
                text: window.MINARA_CHATBOT_CONFIG.greeting,
                time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            }
        ],

        toggle() {
            this.open = !this.open;

            if (this.open) {
                this.$nextTick(() => {
                    this.$refs.input.focus();
                    this.scroll();
                });
                this.loadSuggested();
                this.connect();
            } else {
                this.disconnect();
            }
        },

        loadSuggested() {
            if (this._suggestedLoaded) return;
            this._suggestedLoaded = true;

            const url = window.MINARA_CHATBOT_CONFIG.suggestedUrl;
            if (!url || typeof url !== 'string') return;

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(res => res.ok ? res.json() : null)
                .then(data => {
                    const suggested = data?.suggested;
                    if (Array.isArray(suggested) && suggested.length) {
                        this.suggestedQuestions = suggested.slice(0, 4);
                    }
                })
                .catch(() => {});
        },

        disconnect() {
            if (this.socket) {
                try { this.socket.close(); } catch (e) {}
            }
            this.socket = null;
            this.wsStatus = 'offline';
            this.isStreaming = false;
            this._pendingPayload = null;
        },

        connect() {
            if (this.socket && (this.socket.readyState === WebSocket.OPEN || this.socket.readyState === WebSocket.CONNECTING)) return;

            this.wsStatus = 'connecting';
            const wsUrl = window.MINARA_CHATBOT_CONFIG.wsUrl;

            if (!wsUrl || typeof wsUrl !== 'string') {
                this.wsStatus = 'offline';
                console.log('CHATBOT wsUrl belum ada / invalid:', wsUrl);

                if (!this._errorShown) {
                    this._errorShown = true;
                    this.messages.push({
                        from: 'bot',
                        text: 'Konfigurasi chatbot belum siap (WS URL tidak ada).',
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    });
                }
                return;
            }

            this.socket = new WebSocket(wsUrl);

            this.socket.onopen = () => {
                console.log('WS OPEN:', wsUrl);
                this.wsStatus = 'online';

                if (this._pendingPayload) {
                    this.socket.send(JSON.stringify(this._pendingPayload));
                    this._pendingPayload = null;
                }
            };

            this.socket.onmessage = (event) => {
                if (event.data === '[END]') {
                    this.isStreaming = false;

                    const lastBot = this.messages[this.messages.length - 1];
                    const lastUser = [...this.messages].reverse().find(m => m.from === 'user');

                    if (lastUser && lastBot) {
                        this.saveChatToServer(lastUser.text, lastBot.text);
                    }

                    return;
                }

                let lastMsg = this.messages[this.messages.length - 1];
                if (lastMsg && lastMsg.from === 'bot') {
                    lastMsg.text += event.data;
                }

                this.scroll();
            };

            this.socket.onerror = (e) => {
                console.log('WS ERROR:', e);
                this.isStreaming = false;
                this.wsStatus = 'offline';

                if (!this._errorShown) {
                    this._errorShown = true;
                    this.messages.push({
                        from: 'bot',
                        text: 'Maaf, ada kendala koneksi ke server Aranus. Coba beberapa saat lagi.',
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    });
                }
            };

            this.socket.onclose = (e) => {
                console.log('🔌 WS CLOSE:', e.code, e.reason);
                this.socket = null;
                this.wsStatus = 'offline';
                this.isStreaming = false;
            };
        },

        /* ================= SEND ================= */
        send() {
            if (!this.input.trim() || this.isStreaming) return;

            const question = this.input;
            this.input = '';
            this._errorShown = false;

            this.messages.push({
                from: 'user',
                text: question,
                time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            });

            this.messages.push({
                from: 'bot',
                text: '',
                time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            });

            this.isStreaming = true;

            const payload = {
                question,
                source: window.MINARA_CHATBOT_CONFIG.source
            };

            if (!this.socket || this.socket.readyState !== WebSocket.OPEN) {
                this._pendingPayload = payload;
                this.connect();
                this.scroll();
                return;
            }

            this.socket.send(JSON.stringify(payload));
            this.scroll();
        },

        scroll() {
            this.$nextTick(() => {
                this.$refs.chat.scrollTo({
                    top: this.$refs.chat.scrollHeight,
                    behavior: 'smooth'
                });
            });
        },

        saveChatToServer(question, answer) {
            const url = window.MINARA_CHATBOT_CONFIG.saveUrl || '/chat-log';
            let sessionId = sessionStorage.getItem('minara_chat_session_id');
            if (!sessionId) {
                sessionId = 'mcs_' + Date.now() + '_' + Math.random().toString(36).slice(2);
                sessionStorage.setItem('minara_chat_session_id', sessionId);
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name=csrf-token]')
                        ?.getAttribute('content')
                },
                body: JSON.stringify({ question, answer, session_id: sessionId })
            })
            .then(res => res.json())
            .then(data => console.log('Chat saved:', data))
            .catch(err => console.error('Failed save chat:', err));
        }
    }"
    class="fixed bottom-5 right-5 z-50"
>


<!-- FLOAT CARD CONTAINER -->
<div
    x-data="{ showCard: false }"
    x-init="setTimeout(() => showCard = true, 800)" 
    x-show="showCard"
    x-transition:enter="transition ease-out duration-700 transform"
    x-transition:enter-start="opacity-0 translate-y-10 translate-x-10 scale-90"
    x-transition:enter-end="opacity-100 translate-y-0 translate-x-0 scale-100"
    @click="toggle"
    class="fixed bottom-6 right-6 cursor-pointer group flex items-center justify-end"
>
    <!-- LAYER 1: CARD -->
    <div
        class="
            relative z-10
            -mr-10 pr-14 pl-6 py-3.5
            bg-white/80 backdrop-blur-xl
            rounded-3xl
            border border-white/50
            shadow-[0_10px_40px_rgba(0,0,0,0.06)]
            group-hover:shadow-[0_20px_50px_rgba(16,185,129,0.15)]
            group-hover:-translate-x-3
            group-hover:-translate-y-0.5
            transition-all duration-500 ease-out
            flex items-center gap-3
            fixed left-4
        "
    >
        <div class="text-right">
            <div class="text-[14px] font-bold text-gray-800 leading-none mb-1">
                Halo!
            </div>
            <div class="text-[10px] text-cyan-600 font-semibold tracking-tight uppercase">
                Saya Minara Assistant
            </div>
        </div>

        <!-- Mini Icon Chat Inside Card -->
        <div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center text-cyan-600 group-hover:bg-teal-500 group-hover:text-white transition-all duration-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </div>
    </div>

    <!-- LAYER 2: LOGO ARANUS -->
    <div class="relative z-20 transition-transform duration-500 group-hover:rotate-6 group-hover:scale-110">
        <!-- Glow Effect Behind Logo -->
        <div class="absolute -inset-2 bg-cyan-400/20 rounded-full blur-xl group-hover:bg-cyan-400/40 transition duration-500"></div>
        
        <!-- Logo Image -->
        <img
            :src="window.MINARA_CHATBOT_CONFIG.logoUrl"
            class="relative w-16 h-16 rounded-full border-[3px] border-white shadow-2xl object-cover"
            alt="Minara Chatbot"
        >
        
        <!-- Status Indicator Dot -->
        <span class="absolute bottom-1 left-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-teal-500 border-2 border-white"></span>
        </span>
    </div>
</div>


<!-- POPUP -->
<div
    x-show="open"
    x-transition:enter="transition ease-out duration-500 delay-100"
    x-transition:enter-start="opacity-0 translate-y-12 translate-x-12 scale-90"
    x-transition:enter-end="opacity-100 translate-y-0 translate-x-0 scale-100"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0 translate-x-12 scale-100"
    x-transition:leave-end="opacity-0 translate-y-8 translate-x-8 scale-95"
    @click.outside="open = false"
    class="
        mt-4 w-[92vw] max-w-[420px] h-[78vh]
        rounded-[28px]
        backdrop-blur-2xl
        bg-white/10
        border border-cyan-300/60
        shadow-[0_0_0_1px_rgba(16,185,129,.25),_0_20px_60px_rgba(16,185,129,.45)]
        flex flex-col overflow-hidden
    "
>

<!-- HEADER -->
<div class="px-4 py-3 flex items-center justify-between bg-gradient-to-r from-teal-600/90 to-cyan-500/90 backdrop-blur-xl">
    <div class="flex items-center gap-3">
        <div class="relative">
            <img :src="window.MINARA_CHATBOT_CONFIG.logoUrl" class="w-10 h-10 rounded-full border-2 border-white" alt="Minara Chatbot">
            <!-- Indikator Lingkaran Dinamis -->
            <span 
                class="absolute bottom-0 right-0 w-3 h-3 rounded-full ring-2 ring-emerald-600"
                :class="{
                    'bg-green-400 animate-pulse': wsStatus === 'online',
                    'bg-yellow-400': wsStatus === 'connecting',
                    'bg-red-500 animate-pulse': wsStatus === 'offline'
                }">
            </span>
        </div>
        <div class="text-white">
            <div class="font-semibold text-sm">Minara Assistant</div>
            <!-- Teks Status Dinamis -->
            <div 
                class="text-xs opacity-80 capitalize" 
                x-text="wsStatus === 'online' ? 'Online' : (wsStatus === 'connecting' ? 'Menghubungkan...' : 'Offline')">
            </div>
        </div>
    </div>
    <button @click="open=false" class="text-white/80 hover:text-white text-xl">
        <svg xmlns="http://www.w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
</div>


<!-- BODY -->
<div
    x-ref="chat"
    class="chat-scroll flex-1 px-4 py-5 space-y-4 overflow-y-auto bg-gradient-to-b from-emerald-50/30 to-white/30"
>
    <!-- Chat Messages -->
    <template x-for="(msg, i) in messages" :key="i">
        <div class="flex gap-2" :class="msg.from === 'user' ? 'justify-end' : 'justify-start'">
            <img x-show="msg.from==='bot'" :src="window.MINARA_CHATBOT_CONFIG.logoUrl" class="w-8 h-8 rounded-full border border-gray-100" alt="Minara Chatbot">
            <div class="max-w-[75%]">
                <div x-html="msg.text"
                     class="px-4 py-2 text-sm leading-relaxed shadow-sm"
                     :class="msg.from==='user'
                        ? 'bg-gradient-to-br from-cyan-500 to-teal-600 text-white rounded-[20px_20px_4px_20px]'
                        : 'bg-white text-gray-800 rounded-[20px_20px_20px_4px]'">
                </div>
                <div class="text-[10px] text-gray-400 mt-1 px-1" x-text="msg.time"></div>
            </div>
        </div>
    </template>
    
    <!-- Suggested Questions - Tampil hanya jika chat baru dimulai -->
    <div x-show="messages.length <= 1" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4">

            <template x-for="(question, idx) in suggestedQuestions" :key="idx">
                <button
                    @click="input = question; send();"
                    class="text-left p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all border border-gray-100 hover:border-emerald-300 group">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-colors"
                            :class="{
                                'bg-blue-100 text-blue-600 group-hover:bg-blue-600 group-hover:text-white': idx === 0,
                                'bg-emerald-100 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white': idx === 1,
                                'bg-orange-100 text-orange-600 group-hover:bg-orange-600 group-hover:text-white': idx === 2,
                                'bg-purple-100 text-purple-600 group-hover:bg-purple-600 group-hover:text-white': idx >= 3
                            }"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0Zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0Zm0 0H12m3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0Zm0 0H15.75m-8.25 4.5h9a3 3 0 0 0 3-3v-3a3 3 0 0 0-3-3h-9a3 3 0 0 0-3 3v3a3 3 0 0 0 3 3Zm0 0V18l2.25-2.25h6.75" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2" x-text="question"></h4>
                            <p class="text-xs text-gray-600">Pertanyaan yang paling sering ditanyakan</p>
                        </div>
                    </div>
                </button>
            </template>
        </div>
    </div>


</div>

<!-- INPUT -->
<div class="p-3 bg-white border-t flex gap-2">
    <input
        x-ref="input"
        x-model="input"
        @keydown.enter.prevent="send"
        placeholder="Ketik pertanyaan..."
        class="flex-1 px-4 py-2 text-sm rounded-full border border-cyan-200 focus:ring-2 focus:ring-teal-400 outline-none"
        >
    <button
        @click="send"
        :disabled="isStreaming"
        class="w-11 h-11 rounded-full bg-gradient-to-br from-cyan-500 to-cyan-600
               text-white hover:scale-110 transition
               glass-glow"
    >
    <span :class="isStreaming ? 'animate-spin' : ''">➤</span>
</button>
</div>

</div>
</div>


<style>
.chat-scroll::-webkit-scrollbar {
    width: 6px;
}
.chat-scroll::-webkit-scrollbar-thumb {
    background: rgba(16,185,129,.4);
    border-radius: 10px;
}

@keyframes bubbleIn {
    from { opacity: 0; transform: translateY(10px) scale(.96); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.bubble { animation: bubbleIn .25s ease-out; }

.dot {
    width: 6px;
    height: 6px;
    background: #10b981;
    border-radius: 9999px;
    animation: blink 1.4s infinite both;
}
.delay-1 { animation-delay: .2s }
.delay-2 { animation-delay: .4s }

@keyframes blink {
    0% { opacity: .2 }
    20% { opacity: 1 }
    100% { opacity: .2 }
}

.glow {
    box-shadow: 0 0 25px rgba(16,185,129,.6);
}
.glow:hover {
    box-shadow: 0 0 40px rgba(16,185,129,.9);
}

@keyframes softGlow {
    0%,100% { box-shadow: 0 0 35px rgba(16,185,129,.35); }
    50% { box-shadow: 0 0 55px rgba(16,185,129,.55); }
}
.glass-glow {
    animation: softGlow 4s ease-in-out infinite;
}
</style>
