<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';
require_once 'includes/sidebar.php';
require_once 'includes/sms.php';



$message = '';
$message_type = '';

// متغیرها از فایل sidebar.php و نشست کاربری خوانده می‌شوند
$current_user_id   = $_SESSION['user_id'] ?? 0;
$current_user_name = $user_name; // تعریف شده در sidebar.php
// $is_admin هم از پیش در sidebar.php محاسبه شده است

// پردازش فرم پس از ثبت
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // کارمند عادی فقط می‌تواند برای خودش ثبت کند
    $user_id     = $is_admin ? ($_POST['user_id'] ?? '') : $current_user_id;
    $leave_type  = $_POST['leave_type'] ?? '';
    $duration    = trim($_POST['duration'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $is_hourly = ($leave_type === 'hourly') ? 1 : 0;


$start_h = $_POST['start_h'] ?? '';
$start_min = $_POST['start_min'] ?? '';
$end_h   = $_POST['end_h'] ?? '';
$end_min   = $_POST['end_min'] ?? '';

$start_time = ($start_h !== '' && $start_min !== '')
    ? sprintf('%02d:%02d', (int)$start_h, (int)$start_min)
    : '';
$end_time = ($end_h !== '' && $end_min !== '')
    ? sprintf('%02d:%02d', (int)$end_h, (int)$end_min)
    : '';




// ساخت تاریخ از منوهای سال، ماه، روز
$start_y = $_POST['start_y'] ?? '';
$start_m = $_POST['start_m'] ?? '';
$start_d = $_POST['start_d'] ?? '';
$end_y   = $_POST['end_y'] ?? '';
$end_m   = $_POST['end_m'] ?? '';
$end_d   = $_POST['end_d'] ?? '';

if ($start_y !== '' && $start_m !== '' && $start_d !== '') {
    $start_date = sprintf('%04d/%02d/%02d', $start_y, $start_m, $start_d);
} else {
    $start_date = '';
}

if ($end_y !== '' && $end_m !== '' && $end_d !== '') {
    $end_date = sprintf('%04d/%02d/%02d', $end_y, $end_m, $end_d);
} else {
    $end_date = '';
}



    // نرمال‌سازی اعداد فارسی/عربی به انگلیسی
$normalize = function ($s) {
    return strtr($s, [
        '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4',
        '۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
        '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4',
        '٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
    ]);
};
$start_date = $normalize($start_date);
$end_date   = $normalize($end_date);

// تبدیل 1405/10/3 به 1405/10/03 تا مقایسه و regex درست کار کنند
$pad_date = function ($s) {
    if (!preg_match('#^(\d{4})/(\d{1,2})/(\d{1,2})$#', trim($s), $m)) {
        return $s;
    }
    return sprintf('%04d/%02d/%02d', $m[1], $m[2], $m[3]);
};
$start_date = $pad_date($start_date);
$end_date   = $pad_date($end_date);


// تاریخ امروز شمسی — بدون نیاز به افزونه intl
// مبنا: 2024-03-20 میلادی = 1403/01/01 شمسی
$tz = new DateTimeZone('Asia/Tehran');
$anchor = new DateTime('2024-03-20', $tz);
$now = new DateTime('now', $tz);
$days = (int)$anchor->diff($now)->format('%a');
if ($now < $anchor) {
    $days = -$days;
}

$jy = 1403;
$is_leap = function ($y) {
    return in_array($y % 33, [1, 5, 9, 13, 17, 22, 26, 30]);
};

while ($days >= ($is_leap($jy) ? 366 : 365)) {
    $days -= $is_leap($jy) ? 366 : 365;
    $jy++;
}
while ($days < 0) {
    $jy--;
    $days += $is_leap($jy) ? 366 : 365;
}

$month_lengths = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, $is_leap($jy) ? 30 : 29];
$jm = 1;
while ($days >= $month_lengths[$jm - 1]) {
    $days -= $month_lengths[$jm - 1];
    $jm++;
}
$today_jalali = sprintf('%04d/%02d/%02d', $jy, $jm, $days + 1);


// چون قالب YYYY/MM/DD است، مقایسه رشته‌ای = مقایسه تاریخی
$date_error = '';
if (!preg_match('/^\d{4}\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])$/', $start_date)) {
    $date_error = 'قالب تاریخ صحیح نیست. مثال: 1405/02/15';
} elseif ($start_date < $today_jalali) {
    $date_error = 'امکان ثبت مرخصی در تاریخ گذشته وجود ندارد.';
} elseif (!empty($end_date) && !preg_match('/^\d{4}\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])$/', $end_date)) {
    $date_error = 'قالب تاریخ پایان صحیح نیست.';
} elseif (!empty($end_date) && $end_date < $start_date) {
    $date_error = 'تاریخ پایان نمی‌تواند قبل از تاریخ شروع باشد.';
}




// مرخصی ساعتیِ امروز: ساعت شروع نباید گذشته باشد
if (!$date_error && $is_hourly && $start_date === $today_jalali
    && !empty($start_time) && $start_time < date('H:i')) {
    $date_error = 'ساعت شروع مرخصی ساعتی نباید در گذشته باشد.';
}


// مرخصی ساعتی فقط در بازه کاری 08:00 تا 17:00 و با پایان بعد از شروع مجاز است
if (!$date_error && $is_hourly) {
    if (empty($start_time) || empty($end_time)) {
        $date_error = 'برای مرخصی ساعتی، ساعت شروع و پایان الزامی است.';
    } elseif ($start_time < '08:00' || $end_time > '17:00') {
        $date_error = 'مرخصی ساعتی فقط بین ساعت ۸ صبح تا ۵ عصر قابل ثبت است.';
    } elseif ($end_time <= $start_time) {
        $date_error = 'ساعت پایان باید بعد از ساعت شروع باشد.';
    }
}


// جلوگیری از ثبت مرخصی تکراری یا هم‌پوشان
if ($date_error === '' && !empty($user_id)) {
    $effective_end = $is_hourly ? $start_date : ($end_date ?: $start_date);

    if ($is_hourly) {
        // مرخصی ساعتی: فقط اگر ساعت‌ها هم‌پوشانی داشته باشند خطا بده
        $dup_stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM leave_requests
            WHERE user_id = ?
              AND status <> 'rejected'
              AND start_date = ?
              AND is_hourly = 1
              AND ? > start_time
              AND ? < end_time
        ");
        $dup_stmt->execute([
            $user_id,
            $start_date,
            $end_time,
            $start_time
        ]);
    } else {
        // مرخصی روزانه: اگر بازه تاریخ‌ها با هم تداخل داشته باشند خطا بده
        $dup_stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM leave_requests
            WHERE user_id = ?
              AND status <> 'rejected'
              AND NOT (end_date < ? OR start_date > ?)
        ");
        $dup_stmt->execute([
            $user_id,
            $start_date,
            $effective_end
        ]);
    }

    if ((int)$dup_stmt->fetchColumn() > 0) {
        $date_error = 'برای این تاریخ، قبلاً درخواست مرخصی ثبت شده است.';
    }
}



    if (empty($user_id) || empty($leave_type) || empty($start_date)) {
        $message = 'لطفاً فیلدهای الزامی را تکمیل کنید.';
        $message_type = 'error';

} elseif ($date_error !== '') {
    $message = $date_error;
    $message_type = 'error';
} else {
            
            if (!$is_hourly && empty($end_date)) {
                $end_date = $start_date;
            }

            try {
                $sql = "INSERT INTO leave_requests 
                        (user_id, type, is_hourly, start_date, end_date, start_time, end_time, duration, description, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $user_id,
                    $leave_type,
                    $is_hourly,
                    $start_date,
                    $is_hourly ? $start_date : $end_date,
                    $is_hourly ? $start_time : null,
                    $is_hourly ? $end_time : null,
                    $duration,
                    $description
                ]);

                                    // ارسال پیامک به همه مدیران دارای موبایل
                    require_once 'includes/sms.php';

                    $leave_id = $pdo->lastInsertId();

                    $stmt = $pdo->prepare("
                        SELECT lr.*, u.full_name
                        FROM leave_requests lr
                        JOIN users u ON lr.user_id = u.id
                        WHERE lr.id = ?
                    ");
                    $stmt->execute([$leave_id]);
                    $leave = $stmt->fetch();

                    $type_labels = [
                        'daily'   => 'روزانه (استحقاقی)',
                        'hourly'  => 'ساعتی',
                        'sick'    => 'روزانه (استعلاجی)',
                        'mission' => 'ماموریت',
                    ];
                    $type_label = $type_labels[$leave['type']] ?? $leave['type'];

                    $sms_text = "درخواست مرخصی جدید\n"
                        . "کارمند: {$leave['full_name']}\n"
                        . "نوع: {$type_label}\n"
                        . "تاریخ: {$leave['start_date']}"
                        . (!empty($leave['end_date']) && $leave['end_date'] !== $leave['start_date']
                            ? " تا {$leave['end_date']}" : "")
                        . "\nبرای بررسی وارد سامانه شوید.";

                    $admins = $pdo->query("
                        SELECT mobile FROM users
                        WHERE role_id IN (
                            SELECT id FROM roles
                            WHERE role_name IN ('super_admin','manager')
                            OR title IN ('مدیر ارشد','مدیر')
                        )
                        AND mobile IS NOT NULL AND mobile <> ''
                    ")->fetchAll(PDO::FETCH_COLUMN);

                    foreach ($admins as $admin_mobile) {
                        sendSms($admin_mobile, $sms_text);
                    }

                    // پیام رسید به کاربر
                    $user_mobile_stmt = $pdo->prepare("SELECT mobile FROM users WHERE id = ?");
                    $user_mobile_stmt->execute([$leave['user_id']]);
                    $user_mobile = $user_mobile_stmt->fetchColumn();

                    if (!empty($user_mobile)) {
                        $user_sms_text = "درخواست مرخصی شما ثبت شد و در انتظار بررسی مدیر است\n"
                            . "نوع: {$type_label}\n"
                            . "تاریخ: {$leave['start_date']}"
                            . (!empty($leave['end_date']) && $leave['end_date'] !== $leave['start_date']
                                ? " تا {$leave['end_date']}" : "");

                        sendSms($user_mobile, $user_sms_text);
                    }


                $message = 'درخواست مرخصی با موفقیت ثبت شد.';
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = 'خطا در ثبت اطلاعات: ' . $e->getMessage();
                $message_type = 'error';
            }
        }
    }





// لیست کاربران فقط برای مدیر لود شود
$users = [];
if ($is_admin) {
    $stmt = $pdo->query("SELECT id, full_name, personnel_code FROM users ORDER BY full_name ASC");
    $users = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت مرخصی جدید - سامانه کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(40, 58, 75, 0.06);
            max-width: 650px;
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-weight: 600;
            font-size: 14px;
            color: var(--text);
        }
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            padding: 10px 14px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            width: 100%;
        }
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: var(--sky);
        }
        .btn-submit {
            background-color: var(--sky);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 15px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background-color: var(--sky-dark);
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <main class="main-content">
        <header class="topbar">
            <h2 style="margin: 0; color: #fff; font-size: 20px;">ثبت درخواست مرخصی / خروج</h2>
        </header>

        <div class="dashboard">
            <div class="form-card">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="user_id">نام و نام خانوادگی:</label>
                        <?php if ($is_admin): ?>
                            <select name="user_id" id="user_id" required>
                                <option value="">-- انتخاب پرسنل --</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo $u['id']; ?>">
                                        <?php echo htmlspecialchars($u['full_name'] . ' (' . $u['personnel_code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" value="<?php echo htmlspecialchars($current_user_name); ?>" readonly style="background-color: #f1f4f7; cursor: not-allowed;">
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="leave_type">نوع مرخصی:</label>
                        <select name="leave_type" id="leave_type" required onchange="toggleHourlyFields()">
                            <option value="daily">روزانه (استحقاقی)</option>
                            <option value="sick">روزانه (استعلاجی)</option>
                            <option value="hourly">ساعتی</option>

                            <option value="mission">ماموریت / خروج موقت</option>
                        </select>
                    </div>



                    <div class="form-group">
                    <label>تاریخ:</label>
                    <div style="display:flex; gap:10px;">
                        <select name="start_y" id="start_y" required style="flex:1;">
                            <option value="">سال</option>
                            <?php for ($y = 1405; $y <= 1412; $y++): ?>
                                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>

                        <select name="start_m" id="start_m" required style="flex:1;">
                            <option value="">ماه</option>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
                            <?php endfor; ?>
                        </select>

                        <select name="start_d" id="start_d" required style="flex:1;">
                            <option value="">روز</option>
                            <?php for ($d = 1; $d <= 31; $d++): ?>
                                <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div id="daily_fields" class="form-group">
    <label>تاریخ پایان (اختیاری در صورت یک‌روزه بودن):</label>
    <div style="display:flex; gap:10px;">
        <select name="end_y" id="end_y" style="flex:1;">
            <option value="">سال</option>
            <?php for ($y = 1405; $y <= 1412; $y++): ?>
                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
            <?php endfor; ?>
        </select>

        <select name="end_m" id="end_m" style="flex:1;">
            <option value="">ماه</option>
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
            <?php endfor; ?>
        </select>

        <select name="end_d" id="end_d" style="flex:1;">
            <option value="">روز</option>
            <?php for ($d = 1; $d <= 31; $d++): ?>
                <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
            <?php endfor; ?>
        </select>
    </div>
</div>



<div id="hourly_fields" class="form-group" style="display: none; background: #f8fbfe; padding: 15px; border-radius: 8px; border: 1px solid var(--sky);">
    <label style="margin-bottom: 8px; display: block; font-weight: bold; color: var(--brown);">ساعت خروج و بازگشت:</label>
    <div style="display: flex; gap: 15px;">

        <div style="flex: 1;">
            <label style="font-size: 12px;">از ساعت:</label>
            <div style="display:flex; gap:6px;">
                <select name="start_h" id="start_h" style="flex:1;">
                    <option value="">ساعت</option>
                    <?php for ($h = 8; $h <= 17; $h++): ?>
                        <option value="<?php echo $h; ?>"><?php echo sprintf('%02d', $h); ?></option>
                    <?php endfor; ?>
                </select>
                <select name="start_min" id="start_min" style="flex:1;">
                    <option value="">دقیقه</option>
                    <?php foreach (['00','15','30','45'] as $m): ?>
                        <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="flex: 1;">
            <label style="font-size: 12px;">تا ساعت:</label>
            <div style="display:flex; gap:6px;">
                <select name="end_h" id="end_h" style="flex:1;">
                    <option value="">ساعت</option>
                    <?php for ($h = 8; $h <= 17; $h++): ?>
                        <option value="<?php echo $h; ?>"><?php echo sprintf('%02d', $h); ?></option>
                    <?php endfor; ?>
                </select>
                    <select name="end_min" id="end_min" style="flex:1;">
                    <option value="">دقیقه</option>
                    <?php foreach (['00','15','30','45'] as $m): ?>
                        <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

    </div>
</div>

<!-- 
                    <div class="form-group">
                        <label for="duration">مدت زمان (اختیاری):</label>
                        <input type="text" name="duration" id="duration" placeholder="مثال: ۲ روز یا ۳ ساعت">
                    </div> -->

                    <div class="form-group">
                        <label for="description">علت / توضیحات:</label>
                        <textarea name="description" id="description" rows="3" placeholder="توضیحات تکمیلی..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">ثبت درخواست</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function toggleHourlyFields() {
            var leaveType = document.getElementById('leave_type').value;
            var hourlyBox = document.getElementById('hourly_fields');
            var dailyBox = document.getElementById('daily_fields');
            
            if (leaveType === 'hourly') {
                hourlyBox.style.display = 'block';
                dailyBox.style.display = 'none';
            } else {
                hourlyBox.style.display = 'none';
                dailyBox.style.display = 'block';
            }
        }


function buildDate(yId, mId, dId) {
    var y = document.getElementById(yId).value;
    var m = document.getElementById(mId).value;
    var d = document.getElementById(dId).value;

    if (!y || !m || !d) {
        return '';
    }

    return y + '/' + m.padStart(2, '0') + '/' + d.padStart(2, '0');
}

document.querySelector('form').addEventListener('submit', function (e) {
    var start = buildDate('start_y', 'start_m', 'start_d');
    var end = buildDate('end_y', 'end_m', 'end_d');

    var today = new Intl.DateTimeFormat('fa-IR-u-nu-latn', {
        calendar: 'persian',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    }).format(new Date());

    if (start && start < today) {
        e.preventDefault();
        alert('امکان ثبت مرخصی در تاریخ گذشته وجود ندارد.');
        return;
    }

    if (end && end < start) {
        e.preventDefault();
        alert('تاریخ پایان نمی‌تواند قبل از تاریخ شروع باشد.');
    }
});



    </script>
</body>
</html>
