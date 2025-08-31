<?php

namespace App\Console\Commands;

use App\Jobs\SendNotification;
use App\Models\Notification;
use Illuminate\Console\Command;

class ProcessScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:process-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Traite les notifications programmées et les envoie';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Traitement des notifications programmées...');

        // Récupérer les notifications programmées qui doivent être envoyées maintenant
        $notifications = Notification::where('active', true)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->whereNull('sent_at')
            ->get();

        if ($notifications->isEmpty()) {
            $this->info('Aucune notification programmée à traiter.');
            return 0;
        }

        $this->info("Traitement de {$notifications->count()} notification(s)...");

        foreach ($notifications as $notification) {
            $this->info("Envoi de la notification: {$notification->title}");
            
            // Dispatch le job pour envoyer la notification
            SendNotification::dispatch($notification);
        }

        $this->info('Toutes les notifications ont été mises en queue pour envoi.');
        return 0;
    }
}
