<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->status === 'read') {
            $query->where('is_read', true);
        }

        $messages = $query->orderBy('is_read')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
            'read' => Message::where('is_read', true)->count(),
            'today' => Message::whereDate('created_at', today())->count(),
        ];

        return view('admin.messages.index', compact('messages', 'stats'));
    }

    public function show(Message $message)
    {
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        $stats = [
            'total' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
        ];

        return view('admin.messages.show', compact('message', 'stats'));
    }

    public function toggleRead(Message $message)
    {
        $message->update(['is_read' => !$message->is_read]);

        return back()->with(
            'success',
            $message->is_read ? 'Message marked as read.' : 'Message marked as unread.'
        );
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}