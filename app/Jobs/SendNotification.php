<?php

namespace App\Jobs;

use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $notification;

    /**
     * Create a new job instance.
     */
    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Marquer la notification comme envoyée
            $this->notification->update([
                'sent_at' => now(),
            ]);

            // Ici vous pouvez ajouter la logique d'envoi selon l'audience
            switch ($this->notification->target_audience) {
                case 'all':
                    $this->sendToAllUsers();
                    break;
                case 'customers':
                    $this->sendToCustomers();
                    break;
                case 'admins':
                    $this->sendToAdmins();
                    break;
            }

            Log::info("Notification envoyée: {$this->notification->title}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'envoi de la notification: " . $e->getMessage());
            throw $e;
        }
    }

    private function sendToAllUsers(): void
    {
        // Logique pour envoyer à tous les utilisateurs
        // Par exemple: email, push notification, etc.
        Log::info("Envoi de notification à tous les utilisateurs: {$this->notification->title}");
    }

    private function sendToCustomers(): void
    {
        // Logique pour envoyer aux clients uniquement
        Log::info("Envoi de notification aux clients: {$this->notification->title}");
    }

    private function sendToAdmins(): void
    {
        // Logique pour envoyer aux administrateurs uniquement
        Log::info("Envoi de notification aux administrateurs: {$this->notification->title}");
    }
}
