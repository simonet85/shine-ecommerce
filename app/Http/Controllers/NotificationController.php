<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Affiche la liste des notifications pour l'utilisateur connecté
     */
    public function index()
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Récupérer les notifications pertinentes pour l'utilisateur
        $notifications = Notification::where('active', true)
            ->where(function($query) use ($user) {
                $query->where('target_audience', 'all');
                
                // Si l'utilisateur a le rôle admin
                if ($user->hasRole('admin')) {
                    $query->orWhere('target_audience', 'admins');
                }
                
                // Si l'utilisateur a le rôle customer
                if ($user->hasRole('customer')) {
                    $query->orWhere('target_audience', 'customers');
                }
            })
            ->latest()
            ->paginate(10);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Affiche une notification spécifique
     */
    public function show(Notification $notification)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier que l'utilisateur peut voir cette notification
        if (!$this->canViewNotification($user, $notification)) {
            abort(403, 'Vous n\'avez pas accès à cette notification.');
        }

        // Marquer automatiquement comme lue quand l'utilisateur la consulte
        if (!$notification->isReadBy($user)) {
            $user->markNotificationAsRead($notification);
        }

        return view('notifications.show', compact('notification'));
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Notification $notification)
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['error' => 'Non autorisé'], 401);
        }
        
        // Vérifier que l'utilisateur peut voir cette notification
        if (!$this->canViewNotification($user, $notification)) {
            abort(403, 'Accès non autorisé');
        }
        
        // Marquer comme lue
        $user->markNotificationAsRead($notification);
        
        return redirect()->back()->with('success', 'Notification marquée comme lue');
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead()
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['error' => 'Non autorisé'], 401);
        }
        
        // Récupérer toutes les notifications non lues de l'utilisateur
        $unreadNotifications = Notification::where('active', true)
            ->where(function($query) use ($user) {
                $query->where('target_audience', 'all');
                
                if ($user->hasRole('admin')) {
                    $query->orWhere('target_audience', 'admins');
                }
                
                if ($user->hasRole('customer')) {
                    $query->orWhere('target_audience', 'customers');
                }
            })
            ->whereDoesntHave('users', function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->whereNotNull('read_at');
            })
            ->get();
        
        // Marquer toutes comme lues
        foreach ($unreadNotifications as $notification) {
            $user->markNotificationAsRead($notification);
        }
        
        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues');
    }

    /**
     * Marquer une notification comme non lue
     */
    public function markAsUnread(Notification $notification)
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['error' => 'Non autorisé'], 401);
        }
        
        // Vérifier que l'utilisateur peut voir cette notification
        if (!$this->canViewNotification($user, $notification)) {
            abort(403, 'Accès non autorisé');
        }
        
        // Marquer comme non lue
        $user->markNotificationAsUnread($notification);
        
        return redirect()->back()->with('success', 'Notification marquée comme non lue');
    }

    /**
     * Vérifier si un utilisateur peut voir une notification
     */
    private function canViewNotification($user, $notification): bool
    {
        return $notification->active && (
            $notification->target_audience === 'all' ||
            ($notification->target_audience === 'admins' && $user->hasRole('admin')) ||
            ($notification->target_audience === 'customers' && $user->hasRole('customer'))
        );
    }
}
