<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the user's profile image URL
     */
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }
        
        // Image par défaut
        return asset('images/default-avatar.png');
    }

    /**
     * Les notifications de cet utilisateur
     */
    public function notifications()
    {
        return $this->belongsToMany(Notification::class)
                    ->withPivot('read_at')
                    ->withTimestamps();
    }

    /**
     * Les notifications non lues de cet utilisateur
     */
    public function unreadNotifications()
    {
        return $this->belongsToMany(Notification::class)
                    ->wherePivotNull('read_at')
                    ->withTimestamps();
    }

    /**
     * Les notifications lues de cet utilisateur
     */
    public function readNotifications()
    {
        return $this->belongsToMany(Notification::class)
                    ->wherePivotNotNull('read_at')
                    ->withTimestamps();
    }

    /**
     * Marquer une notification comme lue
     */
    public function markNotificationAsRead(Notification $notification): void
    {
        $this->notifications()->syncWithoutDetaching([
            $notification->id => ['read_at' => now()]
        ]);
    }

    /**
     * Marquer une notification comme non lue
     */
    public function markNotificationAsUnread(Notification $notification): void
    {
        $this->notifications()->updateExistingPivot($notification->id, ['read_at' => null]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllNotificationsAsRead(): void
    {
        $this->unreadNotifications()->updateExistingPivot($this->id, ['read_at' => now()]);
    }
}
