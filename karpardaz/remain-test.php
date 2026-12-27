<?php
require_once 'includes/sms.php';

try {
    $client = new SoapClient(
        'http://webservice.0098sms.com/service.asmx?wsdl',
        [
            'cache_wsdl' => WSDL_CACHE_NONE,
            'exceptions' => true,
            'encoding'   => 'UTF-8',
        ]
    );

    $result = $client->RemainSms([
        'username' => SMS_USERNAME,
        'password' => SMS_PASSWORD,
    ]);

    echo 'RemainSmsResult = ';
    print_r($result->RemainSmsResult ?? $result);
} catch (Throwable $e) {
    echo 'خطا: ' . htmlspecialchars($e->getMessage());
}
