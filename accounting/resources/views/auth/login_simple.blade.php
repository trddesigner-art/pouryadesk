<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="card shadow-sm" style="max-width:420px;width:100%">
        <div class="card-body p-4">
            <h5 class="mb-3 text-center">ورود به پنل</h5>

            @if (session('login_error'))
                <div class="alert alert-danger">{{ session('login_error') }}</div>
            @endif

            <form method="POST" action="{{ route('hc.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">نام کاربری یا ایمیل</label>
                    <input
                        type="text"   {{-- حتماً text باشد تا «@» اجباری نشود --}}
                        name="username"
                        class="form-control"
                        value="{{ old('username') }}"
                        placeholder="مثلاً: admin یا admin@hc.com"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">رمز عبور</label>
                    <input type="password" name="password" class="form-control" placeholder="مثلاً: 1234" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">ورود</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
