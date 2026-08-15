<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MS Associates Admin{{ isset($title) ? ' | '.$title : '' }}</title>
    <link rel="stylesheet" href="{{ asset('admin-assets/fontstyle.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/dist/css/adminlte.min.css') }}">
    <link rel="shortcut icon" href="{{ asset('admin-assets/dist/img/logo-dark.png') }}">
    <style>
        @font-face {
            font-display: auto;
            font-family: summernote;
            font-style: normal;
            font-weight: 400;
            src: url("/admin-assets/plugins/summernote/font/summernote.woff2") format("woff2"),
                 url("/admin-assets/plugins/summernote/font/summernote.woff") format("woff"),
                 url("/admin-assets/plugins/summernote/font/summernote.ttf") format("truetype");
        }

        [class^="note-icon"]:before,
        [class*=" note-icon"]:before {
            font-family: summernote !important;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <button class="nav-link btn btn-link" data-widget="pushmenu" type="button" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#" aria-label="Administrator menu">
                    <i class="far fa-user-circle"></i> {{ auth()->user()->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="{{ route('admin.password.edit') }}" class="dropdown-item">
                        <i class="fas fa-key mr-2"></i> Change password
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Sign out
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    @include('admin.partials.sidebar')

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1 class="m-0">{{ $title ?? 'Admin' }}</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            @if(($title ?? 'Dashboard') !== 'Dashboard')<li class="breadcrumb-item active">{{ $title }}</li>@endif
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content pb-4">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">Please correct the highlighted fields and try again.</div>
                @endif
                @yield('body')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>MS Associates Admin Panel</strong>
        <span class="float-right d-none d-sm-inline">Version 1.0</span>
    </footer>
</div>

<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('admin-assets/dist/js/adminlte.min.js') }}"></script>
<script>
    $(function () {
        if (window.bsCustomFileInput) bsCustomFileInput.init();
        $('[data-image-input]').on('change', function () {
            const file = this.files && this.files[0];
            const target = $(this).data('image-input');
            if (file && target) $(target).attr('src', URL.createObjectURL(file)).removeClass('d-none');
        });
    });
</script>
@stack('scripts')
</body>
</html>
