<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('admin.login.title') }} — {{ $adminSiteName }}</title>
    <script src="{{ asset('js/tailwindcss.play-cdn.js') }}"></script>
    <script src="{{ asset('js/lucide.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/admin-agent.css') }}">
</head>
<body class="agent-login-page">
<div class="fixed right-4 top-4 z-50">
    <select onchange="window.location.href=this.value" class="rounded-xl border border-[#dbe8df] bg-white/90 px-3 py-2 text-xs font-semibold text-[#17211d] shadow-sm">
        @foreach (\App\Support\AdminWeb::supportedLocales() as $localeCode => $localeLabel)
            <option value="{{ route('admin.locale.switch', ['locale' => $localeCode]) }}" @selected(app()->getLocale() === $localeCode)>
                {{ $localeLabel }}
            </option>
        @endforeach
    </select>
</div>

<main class="agent-login-shell">
    <section class="agent-login-story">
        <a href="{{ url('/') }}" class="agent-login-brand">
            <span class="admin-shell-brand-mark"><i data-lucide="orbit" class="h-5 w-5"></i></span>
            <span>{{ $adminSiteName }}</span>
        </a>
        <div>
            <p class="agent-eyebrow">GEO AGENT</p>
            <h1 class="agent-login-headline">{{ __('admin.login.title') }}</h1>
            <p class="agent-login-copy">{{ __('admin.login.subtitle', ['site_name' => $adminSiteName]) }}</p>
        </div>
        <div class="agent-login-metrics" aria-hidden="true">
            <div>
                <span>01</span>
                <strong>Knowledge</strong>
            </div>
            <div>
                <span>02</span>
                <strong>Review</strong>
            </div>
            <div>
                <span>03</span>
                <strong>Distribute</strong>
            </div>
        </div>
    </section>

    <section class="agent-login-form">
        <div class="mb-8">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#dff7ea] text-[#16845f]">
                <i data-lucide="shield-check" class="h-6 w-6"></i>
            </div>
            <h2 class="text-2xl font-black text-[#17211d]">{{ __('admin.login.title') }}</h2>
            <p class="mt-2 text-sm leading-6 text-[#65736b]">{{ __('admin.login.subtitle', ['site_name' => $adminSiteName]) }}</p>
        </div>

        @if (session('message'))
            <div class="mb-6 rounded-2xl border border-[#bfe8cf] bg-[#eefbf3] p-4 text-sm text-[#11633f]">
                {{ session('message') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-[#ffd0c4] bg-[#fff2ee] p-4 text-sm text-[#a83c23]">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-6">
            @csrf
            <div>
                <label for="username" class="mb-2 block text-sm font-bold text-[#17211d]">{{ __('admin.login.username') }}</label>
                <input type="text" id="username" name="username" required value="{{ old('username') }}"
                       class="block w-full rounded-2xl border border-[#dbe8df] bg-white px-4 py-3 text-[#17211d] outline-none focus:border-[#16845f] focus:ring-4 focus:ring-[#dff7ea]"
                       placeholder="{{ __('admin.login.username_placeholder') }}" autocomplete="username">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-bold text-[#17211d]">{{ __('admin.login.password') }}</label>
                <input type="password" id="password" name="password" required
                       class="block w-full rounded-2xl border border-[#dbe8df] bg-white px-4 py-3 text-[#17211d] outline-none focus:border-[#16845f] focus:ring-4 focus:ring-[#dff7ea]"
                       placeholder="{{ __('admin.login.password_placeholder') }}" autocomplete="current-password">
            </div>
            <input type="hidden" name="remember" value="0">
            <label class="flex items-center justify-between rounded-2xl border border-[#dbe8df] bg-[#f9fcfa] px-4 py-3 text-sm text-[#65736b]">
                <span class="flex items-center gap-2">
                    <input type="checkbox" name="remember" value="1" checked class="h-4 w-4 rounded border-[#dbe8df] text-[#16845f] focus:ring-[#16845f]">
                    <span>{{ __('admin.login.remember_30_days') }}</span>
                </span>
                <span class="text-xs text-[#8a9890]">{{ __('admin.login.remember_30_days_hint') }}</span>
            </label>
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#13201b] px-4 py-3 font-bold text-white hover:bg-[#0b1410]">
                <i data-lucide="log-in" class="h-4 w-4"></i>
                {{ __('admin.login.submit') }}
            </button>
        </form>
        <a href="{{ url('/') }}" class="mt-6 inline-flex text-sm font-semibold text-[#16845f] hover:text-[#0f6b4e]">{{ __('admin.login.back_home') }}</a>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
</body>
</html>
