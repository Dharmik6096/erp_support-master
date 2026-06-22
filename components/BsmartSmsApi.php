<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\base\Component;
use linslin\yii2\curl\Curl;

class BsmartSmsApi extends Component {

    public function getStatusMsg($status) {
        return $this->msgs[$status];
    }

    public function sendSmsPOST($mobileNumber, $message, $language = FALSE) {
        $url = "http://www.smsidea.co.in/SmsStatuswithId.aspx";
        $param = [
            'mobile' => '9712147065',
            'pass' => 'SYSID',
            'senderid' => 'EIPLMC',
            'to' => $mobileNumber,
            'msg' => $message,
        ];
        if ($language) {
            $param['msgtype'] = 'uc';
        }
        $curl = new Curl();
        $response = $curl->setHeaders([
                    'ContentType' => 'application/x-www-form-urlencoded',
                ])->setPostParams($param)
                ->post($url);
        $result = $curl->response;
        return $result;
    }

}
