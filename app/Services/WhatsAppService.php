<?php

namespace App\Services;

use Aws\SocialMessaging\SocialMessagingClient;
use Aws\Exception\AwsException;

class WhatsAppService
{
    protected SocialMessagingClient $client;

    public function __construct()
    {
        $this->client = new SocialMessagingClient([
            'version' => 'latest',
            'region' => config('services.whatsapp.region'),
        ]);
    }

    public function serviceCompletedMessage(string $phone): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $phone,
            'type' => 'template',
            'template' => [
                'name' => "hello_customer",
                'language' => [
                    'code' => 'es_MX'
                ],
            ],
        ];

        try {
            $response = $this->client->sendWhatsAppMessage([
                'originationPhoneNumberId' => config(
                    'services.whatsapp.phone_number_id'
                ),
                'metaApiVersion' => config(
                    'services.whatsapp.api_version'
                ),
                'message' => json_encode(
                    $payload,
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                ),
            ]);

            return [
                'success' => true,
                'message_id' => $response['messageId'],
            ];

        } catch (AwsException $e) {

            return [
                'success'    => false,
                'message'    => $e->getAwsErrorMessage() ?? $e->getMessage(),
                'error_code' => $e->getAwsErrorCode(),
            ];
        }
    }
}
