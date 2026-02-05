<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ? $title . ' | ' . config('app.name') : config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body x-data="{ page: 'comingSoon', 'loaded': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }">

    <!-- ===== Page Wrapper Start ===== -->
    <div class="relative p-6 bg-white z-1 sm:p-0">
        <div class="relative flex flex-col justify-center w-full h-screen sm:p-0 lg:flex-row">
            <div class="flex flex-col flex-1 w-full lg:w-1/2">
                {{ $slot }}
            </div>
            <div class="relative items-center hidden w-full h-full bg-brand-950 dark:bg-white/5 lg:grid lg:w-1/2">
                <div class="flex items-center justify-center z-1">
                    <!-- ===== Common Grid Shape Start ===== -->
                    <include src="./partials/common-grid-shape.html"></include>
                    <div class="flex flex-col items-center max-w-xs">
                        <a href="index.html" class="block mb-4">
                            <img src="./images/logo/auth-logo.svg" alt="Logo" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===== Page Wrapper End ===== -->
</body>


</html>
