<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'target_audience',
        'scheduled_at',
        'active',
        'sent_at',
    ];

    protected $casts = [
        'active' => 'boolean',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Les utilisateurs qui ont lu cette notification
     */
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('read_at')
                    ->withTimestamps();
    }

    /**
     * Vérifier si un utilisateur a lu cette notification
     */
    public function isReadBy(User $user): bool
    {
        return $this->users()
                    ->where('user_id', $user->id)
                    ->whereNotNull('read_at')
                    ->exists();
    }

    /**
     * Marquer comme lue par un utilisateur
     */
    public function markAsReadBy(User $user): void
    {
        $this->users()->syncWithoutDetaching([
            $user->id => ['read_at' => now()]
        ]);
    }

    /**
     * Marquer comme non lue par un utilisateur
     */
    public function markAsUnreadBy(User $user): void
    {
        $this->users()->updateExistingPivot($user->id, ['read_at' => null]);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeScheduled($query)
    {
        return $query->whereNotNull('scheduled_at')->where('scheduled_at', '>', now());
    }

    public function getTypeBadgeAttribute()
    {
        $types = [
            'info' => 'bg-blue-100 text-blue-800',
            'success' => 'bg-green-100 text-green-800',
            'warning' => 'bg-yellow-100 text-yellow-800',
            'error' => 'bg-red-100 text-red-800',
            'promotion' => 'bg-purple-100 text-purple-800',
            'product' => 'bg-indigo-100 text-indigo-800',
            'system' => 'bg-orange-100 text-orange-800',
            'stock' => 'bg-red-100 text-red-800',
        ];

        return $types[$this->type] ?? 'bg-gray-100 text-gray-800';
    }
}
