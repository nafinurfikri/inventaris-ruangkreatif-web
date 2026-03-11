<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Login - Inventory Management System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    @vite('resources/css/app.css')
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">
    <!-- Login Container -->
    <div class="w-full max-w-[420px] bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">

        <!-- Header / Logo Area -->
        <div class="pt-10 pb-6 px-8 flex flex-col items-center">
            <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary">
                <span class="material-symbols-outlined text-4xl">inventory_2</span>
            </div>
            <h1 class="text-2xl font-bold text-center text-slate-900 dark:text-white tracking-tight">Ruang Kreatif Inventaris</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-2 text-center">Masuk ke akun admin Anda untuk mengelola</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 px-8" :status="session('status')" />

        <!-- Form Area -->
        <form method="POST" action="{{ route('login') }}" class="px-8 pb-10 flex flex-col gap-5">
            @csrf

            <!-- Username Field -->
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300" for="username">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </span>
                    <input class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border {{ $errors->has('username') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-lg text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                           id="username" name="username" placeholder="Masukkan username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username"/>
                </div>
                <x-input-error :messages="$errors->get('username')" class="mt-1" />
            </div>

            <!-- Password Field -->
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between items-center">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300" for="password">Password</label>
                </div>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </span>
                    <input class="w-full pl-10 pr-10 py-3 bg-slate-50 dark:bg-slate-800 border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-200 dark:border-slate-700' }} rounded-lg text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                           id="password" name="password" placeholder="Enter your password" type="password" required autocomplete="current-password"/>

                    <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer" type="button" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
                <!-- error messages -->
                <x-input-error :messages="$errors->get('password')" class="mt-1" />

                @if (Route::has('password.request'))
                    <a class="text-xs text-primary font-medium hover:underline self-end mt-1" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="block mt-1">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 dark:border-slate-700 text-primary shadow-sm focus:ring-primary dark:focus:ring-primary/20 bg-slate-50 dark:bg-slate-800" name="remember">
                    <span class="ms-2 text-sm text-slate-600 dark:text-slate-400">Ingat saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button class="w-full bg-primary hover:bg-primary/90 text-white font-semibold py-3 rounded-lg transition-colors flex items-center justify-center gap-2 mt-2 shadow-sm shadow-primary/30" type="submit">
                <span>Masuk</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        <!-- Footer -->
        <div class="bg-slate-50 dark:bg-slate-800/50 py-4 px-8 border-t border-slate-100 dark:border-slate-800 text-center">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Protected by <a href="https://school.ruangkreatif.com/" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline cursor-pointer">PT. Techno Innovation Group</a> <br />
            </p>
        </div>
    </div>
</body>
</html>
