<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotification;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::query();

        // Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->latest()->paginate(10);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,promotion,product,system,stock',
            'target_audience' => 'required|in:all,customers,admins',
            'scheduled_at' => 'nullable|date|after:now',
            'active' => 'boolean',
        ]);

        $data = $request->all();
        $data['active'] = $request->has('active');

        $notification = Notification::create($data);

        // Si la notification est active et programmée pour maintenant ou dans le futur
        if ($notification->active && $notification->scheduled_at && $notification->scheduled_at <= now()) {
            SendNotification::dispatch($notification);
        }

        return redirect()->route('admin.notifications.index')->with('success', 'Notification créée avec succès');
    }

    public function show(Notification $notification)
    {
        return view('admin.notifications.show', compact('notification'));
    }

    public function edit(Notification $notification)
    {
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(Request $request, Notification $notification)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,promotion,product,system,stock',
            'target_audience' => 'required|in:all,customers,admins',
            'scheduled_at' => 'nullable|date|after:now',
            'active' => 'boolean',
        ]);

        $data = $request->all();
        $data['active'] = $request->has('active');

        $notification->update($data);

        // Si la notification est active et programmée pour maintenant ou dans le futur
        if ($notification->active && $notification->scheduled_at && $notification->scheduled_at <= now() && !$notification->sent_at) {
            SendNotification::dispatch($notification);
        }

        return redirect()->route('admin.notifications.index')->with('success', 'Notification mise à jour avec succès');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', 'Notification supprimée avec succès');
    }
}
