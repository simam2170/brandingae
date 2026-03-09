@extends('admin.layouts.app')

@section('content')
    <div class="h-[calc(100vh-120px)] flex bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm" x-data="{ 
                    activeConvoId: null, 
                    conversations: @js($conversations), 
                    messages: [], 
                    replyMessage: '',
                    loading: false,
                    fetchConversations() {
                        fetch(`/admin/chat-hub/conversations`)
                            .then(res => res.json())
                            .then(data => {
                                this.conversations = data.conversations;
                            });
                    },
                    selectConvo(id) {
                        this.activeConvoId = id;
                        this.fetchMessages(id);
                        const convo = this.conversations.find(c => c.id === id);
                        if(convo) convo.unread_count = 0;
                    },
                    fetchMessages(id) {
                        fetch(`/admin/chat-hub/${id}/messages`)
                            .then(res => res.json())
                            .then(data => {
                                this.messages = data.messages;
                                this.$nextTick(() => this.scrollToBottom());
                            });
                    },
                    sendReply() {
                        if (!this.replyMessage.trim()) return;
                        this.loading = true;
                        fetch(`/admin/chat-hub/${this.activeConvoId}/reply`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message: this.replyMessage })
                        })
                        .then(res => res.json())
                        .then(data => {
                            this.replyMessage = '';
                            this.fetchMessages(this.activeConvoId);
                            this.fetchConversations();
                            this.loading = false;
                        });
                    },
                    scrollToBottom() {
                        const container = this.$refs.adminMsgContainer;
                        if(container) container.scrollTop = container.scrollHeight;
                    }
                 }"
        x-init="setInterval(() => { fetchConversations(); if(activeConvoId) fetchMessages(activeConvoId); }, 4000)">

        <!-- Sidebar: Conversation List -->
        <div class="w-1/3 border-r border-gray-100 flex flex-col bg-gray-50/50">
            <div class="p-6 border-b border-gray-100 bg-white">
                <h2 class="text-xl font-black text-gray-900">Support Hub</h2>
                <p class="text-xs text-gray-500 font-medium">Manage user inquiries</p>
            </div>
            <div class="flex-1 overflow-y-auto">
                <template x-for="convo in conversations" :key="convo.id">
                    <div @click="selectConvo(convo.id)"
                        :class="activeConvoId == convo.id ? 'bg-indigo-50 border-r-4 border-indigo-600' : 'hover:bg-gray-100'"
                        class="p-5 border-b border-gray-100 cursor-pointer transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-black"
                                x-text="(convo.user && convo.user.name) ? convo.user.name.substring(0, 1) : 'U'">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-sm font-bold text-gray-900 truncate"
                                        x-text="convo.user ? convo.user.name : 'Unknown'"></h4>
                                    <!-- Unread Badge -->
                                    <span x-show="convo.unread_count > 0"
                                        class="bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full"
                                        x-text="convo.unread_count"></span>
                                    <span x-show="!convo.unread_count" class="text-[9px] font-black text-gray-400"
                                        x-text="convo.last_message_at ? new Date(convo.last_message_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : ''">
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        :class="convo.user_type.includes('Mitra') ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600'"
                                        class="text-[8px] font-black px-1.5 py-0.5 rounded-sm uppercase"
                                        x-text="convo.user_type.includes('Mitra') ? 'Mitra' : 'User'">
                                    </span>
                                    <p :class="convo.unread_count > 0 ? 'text-gray-900 font-bold' : 'text-gray-500'"
                                        class="text-xs truncate"
                                        x-text="(convo.messages && convo.messages.length > 0) ? convo.messages[0].message : 'No messages'">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <div x-show="conversations.length === 0" class="p-10 text-center text-gray-400 italic">No conversations
                    found.</div>
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="flex-1 flex flex-col bg-white">
            <template x-if="activeConvoId">
                <div class="flex-1 flex flex-col h-full">
                    <!-- Chat Header -->
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                            <h3 class="font-bold text-gray-900">Active Support Ticket</h3>
                        </div>
                    </div>

                    <!-- Messages container -->
                    <div x-ref="adminMsgContainer" class="flex-1 overflow-y-auto p-8 space-y-6 bg-gray-50/30">
                        <template x-for="msg in messages" :key="msg.id">
                            <div :class="msg.sender_type.includes('Admin') ? 'flex justify-end' : 'flex justify-start'">
                                <div class="max-w-[70%]">
                                    <div :class="msg.sender_type.includes('Admin') 
                                                ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-none' 
                                                : 'bg-white border border-gray-100 text-gray-800 rounded-2xl rounded-tl-none'"
                                        class="px-5 py-3 shadow-sm font-medium text-sm leading-relaxed">
                                        <p x-text="msg.message"></p>
                                    </div>
                                    <span class="text-[9px] font-bold text-gray-400 mt-1 block"
                                        :class="msg.sender_type.includes('Admin') ? 'text-right' : 'text-left'"
                                        x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Admin Reply Area -->
                    <div class="p-6 border-t border-gray-100 bg-white">
                        <div class="flex gap-4">
                            <input type="text" x-model="replyMessage" @keydown.enter="sendReply()"
                                placeholder="Type your response to user..."
                                class="flex-1 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500/20 outline-none">
                            <button @click="sendReply()" :disabled="loading || !replyMessage.trim()"
                                class="px-8 py-4 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 disabled:opacity-50 transition-all shadow-lg shadow-indigo-600/20">
                                Send Reply
                            </button>
                        </div>
                    </div>
                </div>
            </template>
            <template x-if="!activeConvoId">
                <div class="h-full flex items-center justify-center text-center p-20 opacity-30">
                    <div class="max-w-xs">
                        <svg class="mx-auto w-24 h-24 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                        <p class="text-lg font-black uppercase tracking-widest">Select a session to start chatting bray!</p>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endsection