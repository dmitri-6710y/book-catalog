<?php
namespace app\components;

use Yii;
use yii\base\Component;

class SmsPilot extends Component
{
    public function send($phone, $message)
    {
        $apiKey = 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';
        $url = "https://smspilot.ru/api.php";
        $data = [
            'apikey' => $apiKey,
            'to' => urlencode($phone),
            'send' => urlencode($message),
            'from' => 'INFORM',
            'format' => 'json'
        ];
        $response = file_get_contents($url . '?' . http_build_query($data));
        Yii::info("SMS to $phone: $message, response: $response", 'sms');

        return true;
    }
}