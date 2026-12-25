<?php
// مشخصات پنل 0098SMS را فقط داخل همین فایل وارد کن.
// این اطلاعات را در گفت‌وگو ارسال نکن.
define('SMS_USERNAME', 'tsms6657');
define('SMS_PASSWORD', '....حخعقغش...');
define('SMS_FROM', '30006132'); // مثلاً 3000XXXX یا شماره اختصاصی پنل

function sendSms($mobile, $text)
{
    $mobile = trim((string)$mobile);

    if (!preg_match('/^09\d{9}$/', $mobile)) {
        return false;
    }

    if (!class_exists('SoapClient')) {
        error_log('SMS: PHP Soap extension is not enabled.');
        return false;
    }

    try {
        $client = new SoapClient(
            'http://webservice.0098sms.com/service.asmx?wsdl',
            [
                'cache_wsdl' => WSDL_CACHE_NONE,
                'exceptions' => true,
                'trace' => false,
                'encoding' => 'UTF-8',
            ]
        );

        $params = [
            'username' => SMS_USERNAME,
            'password' => SMS_PASSWORD,
            'smstext' => $text,
            'mobileno' => $mobile,
            'panelno' => SMS_FROM,
        ];

        $result = $client->__soapCall('SendSMS', [$params]);

        error_log('0098SMS result: ' . print_r($result, true));
        return true;
    } catch (Throwable $e) {
        error_log('0098SMS error: ' . $e->getMessage());
        return false;
    }
}
