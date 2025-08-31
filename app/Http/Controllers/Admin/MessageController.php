<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            // Admins voient tous les messages
            $query = Message::query();
        } else {
            // Clients voient seulement leurs messages
            $query = Message::query()->where('user_id', $user->id);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
        }

        // Read status filter
        if ($request->filled('read')) {
            $query->where('read', $request->read === 'read');
        }

        $messages = $query->latest()->paginate(10);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur peut voir ce message
        if (!$user->hasRole('admin') && $message->user_id !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }
        
        // Mark as read when viewed
        if (!$message->read) {
            $message->update(['read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message supprimé avec succès');
    }

    public function markAsRead(Message $message)
    {
        $message->update(['read' => true]);
        return response()->json(['success' => true, 'message' => 'Message marqué comme lu']);
    }

    public function markAllAsRead()
    {
        Message::where('read', false)->update(['read' => true]);
        return redirect()->route('admin.messages.index')->with('success', 'Tous les messages ont été marqués comme lus');
    }
}
