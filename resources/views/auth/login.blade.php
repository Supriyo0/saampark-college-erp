@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div class="max-w-md mx-auto mt-6 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-white/40 p-6 md:p-8">
    <div class="mb-6 flex items-center gap-3">
        <img src="{{ asset('images/logo.png') }}" alt="Saampark College Logo" class="h-12 w-12 rounded-full border border-slate-200 object-contain p-0.5 flex-shrink-0">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Sign in to Saampark College ERP</h2>
            <p class="text-xs text-slate-500 mt-1">Authentication is required to access the College Management System.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@saamparkcollege.edu.in" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="password" class="block text-xs font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                Keep me signed in
            </label>
        </div>
        <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white py-2.5 text-sm font-semibold hover:bg-indigo-700">Sign In</button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3 text-center">One-Click Demo Access</div>
        <div class="grid grid-cols-2 gap-2.5 text-xs">
            @foreach ([
                ['role' => 'super_admin', 'label' => 'Super Admin', 'sub' => 'Full ERP Access', 'cls' => 'bg-slate-900 hover:bg-slate-800 text-white'],
                ['role' => 'faculty', 'label' => 'Faculty', 'sub' => 'Faculty Portal', 'cls' => 'bg-indigo-600 hover:bg-indigo-700 text-white'],
                ['role' => 'student', 'label' => 'Student', 'sub' => 'Student Portal', 'cls' => 'bg-emerald-600 hover:bg-emerald-700 text-white'],
                ['role' => 'parent', 'label' => 'Parent', 'sub' => 'Parent Portal', 'cls' => 'bg-amber-500 hover:bg-amber-600 text-slate-950'],
                ['role' => 'accountant', 'label' => 'Accountant', 'sub' => 'Fees & Payroll', 'cls' => 'bg-cyan-600 hover:bg-cyan-700 text-white'],
                ['role' => 'librarian', 'label' => 'Librarian', 'sub' => 'Library Suite', 'cls' => 'bg-violet-600 hover:bg-violet-700 text-white'],
            ] as $btn)
                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $btn['role'] }}">
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left transition {{ $btn['cls'] }}">
                        <div class="font-semibold">{{ $btn['label'] }}</div>
                        <div class="text-[10px] opacity-85">{{ $btn['sub'] }}</div>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
