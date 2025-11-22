<!DOCTYPE html>
<html lang="id" class="light scroll-smooth group" data-layout="vertical" data-sidebar="light" data-sidebar-size="lg" data-mode="light" data-topbar="light" data-skin="default" data-navbar="sticky" data-content="fluid" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Dapur Boski | Katering Praktis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta content="Sistem Manajemen Katering Dapur Boski" name="description">
    <meta content="Dapur Boski" name="author">
    
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    
    <script src="{{ asset('assets/js/layout.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/starcode2.css') }}">
    
    <style>
        /* Tambahan style agar font dan warna lebih konsisten */
        body {
            font-family: 'Public Sans', sans-serif;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen py-16 lg:py-10 bg-orange-50/50 dark:bg-zink-800 dark:text-zink-100 font-public">
    
    <div class="relative">
        <div class="absolute hidden opacity-50 ltr:-left-16 rtl:-right-16 -top-10 md:block">
            <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 125 316" width="125" height="316">
                <title>Dapur Boski Pattern</title>
                <g id="Group">
                    <path id="Path" class="fill-orange-100/50 dark:fill-orange-950/50" d="m23.4 221.8l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-100 dark:fill-orange-950" d="m31.2 229.6l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200/50 dark:fill-orange-900/50" d="m39 237.4l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200/75 dark:fill-orange-900/75" d="m46.8 245.2l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200 dark:fill-orange-900" d="m54.6 253.1l-1.3-3.1v-315.4l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-300/50 dark:fill-orange-800/50" d="m62.4 260.9l-1.2-3.1v-315.4l1.2 3.1z"></path>
                    <path id="Path" class="fill-orange-300/75 dark:fill-orange-800/75" d="m70.3 268.7l-1.3-3.1v-315.4l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-300 dark:fill-orange-800" d="m78.1 276.5l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400/50 dark:fill-orange-700/50" d="m85.9 284.3l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400/75 dark:fill-orange-700/75" d="m93.7 292.1l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400 dark:fill-orange-700" d="m101.5 299.9l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-500/50 dark:fill-orange-600/50" d="m109.3 307.8l-1.3-3.1v-315.4l1.3 3.1z"></path>
                </g>
            </svg>
        </div>
        
        <div class="absolute hidden -rotate-180 opacity-50 ltr:-right-16 rtl:-left-16 -bottom-10 md:block">
            <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 125 316" width="125" height="316">
                <title>Dapur Boski Pattern</title>
                <g id="Group">
                    <path id="Path" class="fill-orange-100/50 dark:fill-orange-950/50" d="m23.4 221.8l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-100 dark:fill-orange-950" d="m31.2 229.6l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200/50 dark:fill-orange-900/50" d="m39 237.4l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200/75 dark:fill-orange-900/75" d="m46.8 245.2l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-200 dark:fill-orange-900" d="m54.6 253.1l-1.3-3.1v-315.4l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-300/50 dark:fill-orange-800/50" d="m62.4 260.9l-1.2-3.1v-315.4l1.2 3.1z"></path>
                    <path id="Path" class="fill-orange-300/75 dark:fill-orange-800/75" d="m70.3 268.7l-1.3-3.1v-315.4l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-300 dark:fill-orange-800" d="m78.1 276.5l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400/50 dark:fill-orange-700/50" d="m85.9 284.3l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400/75 dark:fill-orange-700/75" d="m93.7 292.1l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-400 dark:fill-orange-700" d="m101.5 299.9l-1.3-3.1v-315.3l1.3 3.1z"></path>
                    <path id="Path" class="fill-orange-500/50 dark:fill-orange-600/50" d="m109.3 307.8l-1.3-3.1v-315.4l1.3 3.1z"></path>
                </g>
            </svg>
        </div>
        
        @yield('content')

    </div>

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/libs/%40popperjs/core/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets/libs/tippy.js/tippy-bundle.umd.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/lucide/umd/lucide.js') }}"></script>
    <script src="{{ asset('assets/js/starcode.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/pages/auth-login.init.js') }}"></script>
    @yield('script')
</body>
</html>