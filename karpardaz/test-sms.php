<?php
require_once 'includes/sms.php';

$mobile = '09149702028'; // شماره خودت را اینجا بنویس

try {
    $client = new SoapClient(
        'http://webservice.0098sms.com/service.asmx?wsdl',
        [
            'cache_wsdl' => WSDL_CACHE_NONE,
            'exceptions' => true,
            'encoding'   => 'UTF-8',
        ]
    );

    $result = $client->SendSMS([
        'username' => SMS_USERNAME,
        'password' => SMS_PASSWORD,
        'text'     => 'تست ارسال پیامک کارپرداز',
        'mobileno' => $mobile,
        'pnlno'    => SMS_FROM,
    ]);

    echo 'SendSMSResult = ';
    print_r($result->SendSMSResult ?? $result);
} catch (Throwable $e) {
    echo 'خطا: ' . htmlspecialchars($e->getMessage());
}
