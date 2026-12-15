<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Saampark College ERP') — Saampark College Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
@php($isLoginPage = request()->routeIs('login', 'home'))
<body class="{{ $isLoginPage ? 'text-slate-800 antialiased min-h-screen flex flex-col bg-cover bg-center bg-fixed' : 'bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col' }}" @if($isLoginPage) style="background-image: linear-gradient(rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0.72)), url('{{ asset('images/login-bg.jpg') }}');" @endif>
<header class="bg-slate-900/95 backdrop-blur-sm text-white px-4 sm:px-6 py-3 sm:py-4 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-base sm:text-xl font-bold tracking-tight">
        <img src="{{ asset('images/logo.png') }}" alt="Saampark College Logo" class="h-8 w-8 sm:h-9 sm:w-9 rounded-full bg-white object-contain p-0.5 flex-shrink-0">
        <span>Saampark <span class="text-amber-400">College</span> <span class="text-xs sm:text-sm font-semibold text-indigo-400">ERP</span> <span class="hidden sm:inline text-xs font-normal text-slate-400 ml-2">Saampark College Group</span></span>
    </a>
    <nav class="flex items-center gap-3 text-xs sm:text-sm">
        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-md bg-indigo-600 hover:bg-indigo-500 font-medium">ERP Login</a>
    </nav>
</header>

<main class="flex-1 container mx-auto px-4 py-5 sm:py-8">
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="{{ $isLoginPage ? 'bg-slate-950/85 border-t border-slate-800 px-4 py-4 text-center text-xs text-slate-300 backdrop-blur-sm' : 'bg-white border-t border-slate-200 px-4 py-4 text-center text-xs text-slate-500' }}">
    &copy; {{ date('Y') }} <span class="font-semibold {{ $isLoginPage ? 'text-white' : 'text-slate-700' }}">Saampark Technology &amp; Research Private Limited</span> &bull; Saampark College ERP (NEP 2020 &amp; NAAC Ready)
</footer>
</body>
</html>

