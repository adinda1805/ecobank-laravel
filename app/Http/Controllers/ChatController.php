<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $contacts = User::where('role', 'nasabah')->orderBy('name')->get();
        } else {
            $contacts = User::where('role', 'admin')->orderBy('name')->get();
        }

        $targetId = (int) ($request->query('user_id') ?: ($contacts->first()?->id ?? 0));

        return view('chat.index', compact('contacts', 'targetId'));
    }

    public function messages(Request $request)
    {
        $request->validate([
            'target_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $myId     = Auth::id();
        $targetId = (int) $request->query('target_id');

        $messages = Message::where(function ($q) use ($myId, $targetId) {
                $q->where('sender_id', $myId)->where('receiver_id', $targetId);
            })
            ->orWhere(function ($q) use ($myId, $targetId) {
                $q->where('sender_id', $targetId)->where('receiver_id', $myId);
            })
            ->orderBy('created_at')
            ->get();

        return response()->json($messages);
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => ['required', 'integer', 'exists:users,id'],
            'message'     => ['required', 'string', 'max:1000'],
        ]);

        $msg = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => (int) $request->receiver_id,
            'message'     => trim($request->message),
            'is_read'     => false,
        ]);

        return response()->json($msg, 201);
    }
}