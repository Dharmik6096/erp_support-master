<?php

namespace app\components;

use yii;
use yii\base\Component;

class CurlHelper extends Component
{
    public $url = 'https://portal.zinghr.com/2015/route/Integration/SyncSwipeData';
    public $subscriptionName = 'Everest';
    public $token = 'af9a0f4923fd4e82bfb148cc04b24729';
    public $body = [];

    public function sendRequest()
    {
        try {
            $url = $this->url;
            $data = [
                'SubscriptionName' => $this->subscriptionName,
                'Token' => $this->token,
                'SwipeData' => $this->body,
            ];
            $data = json_encode($data);
            $ch = curl_init($url);
            if ($ch === false) {
                throw new \Exception('cURL initialization failed.');
            }
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new \Exception('cURL error: ' . curl_error($ch));
            }
            curl_close($ch);
            $response = json_decode($response, true);
            return $response;
        } catch (\Exception $e) {
            Yii::error('Error in CurlHelper: ' . $e->getMessage());
            return false;
        }
    }
}
