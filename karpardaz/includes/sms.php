<?php
// مشخصات پنل 0098SMS را فقط داخل همین فایل وارد کن.
// این اطلاعات را در گفت‌وگو ارسال نکن.
define('SMS_USERNAME', 'tsms6657');
define('SMS_PASSWORD', 'Sy4h6)m^P1tB');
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

        $result = $client->SendSMS([
            'username' => SMS_USERNAME,
            'password' => SMS_PASSWORD,
            'text'     => $text,
            'mobileno' => $mobile,
            'pnlno'    => SMS_FROM,
        ]);

        error_log('0098SMS result: ' . print_r($result, true));

        $code = $result->SendSMSResult ?? -999;
        return is_numeric($code) && (int)$code > 0;


    } catch (Throwable $e) {
        error_log('0098SMS error: ' . $e->getMessage());
        return false;
    }
}
