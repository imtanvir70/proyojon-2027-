<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'My Laravel App')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('backend/lib/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/lib/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/lib/dataTables.bootstrap5.min.css') }}">

    <link rel="stylesheet" href="{{ asset('backend/lib/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/lib/template.css') }}">
    <script src="{{ asset('backend/lib/themePicker.js') }}"></script>
    @yield('css')
</head>
<body>
<div class="app-shell" id="appShell">
    <div class="overlay" id="overlay"></div>

    @include('backend.inc.sidebar')
    @include('backend.inc.header')

    <main class="content">
        <div class="main">
            @yield('content')
        </div>
    </main>

    @include('backend.inc.theme')
    @include('backend.inc.userPanel')
</div>

<script src="{{ asset('backend/lib/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('backend/lib/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('backend/lib/select2.min.js') }}"></script>
<script src="{{ asset('backend/lib/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/lib/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('backend/lib/template.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const initTooltips = () => {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
        };
        initTooltips();
        document.addEventListener('ajaxComplete', initTooltips);
        $(document).on('draw.dt', initTooltips);
    });
</script>
@yield('js')
</body>
</html>
