<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Inventario Tienda'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { max-width: 1100px; margin: 24px auto; padding: 0 16px; font-family: system-ui, sans-serif; }
        .nav { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; padding: 10px 14px; background: #f3f4f6; border-radius: 8px; margin-bottom: 16px; }
        .nav .brand { font-weight: 700; }
        .nav .spacer { flex: 1; }
        .nav form { display: inline; }
        .flash { background: #e6ffed; padding: 10px; border-radius: 8px; margin: 10px 0; }
        .danger { background: #ffecec; padding: 10px; border-radius: 8px; margin: 10px 0; }
        .field { margin: 14px 0; }
        .field label { display: block; font-weight: 600; margin-bottom: 4px; }
        .field input, .field select, .field textarea, .search-form input, .search-form select { border: 1px solid #9ca3af; border-radius: 4px; padding: 7px; }
        .field textarea { width: 100%; max-width: 480px; }
        .field .error { color: #b91c1c; font-size: 0.9rem; margin-top: 4px; }
        .field .hint { color: #6b7280; font-size: 0.85rem; }
        button, .button { display: inline-block; padding: 7px 12px; border: 1px solid #777; border-radius: 4px; cursor: pointer; background: #fff; text-decoration: none; color: inherit; }
        .toolbar, .search-form { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .toolbar { justify-content: space-between; margin: 16px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .actions form { display: inline; margin-left: 8px; }
        .actions a { margin-right: 8px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 0.85rem; background: #e5e7eb; }
        .badge.low { background: #fee2e2; color: #991b1b; font-weight: 600; }
        .badge.in { background: #dcfce7; color: #166534; }
        .badge.out { background: #ffedd5; color: #9a3412; }
        .pagination { margin-top: 18px; }
        .pagination svg { width: 18px; height: 18px; }
    </style>
</head>
<body class="font-sans antialiased">
    @include('layouts.navigation')

    @if (session('ok'))
        <div class="flash" role="status">{{ session('ok') }}</div>
    @endif

    @if (session('error'))
        <div class="danger" role="alert">{{ session('error') }}</div>
    @endif

    @isset($header)
        <header class="mb-4">{{ $header }}</header>
    @endisset

    <main>
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>
</body>
</html>
