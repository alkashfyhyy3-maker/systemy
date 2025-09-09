<?php
// app/Services/WhatsAppService.php

namespace App\Services;

use GuzzleHttp\Client;
use App\Models\CompanyWhatsappSetting;
use Illuminate\Support\Facades\Crypt;

class WhatsAppService
{
    protected $client;
    protected $token;
    protected $phoneNumberId;
    protected $companyId;

    public function __construct($companyId)
    {
        $this->companyId = $companyId;
        $settings = CompanyWhatsappSetting::where('company_id', $companyId)->first();

        if ($settings && $settings->is_connected) {
            $this->token = Crypt::decryptString($settings->access_token);
            $this->phoneNumberId = $settings->phone_number_id;
        }

        $this->client = new Client([
            'base_uri' => 'https://graph.facebook.com/v19.0/',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
                'Content-Type' => 'application/json',
            ]
        ]);
    }

    public function sendMessage($to, $message)
    {
        if (!$this->token) {
            throw new \Exception('إعدادات واتساب غير متوفرة لهذه الشركة');
        }

        try {
            $response = $this->client->post($this->phoneNumberId . '/messages', [
                'json' => [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => ['body' => $message]
                ]
            ]);

            $responseData = json_decode($response->getBody(), true);

            \App\Models\WhatsappMessage::create([
                'company_id' => $this->companyId,
                'to' => $to,
                'message' => $message,
                'status' => 'sent',
                'message_id' => $responseData['messages'][0]['id'] ?? null,
                'sent_at' => now(),
            ]);

            return $responseData;
        } catch (\Exception $e) {
            \App\Models\WhatsappMessage::create([
                'company_id' => $this->companyId,
                'to' => $to,
                'message' => $message,
                'status' => 'failed',
                'sent_at' => now(),
            ]);

            throw $e;
        }
    }

    public function getTemplates()
    {
        if (!$this->token) {
            throw new \Exception('إعدادات واتساب غير متوفرة لهذه الشركة');
        }

        $response = $this->client->get($this->businessAccountId . '/message_templates');
        return json_decode($response->getBody(), true);
    }
}
?>
