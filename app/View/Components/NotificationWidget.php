<?php

namespace App\View\Components;

use App\Models\Notification;
use Illuminate\View\Component;

class NotificationWidget extends Component
{
    public $notifications;
    public $showCount;

    /**
     * Create a new component instance.
     */
    public function __construct($showCount = 3)
    {
        $this->showCount = $showCount;
        $this->notifications = collect();
        
        if (auth()->check()) {
            $user = auth()->user();
            
            $this->notifications = Notification::where('active', true)
                ->where(function($query) use ($user) {
                    $query->where('target_audience', 'all');
                    
                    if ($user->hasRole('admin')) {
                        $query->orWhere('target_audience', 'admins');
                    }
                    
                    if ($user->hasRole('customer')) {
                        $query->orWhere('target_audience', 'customers');
                    }
                })
                ->latest()
                ->take($this->showCount)
                ->get();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.notification-widget');
    }
}
