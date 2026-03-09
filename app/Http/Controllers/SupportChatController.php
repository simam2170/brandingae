<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\ChatMessage;
use App\Models\Admin;
use App\Models\User;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportChatController extends Controller
{
    /**
     * USER (web guard) — get or create their private conversation.
     */
    private function getUserConversation(): ?Conversation
    {
        $user = Auth::guard('web')->user();
        if (!$user)
            return null;

        return Conversation::firstOrCreate(
            ['user_id' => $user->id, 'user_type' => User::class],
            ['status' => 'active']
        );
    }

    /**
     * MITRA (mitra guard) — get or create their private conversation.
     */
    private function getMitraConversation(): ?Conversation
    {
        $mitra = Auth::guard('mitra')->user();
        if (!$mitra)
            return null;

        return Conversation::firstOrCreate(
            ['user_id' => $mitra->id, 'user_type' => Mitra::class],
            ['status' => 'active']
        );
    }

    // ─── USER (web) Endpoints ───────────────────────────────────────────

    public function userGetMessages(Request $request)
    {
        $convo = $this->getUserConversation();
        if (!$convo)
            return response()->json(['messages' => []]);

        // Mark admin replies as read when chat is opened
        if ($request->query('open') === 'true') {
            $convo->messages()
                ->where('sender_type', Admin::class)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json([
            'messages' => $convo->messages()->orderBy('created_at')->get()
        ]);
    }

    public function userGetUnread()
    {
        $convo = $this->getUserConversation();
        $count = $convo
            ? $convo->messages()->where('sender_type', Admin::class)->where('is_read', false)->count()
            : 0;
        return response()->json(['unread' => $count]);
    }

    public function userSendMessage(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $user = Auth::guard('web')->user();
        $convo = $this->getUserConversation();

        if (!$user || !$convo)
            return response()->json(['error' => 'Unauthorized'], 401);

        $msg = $convo->messages()->create([
            'sender_id' => $user->id,
            'sender_type' => User::class,
            'message' => $request->message,
            'is_read' => false,
        ]);
        $convo->update(['last_message_at' => now()]);

        return response()->json(['status' => 'ok', 'message' => $msg]);
    }

    // ─── MITRA Endpoints ───────────────────────────────────────────────

    public function mitraGetMessages(Request $request)
    {
        $convo = $this->getMitraConversation();
        if (!$convo)
            return response()->json(['messages' => []]);

        if ($request->query('open') === 'true') {
            $convo->messages()
                ->where('sender_type', Admin::class)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json([
            'messages' => $convo->messages()->orderBy('created_at')->get()
        ]);
    }

    public function mitraGetUnread()
    {
        $convo = $this->getMitraConversation();
        $count = $convo
            ? $convo->messages()->where('sender_type', Admin::class)->where('is_read', false)->count()
            : 0;
        return response()->json(['unread' => $count]);
    }

    public function mitraSendMessage(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $mitra = Auth::guard('mitra')->user();
        $convo = $this->getMitraConversation();

        if (!$mitra || !$convo)
            return response()->json(['error' => 'Unauthorized'], 401);

        $msg = $convo->messages()->create([
            'sender_id' => $mitra->id,
            'sender_type' => Mitra::class,
            'message' => $request->message,
            'is_read' => false,
        ]);
        $convo->update(['last_message_at' => now()]);

        return response()->json(['status' => 'ok', 'message' => $msg]);
    }

    // ─── ADMIN Endpoints ──────────────────────────────────────────────

    public function adminIndex()
    {
        $conversations = Conversation::with([
            'user',
            'messages' => fn($q) => $q->latest()->limit(1),
        ])->withCount([
                    'messages as unread_count' => fn($q) =>
                        $q->where('sender_type', '!=', Admin::class)->where('is_read', false),
                ])->orderByDesc('last_message_at')->get();

        return view('admin.chat.index', compact('conversations'));
    }

    public function adminGetConversations()
    {
        $conversations = Conversation::with([
            'user',
            'messages' => fn($q) => $q->latest()->limit(1),
        ])->withCount([
                    'messages as unread_count' => fn($q) =>
                        $q->where('sender_type', '!=', Admin::class)->where('is_read', false),
                ])->orderByDesc('last_message_at')->get();

        return response()->json(['conversations' => $conversations]);
    }

    public function adminGetMessages($id)
    {
        $convo = Conversation::with('messages')->findOrFail($id);

        // Mark user/mitra messages as read
        $convo->messages()
            ->where('sender_type', '!=', Admin::class)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['messages' => $convo->messages()->orderBy('created_at')->get()]);
    }

    public function adminReply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $admin = Auth::guard('admin')->user();
        $convo = Conversation::findOrFail($id);

        if (!$admin)
            return response()->json(['error' => 'Unauthorized'], 401);

        $msg = $convo->messages()->create([
            'sender_id' => $admin->id,
            'sender_type' => Admin::class,
            'message' => $request->message,
            'is_read' => false,
        ]);
        $convo->update(['last_message_at' => now()]);

        return response()->json(['status' => 'ok', 'message' => $msg]);
    }
}
