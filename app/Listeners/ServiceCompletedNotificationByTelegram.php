<?php

namespace App\Listeners;

use App\Events\ServiceCompletedEvent;
use App\Traits\Notificator;
use Illuminate\Support\Facades\Log;

class ServiceCompletedNotificationByTelegram
{
    use Notificator;

    /**
     * Create the event listener.
     */
    public function __construct(
        
    ){ }

    /**
     * Handle the event.
     */
    public function handle(ServiceCompletedEvent $event): void
    {
        $phoneNumber = $event->service->client->phone ?? null;

        if (is_null($phoneNumber)){
            Log::info("Client phone number not found for service: " . $event->service->id);

            return;
        }

        try {
            $this->sendNotification('Service completed notification sent: ' . $phoneNumber, 'HTML');

            $this->sendNotification(
                sprintf("<b>Service completed:</b> <u>%s</u>\n<b>Car:</b> <u>%s</u>\n<b>Client:</b> <u>%s</u>\n<b>Fault:</b> %s", 
                    $event->service->id,
                    $event->service->car->fullName,
                    $event->service->client->name,
                    $event->service->fault
                ), 'HTML'
            );

        } catch (\Exception $e){
            Log::info("SERVICE COMPLETED LISTENER ERROR | MESSAGE: {$e->getMessage()}");
            
            return;
        }
    }
}
