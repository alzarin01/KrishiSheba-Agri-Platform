@extends('layouts.app')

@section('title', __('কৃষকদের সাথে সরাসরি চ্যাট') . ' - KrishiSheba')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-lg overflow-hidden h-[min(46rem,calc(100vh-9rem))] min-h-[34rem] grid grid-cols-1 grid-rows-[minmax(0,9.5rem)_minmax(0,1fr)] md:grid-rows-1 md:grid-cols-12"
         x-data="expertChatSystem({
             myId: {{ (int) $expert->id }},
             myName: @js($expert->name),
             expertId: {{ (int) $expert->id }},
             partnerId: {{ $selectedFarmer ? (int) $selectedFarmer->id : 0 }},
             messagesUrl: @js(route('api.chat.messages')),
             sendUrl: @js(route('api.chat.send')),
             readUrl: @js(route('api.chat.read')),
             unreadUrl: @js(route('api.chat.unread'))
         })">
        
        <!-- Left: Farmers Directory -->
        <div class="md:col-span-4 border-r border-slate-200 bg-slate-50 flex flex-col h-full">
            <div class="p-4 border-b border-slate-200 bg-white">
                <h3 class="text-base font-bold text-slate-900 font-bangla">{{ __('সক্রিয় ও প্রশ্নকারী কৃষক তালিকা') }}</h3>
                <p class="text-[11px] text-slate-400 font-bangla">{{ __('৭ দিনের পরামর্শ গ্রাহক ও চলমান চ্যাট') }}</p>
            </div>

            <div class="overflow-y-auto flex-1 divide-y divide-slate-100 p-2 space-y-1">
                @forelse($farmers as $f)
                    <a href="{{ route('expert.chat', ['farmer_id' => $f->id]) }}" 
                       class="p-3 rounded-2xl flex items-center gap-3 transition {{ ($selectedFarmer && $selectedFarmer->id === $f->id) ? 'bg-brand-50 border border-brand-200 text-brand-950 font-bold' : 'hover:bg-white text-slate-700' }}">
                        <div class="shrink-0 w-12 h-12 rounded-2xl gradient-green text-white flex items-center justify-center font-bold text-sm shrink-0">
                            {{ mb_substr($f->name, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-[15px] font-bold text-slate-900 truncate font-bangla">{{ $f->name }}</h4>
                                <span x-show="unreadCounts[{{ $f->id }}] > 0 && partnerId !== {{ $f->id }}"
                                      x-text="unreadCounts[{{ $f->id }}]"
                                      class="px-1.5 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-bold"></span>
                            </div>
                            <p class="text-[10px] text-slate-500 truncate">{{ __($f->district) }} • {{ $f->phone }}</p>
                            @if($f->last_message_preview)
                                <p class="text-[10px] text-slate-600 truncate mt-0.5 font-bangla">{{ $f->last_message_preview }}</p>
                            @endif
                            <span class="text-[9px] font-bold block mt-0.5 {{ $f->hasActiveConsultation() ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $f->hasActiveConsultation() ? __('পাস সক্রিয় আছে') : __('পূর্বের কথোপকথন (পাস মেয়াদোত্তীর্ণ)') }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-slate-400 p-4 text-center">{{ __('কোনো কৃষক সক্রিয় নেই।') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Right: Chat Box -->
        <div class="md:col-span-8 flex flex-col h-full bg-white">
            @if($selectedFarmer)
                <!-- Chat Header -->
                <div class="p-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="shrink-0 w-12 h-12 rounded-2xl gradient-green text-white flex items-center justify-center font-bold text-sm">
                            {{ mb_substr($selectedFarmer->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 font-bangla">{{ $selectedFarmer->name }}</h3>
                            <p class="text-[11px] text-slate-500">{{ __('জেলা') }}: {{ __($selectedFarmer->district) }} • {{ __('মোবাইল') }}: {{ $selectedFarmer->phone }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span x-show="partnerTyping" x-cloak class="text-[11px] font-bold text-blue-700 animate-pulse font-bangla">
                            {{ app()->getLocale() === 'bn' ? 'কৃষক লিখছেন...' : 'Farmer is typing...' }}
                        </span>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full border"
                              :class="wsConnected ? @js(__('text-emerald-700 bg-emerald-50 border-emerald-200')) : @js(__('text-blue-700 bg-blue-50 border-blue-200'))">
                            <i class="fa-solid fa-circle text-[8px] mr-1" :class="wsConnected ? @js(__('text-emerald-500')) : @js(__('text-blue-500'))"></i>
                            <span x-text="wsConnected ? @js(__('লাইভ WebSocket')) : @js(__('সরাসরি চ্যাট'))"></span>
                        </span>
                    </div>
                </div>

                <!-- Error Banner -->
                <div x-show="errorMsg" x-cloak class="px-4 py-2 bg-red-50 border-b border-red-200 text-red-700 text-xs flex items-center justify-between">
                    <span x-text="errorMsg"></span>
                    <button type="button" @click="errorMsg = ''" class="font-bold">&times;</button>
                </div>

                <!-- Messages Stream -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-3 chat-field" id="expert-message-container">
                    <template x-if="messages.length === 0 && !loading">
                        <div class="text-center my-10 mx-auto w-fit max-w-full px-6 py-4 rounded-2xl bubble text-base font-bangla">
                            {{ __('এই কৃষকের সাথে এখনো কোনো বার্তা বিনিময় হয়নি।') }}
                        </div>
                    </template>
                    <template x-for="msg in messages" :key="msg.id">
                        <div class="flex flex-col" :class="msg.is_mine ? 'items-end' : 'items-start'">
                            <div class="max-w-[75%] px-4 py-3 rounded-2xl text-[15px] font-bangla leading-relaxed shadow-sm"
                                 :class="msg.is_mine ? 'gradient-green text-white rounded-br-none' : 'bubble text-slate-900 rounded-bl-none'">
                                <p x-show="msg.message" x-text="msg.message" class="whitespace-pre-line"></p>
                                <template x-if="msg.attachment">
                                    <div class="mt-2 pt-2 border-t" :class="msg.is_mine ? 'border-white/20' : 'border-slate-100'">
                                        <template x-if="/\.(jpeg|jpg|png|webp)$/i.test(msg.attachment)">
                                            <a :href="msg.attachment" target="_blank" class="block">
                                                <img :src="msg.attachment" alt="Attachment" class="max-w-[200px] max-h-40 rounded-xl object-cover border border-black/10">
                                            </a>
                                        </template>
                                        <a :href="msg.attachment" target="_blank" class="underline font-bold text-[10px] flex items-center gap-1 mt-1">
                                            <i class="fa-solid fa-paperclip"></i> {{ __('ফাইল দেখুন') }}
                                        </a>
                                    </div>
                                </template>
                            </div>
                            <div class="flex items-center gap-1.5 text-[9px] text-slate-400 mt-1 px-1">
                                <span x-text="msg.time"></span>
                                <template x-if="msg.is_mine">
                                    <span :class="msg.is_read ? 'text-blue-600 font-bold' : 'text-slate-400'"
                                          x-text="msg.is_read ? '✓✓ Seen' : '✓ Sent'"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Chat Input Form -->
                <div class="p-3.5 border-t border-slate-200 bg-white space-y-2">
                    <template x-if="attachmentName">
                        <div class="flex items-center justify-between px-3 py-1.5 rounded-xl bg-blue-50 text-blue-800 text-[11px] font-bold">
                            <span><i class="fa-solid fa-paperclip mr-1"></i> <span x-text="attachmentName"></span></span>
                            <button type="button" @click="clearAttachment()" class="text-red-600">&times;</button>
                        </div>
                    </template>
                    <form @submit.prevent="sendMessage()" class="flex items-center gap-2">
                        <label class="p-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 cursor-pointer" title="{{ __('ছবি বা প্রেসক্রিপশন সংযুক্ত করুন') }}">
                            <i class="fa-solid fa-paperclip text-xs"></i>
                            <input type="file" x-ref="attachmentInput" @change="onFileSelected($event)" accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf" class="hidden">
                        </label>
                        <input type="text" x-model="newMessage" @input="notifyTyping()" placeholder="{{ __('কৃষকের জন্য পরামর্শ লিখুন...') }}"
                               class="flex-1 min-w-0 px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <button type="submit" :disabled="sending" class="whitespace-nowrap px-5 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-md disabled:opacity-60">
                            <i class="fa-solid fa-paper-plane mr-1"></i> {{ __('পাঠান') }}
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center justify-center h-full text-slate-400 font-bangla">
                    {{ __('বামপাশ থেকে একজন কৃষক নির্বাচন করুন।') }}
                </div>
            @endif
        </div>

    </div>
</div>

<script>
    function expertChatSystem(config) {
        return {
            myId: config.myId,
            myName: config.myName,
            expertId: config.expertId,
            partnerId: config.partnerId,
            messages: [],
            newMessage: '',
            attachmentFile: null,
            attachmentName: '',
            loading: true,
            sending: false,
            errorMsg: '',
            wsConnected: false,
            partnerTyping: false,
            typingTimer: null,
            lastTypingSentAt: 0,
            channel: null,
            unreadCounts: @json($farmers->pluck('unread_count', 'id')),
            init() {
                this.setupUserInboxEcho();
                if (this.partnerId > 0) {
                    this.unreadCounts[this.partnerId] = 0;
                    this.fetchMessages(true);
                    this.setupEcho();
                }
                setInterval(() => {
                    if (!this.wsConnected) {
                        if (this.partnerId > 0) {
                            this.fetchMessages(true);
                        }
                        this.fetchUnread();
                    }
                }, 2500);
            },
            async fetchUnread() {
                try {
                    const res = await fetch(config.unreadUrl, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.status === 'success' && data.unread_by_sender) {
                        this.unreadCounts = data.unread_by_sender;
                        if (this.partnerId > 0) {
                            this.unreadCounts[this.partnerId] = 0;
                        }
                    }
                } catch (_) {}
            },
            setupUserInboxEcho(retries = 5) {
                if (!window.Echo) {
                    if (retries > 0) setTimeout(() => this.setupUserInboxEcho(retries - 1), 250);
                    return;
                }
                try {
                    window.Echo.private(`chat.user.${this.myId}`)
                        .listen('.ChatMessageSent', (e) => {
                            const incoming = e.message;
                            if (!incoming) return;
                            const senderId = Number(incoming.sender_id);
                            if (senderId !== this.partnerId && senderId !== this.myId) {
                                this.unreadCounts[senderId] = (Number(this.unreadCounts[senderId] || 0)) + 1;
                            }
                        });
                } catch (_) {}
            },
            setupEcho(retries = 5) {
                if (!window.Echo) {
                    if (retries > 0) setTimeout(() => this.setupEcho(retries - 1), 250);
                    return;
                }
                const channelName = `chat.${this.partnerId}.${this.expertId}`;
                try {
                    const pusher = window.Echo.connector?.pusher;
                    if (pusher && pusher.connection) {
                        this.wsConnected = pusher.connection.state === 'connected';
                        pusher.connection.bind('connected', () => { this.wsConnected = true; });
                        pusher.connection.bind('disconnected', () => { this.wsConnected = false; });
                        pusher.connection.bind('error', () => { this.wsConnected = false; });
                    }

                    this.channel = window.Echo.private(channelName);
                    this.channel
                        .listen('.ChatMessageSent', (e) => {
                            const incoming = e.message;
                            if (!incoming) return;
                            incoming.is_mine = Number(incoming.sender_id) === Number(this.myId);
                            if (!this.messages.some(m => m.id === incoming.id)) {
                                this.messages.push(incoming);
                                this.scrollToBottom();
                            }
                            if (!incoming.is_mine) {
                                this.partnerTyping = false;
                                this.markRead();
                            }
                        })
                        .listen('.ChatMessagesRead', (e) => {
                            if (!e || !Array.isArray(e.message_ids)) return;
                            this.messages.forEach(m => {
                                if (e.message_ids.includes(m.id)) {
                                    m.is_read = true;
                                }
                            });
                        })
                        .listenForWhisper('typing', (e) => {
                            if (!e || Number(e.user_id) === Number(this.myId)) return;
                            this.partnerTyping = true;
                            clearTimeout(this.typingTimer);
                            this.typingTimer = setTimeout(() => { this.partnerTyping = false; }, 2500);
                        });
                } catch (err) {
                    this.wsConnected = false;
                }
            },
            notifyTyping() {
                const now = Date.now();
                if (this.channel && this.wsConnected && now - this.lastTypingSentAt > 1200) {
                    this.lastTypingSentAt = now;
                    try {
                        this.channel.whisper('typing', { user_id: this.myId, name: this.myName });
                    } catch (_) {}
                }
            },
            onFileSelected(event) {
                const file = event.target.files[0];
                if (file) {
                    this.attachmentFile = file;
                    this.attachmentName = file.name;
                }
            },
            clearAttachment() {
                this.attachmentFile = null;
                this.attachmentName = '';
                if (this.$refs.attachmentInput) this.$refs.attachmentInput.value = '';
            },
            scrollToBottom() {
                setTimeout(() => {
                    const container = document.getElementById('expert-message-container');
                    if (container) container.scrollTop = container.scrollHeight;
                }, 60);
            },
            async fetchMessages(scrollOnChange = true) {
                try {
                    const res = await fetch(`${config.messagesUrl}?partner_id=${this.partnerId}`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.errorMsg = data.message || 'Unable to load messages.';
                        return;
                    }
                    if (data.status === 'success') {
                        const prevLen = this.messages.length;
                        this.messages = data.messages;
                        this.unreadCounts[this.partnerId] = 0;
                        if (scrollOnChange && prevLen !== data.messages.length) {
                            this.scrollToBottom();
                        }
                    }
                } catch (e) {
                } finally {
                    this.loading = false;
                }
            },
            async markRead() {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                try {
                    await fetch(config.readUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ partner_id: this.partnerId })
                    });
                } catch (_) {}
            },
            async sendMessage() {
                if ((!this.newMessage.trim() && !this.attachmentFile) || this.sending) return;
                this.sending = true;
                this.errorMsg = '';
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const formData = new FormData();
                formData.append('partner_id', this.partnerId);
                if (this.newMessage.trim()) {
                    formData.append('message', this.newMessage.trim());
                }
                if (this.attachmentFile) {
                    formData.append('attachment', this.attachmentFile);
                }

                try {
                    const res = await fetch(config.sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        credentials: 'same-origin',
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.errorMsg = data.message || @js(__('বার্তা পাঠানো যায়নি।'));
                        return;
                    }
                    if (data.status === 'success' && data.message) {
                        if (!this.messages.some(m => m.id === data.message.id)) {
                            this.messages.push(data.message);
                        }
                        this.newMessage = '';
                        this.clearAttachment();
                        this.scrollToBottom();
                    }
                } catch (e) {
                    this.errorMsg = @js(__('নেটওয়ার্ক সমস্যার কারণে বার্তা পাঠানো যায়নি।'));
                } finally {
                    this.sending = false;
                }
            }
        }
    }
</script>
@endsection
