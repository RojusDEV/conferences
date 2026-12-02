<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sage-50 text-gray-800">
    <nav class="bg-sage-400 text-sage-900">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <a href="{{ route('conferences.index') }}" class="text-lg font-semibold">{{ __('app.name') }}</a>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    <span class="text-sm">{{ auth()->user()->name }}</span>
                    <button type="submit" class="btn btn-secondary">{{ __('app.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">{{ __('app.login') }}</a>
            @endauth
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('status'))
            <div class="mb-4 rounded border border-sage-200 bg-sage-100 px-4 py-3 text-sage-800">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
