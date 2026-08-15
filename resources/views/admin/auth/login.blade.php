<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MS Associates | Admin login</title>
    <link rel="stylesheet" href="{{ asset('admin-assets/fontstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <img src="{{ asset('admin-assets/dist/img/logo-dark.png') }}" alt="MS Associates" width="56">
            <div class="h4 mt-2 mb-0"><strong>Admin Panel</strong></div>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in with your administrator account</p>
            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <div class="input-group mb-1">
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" autocomplete="username" required autofocus>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                </div>
                @error('email')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="input-group mb-1">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" autocomplete="current-password" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                </div>
                @error('password')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="row mt-3">
                    <div class="col-6">
                        <div class="icheck-primary"><input type="checkbox" id="remember" name="remember" value="1"><label for="remember">Remember me</label></div>
                    </div>
                    <div class="col-6"><button type="submit" class="btn btn-primary btn-block">Sign in</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
