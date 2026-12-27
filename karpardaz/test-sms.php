<?php
require_once 'includes/sms.php';

$mobile = '09149702028'; // <-- شماره موبایل خودت را اینجا بنویس
$text = 'تست ارسال پیامک کارپرداز';

$result = sendSms($mobile, $text);

echo $result ? 'ارسال موفق بود' : 'ارسال ناموفق بود';
