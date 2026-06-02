<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $this->from = config('services.twilio.whatsapp_from');
    }

    public function sendWhatsAppMessage($to, $body, $contentSid = null, $variables = [])
    {
        $data = [
            "from" => $this->from,
            "body" => $body
        ];

        if ($contentSid) {
            $data["contentSid"] = $contentSid;
            $data["contentVariables"] = json_encode($variables);
        }

        return $this->client->messages->create(
            "whatsapp:" . $to,
            $data
        );
    }
}