<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class ServiceCompletedNotificationByWhatsapp
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private WhatsAppService $whatsappService
    ) {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $phoneNumber = $event->service->client->phone ?? null;

        if (is_null($phoneNumber)){
            Log::info("Client phone number not found for service: " . $event->service->id);

            return;
        }

        try {
            $phoneNumbers = [
                '+529991210261', // Marcos Tzuc Cen
                '+529994484463', // Javier Rubio Magaña
            ];

            foreach ($phoneNumbers as $phoneNumber) {
                $response = $this->whatsappService->serviceCompletedMessage($phoneNumber);
                
                Log::info("SERVICE COMPLETED NOTIFICATION RESPONSE | MESSAGE: {$response}");
                sleep(1);
            }

        } catch (\Exception $er){
            Log::info("SERVICE COMPLETED NOTIFICATION ERROR | MESSAGE: {$er->getMessage()}");
            
            return;
        }
    }
}
