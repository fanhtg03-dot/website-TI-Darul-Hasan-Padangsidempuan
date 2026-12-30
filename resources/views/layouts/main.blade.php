
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

    <title>@yield('title') | {{ $pengaturan->name ?? config('app.name') }}</title>

    {{-- Styling --}}
    @include('includes.style')
    @stack('style')

    {{-- CSS Sidebar --}}
    <style>
        .main-sidebar .sidebar-brand.school-sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            padding: 10px 12px;
            height: auto;
            min-height: 70px;
            white-space: normal;
            overflow: hidden;
        }

        .school-sidebar-logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .main-sidebar .sidebar-brand .school-sidebar-name {
            display: block;
            flex: 1;
            min-width: 0;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.4;
            text-align: left;
            white-space: normal;
            overflow-wrap: break-word;
        }
    </style>
</head>

<body>
    <div id="app">
        <div class="main-wrapper">
            <div class="navbar-bg"></div>

            {{-- Navbar --}}
            @include('partials.nav')

            {{-- Sidebar --}}
            @include('partials.sidebar')

            {{-- Main Content --}}
            <div class="main-content">
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('partials.footer')
        </div>
    </div>

    {{-- Scripts --}}
    @include('includes.script')
    @stack('script')
</body>
</html>
