<?php

namespace app\components;

use Yii;
use AfricasTalking\SDK\AfricasTalking;

class SmsService
{
    public function sendSms($phone, $message)
    {
        $username = "sandbox"; // test mode
        $apiKey = "YOUR_API_KEY"; // kutoka Africa's Talking dashboard

        $AT = new AfricasTalking($username, $apiKey);
        $sms = $AT->sms();

        try {
            $result = $sms->send([
                'to' => $phone,
                'message' => $message,
                'from' => 'QUEUE'
            ]);

            // HII NI MUHIMU KWA TESTING
            Yii::info("SMS RESPONSE: " . json_encode($result));

            echo "<pre>";
            print_r($result);
            echo "</pre>";

            return $result;

        } catch (\Exception $e) {

            echo "<pre>";
            echo "ERROR: " . $e->getMessage();
            echo "</pre>";

            return false;
        }
    }
}