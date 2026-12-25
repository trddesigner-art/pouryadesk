<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet">

<!-- jQuery این قسمت برای ردست کردم تاریخ شمسی اضافه شد -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>

<!-- Persian Date and Datepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/persian-date@1.0.6/dist/persian-date.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>


    <style>
        body {
            margin: 0;
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            background: #f8f9fa;
        }
        .sidebar {
            width: 220px;
            background: #343a40;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            padding: 20px;
        }
        .sidebar h3 {
            color: #fff;
            margin-bottom: 20px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            color: #adb5bd;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #495057;
            color: #fff;
        }
        .main {
            margin-right: 240px;
            padding: 30px;
        }
        table {
            border-collapse: collapse !important;
            width: 100%;
        }
        table th,
        table td {
            border: 1px solid #dee2e6 !important;
            padding: 0.75rem;
            vertical-align: middle;
        }
        table thead {
            background-color: #e9ecef;
        }

    .btn-main {
        display: inline-block;
        background-color: #709990af; /* آبی اصلی */
        color: white;
        border: 1px solid #0d6efd;
        padding: 6px 18px;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }

    .btn-main:hover {
        background-color: #0b5ed7;
        border-color: #0b5ed7;
        color: #fff;
    }

    .btn-main i {
        vertical-align: middle;
    }

    /* حذف بک‌گراند و سایه پیش‌فرض بوت‌استرپ */
.sidebar .accordion-button {
    background: transparent !important;
    color: #adb5bd !important;
    box-shadow: none !important;
    padding: 10px;
    border: none;
}

/* حالت هاور شبیه بقیه لینک‌ها */
.sidebar .accordion-button:hover {
    background: #495057 !important;
    color: #fff !important;
}

/* وقتی منو باز است */
.sidebar .accordion-button:not(.collapsed) {
    background: #495057 !important;
    color: #fff !important;
}

/* لینک‌های داخل ساب‌منو */
.sidebar .accordion-body a {
    display: block;
    padding: 10px 20px;
    color: #adb5bd;
    text-decoration: none;
}

.sidebar .accordion-body a:hover {
    background: #495057;
    color: #fff;
}

/* حذف کادر پیش‌فرض آکاردئون */
.sidebar .accordion-item {
    border: none !important;
}

/* بک گراند آکاردئون شفاف */
.sidebar .accordion-button {
    background-color: transparent !important;
    color: inherit; /* رنگ متن مثل بقیه */
    box-shadow: none; /* حذف خط دور */
}

/* فلش آکاردئون */
.sidebar .accordion-button::after {
    filter: brightness(1.3); /* کمی روشن‌تر از بک‌گراند */
}

/* حذف رنگ فعال شدن پیش‌فرض */
.sidebar .accordion-button:not(.collapsed) {
    background-color: transparent !important;
    color: inherit;
}




    
</style>

        @stack('styles')

</head>

@yield('scripts')



<body>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <div class="sidebar">
        <img src="{{ asset('images/Logo-hamrahcabinet.png') }}" alt="لوگوی همراه کابینت" style="height: 150px;" class="mb-3">

<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-bar-chart ms-2"></i> داشبورد
</a>


        <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt ms-2"></i> فاکتورها
        </a>
        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people ms-2"></i> مشتری‌ها
        </a>
        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase ms-2"></i> خدمات
        </a>


<div class="accordion" id="sidebarAccordion">


    <!-- منوی بانکداری -->
    <div class="accordion-item bg-dark">
        <h2 class="accordion-header" id="headingBanking">
            <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBanking" aria-expanded="false" aria-controls="collapseBanking">
                🏦 بانکداری
            </button>
        </h2>
        <div id="collapseBanking" class="accordion-collapse collapse" aria-labelledby="headingBanking" data-bs-parent="#sidebarAccordion">
            <div class="accordion-body p-0 bg-dark">
                <ul class="list-unstyled mb-0">
                    <li>
                        <a class="nav-link ps-4 text-white" href="{{ route('expenses.index') }}">💸 پرداختی‌ها</a>
                    </li>
                    <li>
                        <a class="nav-link ps-4 text-white" href="{{ route('received-payments.create') }}">➕  دریافتی</a>
                    </li>
                    <li>
                        <a class="nav-link ps-4 text-white" href="{{ route('banks.index') }}">🏦 تعریف بانک</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>



    <!-- منوی گزارش‌ها -->
    <div class="accordion-item bg-dark">
        <h2 class="accordion-header" id="headingReports">
            <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReports" aria-expanded="false" aria-controls="collapseReports">
                📊 گزارش‌ها
            </button>
        </h2>
        <div id="collapseReports" class="accordion-collapse collapse" aria-labelledby="headingReports" data-bs-parent="#sidebarAccordion">
            <div class="accordion-body p-0 bg-dark">
                <ul class="list-unstyled mb-0">
                    <li>
                        <a class="nav-link ps-4 text-white" href="{{ route('reports.bankBalance') }}">💰 موجودی بانک‌ها</a>
                    </li>
                    <li>
                        <a class="nav-link ps-4 text-white" href="{{ route('reports.charts') }}">📊 نمودارها</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>



</div>

    </a>
</li>


    </div>
    <div class="main">
        @yield('content')
    </div>

    <!-- اسکریپت‌های اصلی -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('scripts')
    @stack('scripts')


</body>
</html>

