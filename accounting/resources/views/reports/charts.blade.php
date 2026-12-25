@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- نمودار درآمد ماهانه --}}
    <h2 class="mb-4">نمودار درآمد ماهانه</h2>
    <div class="card mb-5">
        <div class="card-body">
            <canvas id="incomeChart" height="100"></canvas>
        </div>
    </div>

    {{-- نمودار هزینه ماهانه --}}
    <h2 class="mb-4">نمودار هزینه ماهانه</h2>
    <div class="card mb-5">
        <div class="card-body">
            <canvas id="expenseChart" height="100"></canvas>
        </div>
    </div>

    {{-- نمودار سود خالص --}}
    <h2 class="mb-4">نمودار سود خالص</h2>
    <div class="card mb-5">
        <div class="card-body">
            <canvas id="profitChart" height="100"></canvas>
        </div>
    </div>

    {{-- نمودار سفارش خدمات --}}
    <h2 class="mb-4">نمودار سفارش خدمات به تفکیک ماه</h2>
    <div class="card mb-5">
        <div class="card-body" style="height: 400px;">
            <canvas id="serviceOrdersChart"></canvas>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn-font/dist/font-face.css" rel="stylesheet">

<script>
    const fontConfig = {
        size: 14,
        family: 'Vazirmatn'
    };

    // تبدیل تاریخ میلادی به شمسی
    function toJalali(gy, gm, gd) {
        const g_d_m = [0, 31, (gy % 4 === 0 && gy % 100 !== 0) || (gy % 400 === 0) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        let jy = (gy <= 1600) ? 0 : 979;
        gy -= (gy <= 1600) ? 621 : 1600;
        let days = (365 * gy) + Math.floor((gy + 3) / 4) - Math.floor((gy + 99) / 100) + Math.floor((gy + 399) / 400);
        for (let i = 0; i < gm; ++i) days += g_d_m[i];
        days += gd - 1;
        let j_day_no = days - 79;
        let j_np = Math.floor(j_day_no / 12053);
        j_day_no %= 12053;
        jy += 33 * j_np + 4 * Math.floor(j_day_no / 1461);
        j_day_no %= 1461;
        if (j_day_no >= 366) {
            jy += Math.floor((j_day_no - 1) / 365);
            j_day_no = (j_day_no - 1) % 365;
        }
        const jm_list = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
        let jm, jd;
        for (jm = 0; jm < 12 && j_day_no >= jm_list[jm]; ++jm) {
            j_day_no -= jm_list[jm];
        }
        jd = j_day_no + 1;
        return { jy, jm: jm + 1, jd };
    }

    function toJalaliMonth(isoDate) {
        const [gy, gm] = isoDate.split('-').map(Number);
        const j = toJalali(gy, gm, 1);
        const jalaliMonths = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
        return `${jalaliMonths[j.jm - 1]} ${j.jy}`;
    }

    // نمودار درآمد ماهانه
    fetch('/charts/monthly-income')
        .then(res => res.json())
        .then(data => {
            new Chart(document.getElementById('incomeChart'), {
                type: 'bar',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: 'درآمد (تومان)',
                        data: Object.values(data),
                        backgroundColor: '#4CAF50'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { font: fontConfig } }
                    },
                    scales: {
                        x: { ticks: { font: fontConfig } },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: val => val.toLocaleString('fa-IR'),
                                font: fontConfig
                            }
                        }
                    }
                }
            });
        });

    // نمودار هزینه ماهانه
    fetch('/charts/monthly-expense')
        .then(res => res.json())
        .then(data => {
            new Chart(document.getElementById('expenseChart'), {
                type: 'bar',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: 'هزینه (تومان)',
                        data: Object.values(data),
                        backgroundColor: '#f44336'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { font: fontConfig } }
                    },
                    scales: {
                        x: { ticks: { font: fontConfig } },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: val => val.toLocaleString('fa-IR'),
                                font: fontConfig
                            }
                        }
                    }
                }
            });
        });

    // سود خالص ماهانه
    fetch('/charts/monthly-profit')
        .then(res => res.json())
        .then(data => {
            new Chart(document.getElementById('profitChart'), {
                type: 'bar',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: 'سود خالص (تومان)',
                        data: Object.values(data),
                        backgroundColor: '#2196F3'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { font: fontConfig } }
                    },
                    scales: {
                        x: { ticks: { font: fontConfig } },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: val => val.toLocaleString('fa-IR'),
                                font: fontConfig
                            }
                        }
                    }
                }
            });
        });

    // نمودار سفارش خدمات
    fetch('/chart/service-orders')
        .then(res => res.json())
        .then(rawData => {
            const months = [...new Set(rawData.map(item => item.month))];
            const jalaliLabels = months.map(toJalaliMonth);
            const services = [...new Set(rawData.map(item => item.service_name))];

            const datasets = services.map(service => {
                const data = months.map(month => {
                    const row = rawData.find(r => r.month === month && r.service_name === service);
                    return row ? parseInt(row.total_quantity) : 0;
                });

                return {
                    label: service,
                    data: data,
                    borderWidth: 1
                };
            });

            const ctx = document.getElementById('serviceOrdersChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: jalaliLabels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { font: fontConfig }
                        },
                        title: {
                            display: true,
                            text: 'تعداد سفارش خدمات',
                            font: {
                                size: 18,
                                family: 'Vazirmatn'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.parsed.y} سفارش`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            stacked: true,
                            title: {
                                display: true,
                                text: 'ماه',
                                font: fontConfig
                            },
                            ticks: { font: fontConfig }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'تعداد سفارش',
                                font: fontConfig
                            },
                            ticks: { font: fontConfig }
                        }
                    }
                }
            });
        });
</script>
@endsection
