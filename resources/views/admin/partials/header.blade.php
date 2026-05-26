@php
    $currentAdmin = auth('admin')->user();
    $adminBrandName = $adminBrandName ?? \App\Support\AdminWeb::siteName();
    $isSuperAdmin = $currentAdmin && method_exists($currentAdmin, 'isSuperAdmin') && $currentAdmin->isSuperAdmin();
    $adminRoleLabel = $isSuperAdmin ? __('admin.header.super_admin') : __('admin.header.admin');
    $updateNotification = is_array($adminUpdateNotificationPayload ?? null) ? $adminUpdateNotificationPayload : [];
    $updateState = is_array($updateNotification['state'] ?? null) ? $updateNotification['state'] : [];
    $updateLinks = is_array($updateNotification['links'] ?? null) ? $updateNotification['links'] : [];
    $hasVersionUpdate = !empty($updateState['is_update_available']);
    $localeForChangelog = app()->getLocale() === 'en' ? 'en' : 'zh-CN';
    $updatePayload = is_array($updateState['payload'] ?? null) ? $updateState['payload'] : [];
    $updateSummary = (string) ($localeForChangelog === 'en'
        ? ($updatePayload['summary_en'] ?? '')
        : ($updatePayload['summary_zh'] ?? ''));
    $changelogLinks = is_array($updateLinks['changelog'] ?? null) ? $updateLinks['changelog'] : [];
    $notificationChangelogUrl = (string) ($changelogLinks[$localeForChangelog] ?? $changelogLinks['zh-CN'] ?? 'https://github.com/KevPH2026/GEO-AGENT/blob/main/docs/CHANGELOG.md');
    $notificationGithubUrl = (string) ($updateLinks['github'] ?? 'https://github.com/KevPH2026/GEO-AGENT');
    $notificationStatus = (string) ($updateState['status'] ?? 'disabled');
    $menu = [
        'dashboard' => ['route' => 'admin.dashboard', 'name' => __('admin.nav.dashboard'), 'icon' => 'layout-dashboard'],
        'analytics' => ['route' => 'admin.analytics', 'name' => __('admin.nav.analytics'), 'icon' => 'chart-no-axes-combined'],
        'tasks' => ['route' => 'admin.tasks.index', 'name' => __('admin.nav.tasks'), 'icon' => 'workflow'],
        'distribution' => ['route' => 'admin.distribution.index', 'name' => __('admin.nav.distribution'), 'icon' => 'radio-tower'],
        'articles' => ['route' => 'admin.articles.index', 'name' => __('admin.nav.articles'), 'icon' => 'file-check-2'],
        'materials' => ['route' => 'admin.materials.index', 'name' => __('admin.nav.materials'), 'icon' => 'database-zap'],
        'ai_config' => ['route' => 'admin.ai.configurator', 'name' => __('admin.nav.ai_config'), 'icon' => 'bot'],
        'site_settings' => ['route' => 'admin.site-settings.index', 'name' => __('admin.nav.site_settings'), 'icon' => 'sliders-horizontal'],
    ];
    if ($isSuperAdmin) {
        $menu['admin_users'] = ['route' => 'admin.admin-users.index', 'name' => __('admin.nav.admin_users'), 'icon' => 'shield-user'];
    }
    $subMap = [
        'admin.analytics' => 'analytics',
        'admin.tasks.create' => 'tasks',
        'admin.tasks.edit' => 'tasks',
        'admin.distribution.index' => 'distribution',
        'admin.distribution.create' => 'distribution',
        'admin.distribution.store' => 'distribution',
        'admin.distribution.edit' => 'distribution',
        'admin.distribution.update' => 'distribution',
        'admin.distribution.show' => 'distribution',
        'admin.distribution.jobs' => 'distribution',
        'admin.distribution.retry' => 'distribution',
        'admin.distribution.health' => 'distribution',
        'admin.distribution.pause' => 'distribution',
        'admin.distribution.activate' => 'distribution',
        'admin.distribution.rotate-secret' => 'distribution',
        'admin.articles.create' => 'articles',
        'admin.articles.edit' => 'articles',
        'admin.categories.index' => 'materials',
        'admin.categories.create' => 'materials',
        'admin.categories.edit' => 'materials',
        'admin.authors.index' => 'materials',
        'admin.authors.create' => 'materials',
        'admin.authors.edit' => 'materials',
        'admin.authors.detail' => 'materials',
        'admin.keyword-libraries.index' => 'materials',
        'admin.keyword-libraries.create' => 'materials',
        'admin.keyword-libraries.edit' => 'materials',
        'admin.keyword-libraries.detail' => 'materials',
        'admin.keyword-libraries.detail.update' => 'materials',
        'admin.keyword-libraries.keywords.store' => 'materials',
        'admin.keyword-libraries.keywords.delete' => 'materials',
        'admin.keyword-libraries.import' => 'materials',
        'admin.title-libraries.index' => 'materials',
        'admin.title-libraries.create' => 'materials',
        'admin.title-libraries.edit' => 'materials',
        'admin.title-libraries.detail' => 'materials',
        'admin.title-libraries.titles.store' => 'materials',
        'admin.title-libraries.titles.delete' => 'materials',
        'admin.title-libraries.import' => 'materials',
        'admin.title-libraries.ai-generate' => 'materials',
        'admin.title-libraries.ai-generate.submit' => 'materials',
        'admin.image-libraries.index' => 'materials',
        'admin.image-libraries.create' => 'materials',
        'admin.image-libraries.edit' => 'materials',
        'admin.image-libraries.detail' => 'materials',
        'admin.image-libraries.images.upload' => 'materials',
        'admin.image-libraries.images.delete' => 'materials',
        'admin.image-libraries.detail.update' => 'materials',
        'admin.knowledge-bases.index' => 'materials',
        'admin.knowledge-bases.create' => 'materials',
        'admin.knowledge-bases.edit' => 'materials',
        'admin.knowledge-bases.detail' => 'materials',
        'admin.knowledge-bases.upload' => 'materials',
        'admin.knowledge-bases.detail.update' => 'materials',
        'admin.url-import' => 'materials',
        'admin.ai-models.index' => 'ai_config',
        'admin.ai-prompts' => 'ai_config',
        'admin.site-settings.sensitive-words' => 'site_settings',
        'admin.site-settings.sensitive-words.store' => 'site_settings',
        'admin.site-settings.sensitive-words.delete' => 'site_settings',
        'admin.security-settings.index' => 'site_settings',
        'admin.security-settings.words.store' => 'site_settings',
        'admin.security-settings.words.delete' => 'site_settings',
        'admin.api-tokens.index' => 'admin_users',
        'admin.api-tokens.store' => 'admin_users',
        'admin.api-tokens.revoke' => 'admin_users',
        'admin.admin-activity-logs' => 'admin_users',
    ];
    $routeName = request()->route()?->getName();
    $resolvedActive = $activeMenu;
    if ($resolvedActive === '' && $routeName && isset($subMap[$routeName])) {
        $resolvedActive = $subMap[$routeName];
    }
    $resolvedActiveName = (string) ($menu[$resolvedActive]['name'] ?? __('admin.nav.dashboard'));
    $displayTitle = trim((string) ($pageTitle ?? '')) !== '' ? (string) $pageTitle : $resolvedActiveName;
@endphp

<aside class="admin-shell-sidebar" aria-label="{{ __('admin.nav.system_settings') }}">
    <a href="{{ route('admin.dashboard') }}" class="admin-shell-brand">
        <span class="admin-shell-brand-mark"><i data-lucide="orbit" class="h-5 w-5"></i></span>
        <span>
            <span class="admin-shell-brand-name">{{ $adminBrandName }}</span>
            <span class="admin-shell-brand-subtitle">Content command</span>
        </span>
    </a>

    <nav class="admin-shell-nav" aria-label="Admin navigation">
        <div class="admin-shell-nav-label">Operate</div>
        @foreach ($menu as $key => $item)
            <a href="{{ route($item['route']) }}" class="admin-shell-nav-link {{ $resolvedActive === $key ? 'is-active' : '' }}">
                <i data-lucide="{{ $item['icon'] }}"></i>
                <span>{{ $item['name'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="admin-shell-footer">
        <div class="admin-shell-status">
            <div class="admin-shell-status-label">Release</div>
            <div class="admin-shell-status-value">GEO AGENT {{ (string) config('geoflow.app_version', '2.1.0') }}</div>
        </div>
    </div>
</aside>

<header class="admin-topbar">
    <div class="admin-topbar-inner">
        <div class="flex min-w-0 items-center gap-3">
            <button onclick="toggleMobileMenu()" class="admin-mobile-toggle" type="button" aria-label="{{ __('admin.nav.dashboard') }}">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div class="min-w-0">
                <div class="admin-topbar-title truncate">{{ $displayTitle }}</div>
                <div class="admin-topbar-meta truncate">{{ $resolvedActiveName }} · {{ $adminRoleLabel }}</div>
            </div>
        </div>

        <div class="admin-topbar-actions">
            <div class="relative">
                <button onclick="toggleAdminNotifications()" class="admin-action-button relative" type="button" aria-label="{{ __('admin.header.notifications.label') }}" title="{{ __('admin.header.notifications.label') }}">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    @if($hasVersionUpdate)
                        <span data-update-indicator class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-[#ff6b4a] ring-2 ring-white"></span>
                    @endif
                </button>

                <div id="admin-notification-menu" class="admin-dropdown hidden absolute right-0 mt-3 w-80 overflow-hidden z-50">
                    <div class="border-b border-gray-100 px-4 py-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-sm font-semibold text-gray-900">{{ __('admin.header.notifications.title') }}</div>
                            @if($hasVersionUpdate)
                                <span class="inline-flex items-center rounded-full bg-[#fff0eb] px-2 py-0.5 text-xs font-medium text-[#d44b2f]">{{ __('admin.header.notifications.badge_new') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="px-4 py-4">
                        @if($hasVersionUpdate)
                            <div class="text-sm font-semibold text-gray-900">
                                {{ __('admin.header.notifications.update_available', ['version' => (string) ($updateState['latest_version'] ?? '')]) }}
                            </div>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ __('admin.header.notifications.update_desc') }}</p>
                            @if($updateSummary !== '')
                                <p class="mt-2 text-sm leading-6 text-gray-600">{{ $updateSummary }}</p>
                            @endif
                        @elseif($notificationStatus === 'current')
                            <div class="text-sm font-semibold text-gray-900">{{ __('admin.header.notifications.up_to_date') }}</div>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ __('admin.header.notifications.no_update_desc') }}</p>
                        @elseif($notificationStatus === 'disabled')
                            <div class="text-sm font-semibold text-gray-900">{{ __('admin.header.notifications.disabled') }}</div>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ __('admin.header.notifications.disabled_desc') }}</p>
                        @else
                            <div class="text-sm font-semibold text-gray-900">{{ __('admin.header.notifications.unavailable') }}</div>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ __('admin.header.notifications.unavailable_desc') }}</p>
                        @endif

                        <div class="mt-4 space-y-1 rounded-xl bg-[#f4faf6] px-3 py-3 text-xs text-gray-500">
                            <div>{{ __('admin.header.notifications.current_version', ['version' => (string) ($updateState['current_version'] ?? config('geoflow.app_version', '2.1.0'))]) }}</div>
                            @if(!empty($updateState['latest_version']))
                                <div>{{ __('admin.header.notifications.latest_version', ['version' => (string) $updateState['latest_version']]) }}</div>
                            @endif
                            <div>{{ __('admin.header.notifications.daily_check') }}</div>
                            @if(!empty($updateState['checked_at']))
                                <div>{{ __('admin.header.notifications.checked_at', ['time' => (string) $updateState['checked_at']]) }}</div>
                            @endif
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ $notificationChangelogUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-lg bg-[#16845f] px-3 py-2 text-xs font-medium text-white hover:bg-[#0f6b4e]">
                                {{ __('admin.header.notifications.view_changelog') }}
                            </a>
                            <a href="{{ $notificationGithubUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                {{ __('admin.header.notifications.open_github') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-locale-shell">
                <i data-lucide="languages" class="h-4 w-4 text-[#16845f]"></i>
                <select
                    class="admin-locale-select appearance-none bg-transparent pr-5 text-sm font-medium outline-none cursor-pointer"
                    aria-label="{{ __('admin.header.language') }}"
                    onchange="if (this.value) window.location.href = this.value"
                >
                    @foreach (\App\Support\AdminWeb::supportedLocales() as $localeCode => $localeLabel)
                        <option value="{{ route('admin.locale.switch', ['locale' => $localeCode]) }}" @selected(app()->getLocale() === $localeCode)>
                            {{ $localeLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="relative">
                <button onclick="toggleUserMenu()" class="admin-user-button" type="button">
                    <span class="admin-user-avatar"><i data-lucide="user" class="h-4 w-4"></i></span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-gray-500"></i>
                </button>

                <div id="user-menu" class="admin-dropdown hidden absolute right-0 mt-2 w-56 py-1 z-50">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <div class="text-sm text-gray-700">{{ __('admin.header.welcome', ['name' => $currentAdmin->username ?? '']) }}</div>
                        <div class="text-xs text-gray-400">{{ $adminRoleLabel }}</div>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#f4faf6]">
                        <i data-lucide="home" class="w-4 h-4 inline mr-2"></i>
                        {{ __('admin.nav.back_home') }}
                    </a>
                    <a href="{{ route('admin.site-settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#f4faf6]">
                        <i data-lucide="settings" class="w-4 h-4 inline mr-2"></i>
                        {{ __('admin.nav.system_settings') }}
                    </a>
                    @if ($isSuperAdmin)
                        <a href="{{ route('admin.admin-users.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#f4faf6]">
                            <i data-lucide="users" class="w-4 h-4 inline mr-2"></i>
                            {{ __('admin.nav.admin_management') }}
                        </a>
                        <a href="{{ route('admin.admin-activity-logs') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#f4faf6]">
                            <i data-lucide="clipboard-list" class="w-4 h-4 inline mr-2"></i>
                            {{ __('admin.nav.activity_logs') }}
                        </a>
                        <a href="{{ route('admin.api-tokens.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#f4faf6]">
                            <i data-lucide="key-round" class="w-4 h-4 inline mr-2"></i>
                            {{ __('admin.nav.api_tokens') }}
                        </a>
                    @endif
                    <div class="border-t border-gray-100"></div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-[#d44b2f] hover:bg-[#fff0eb]">
                            <i data-lucide="log-out" class="w-4 h-4 inline mr-2"></i>
                            {{ __('admin.button.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="admin-mobile-menu hidden">
        <nav class="grid gap-1" aria-label="Mobile admin navigation">
            @foreach ($menu as $key => $item)
                <a href="{{ route($item['route']) }}" class="admin-mobile-link {{ $resolvedActive === $key ? 'is-active' : '' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4"></i>
                    <span>{{ $item['name'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</header>

<script>
    function toggleUserMenu() {
        const menu = document.getElementById('user-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    function toggleAdminNotifications() {
        const menu = document.getElementById('admin-notification-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    document.addEventListener('click', function (event) {
        const userMenu = document.getElementById('user-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const notificationMenu = document.getElementById('admin-notification-menu');
        if (userMenu && !event.target.closest('[onclick="toggleUserMenu()"]') && !userMenu.contains(event.target)) {
            userMenu.classList.add('hidden');
        }
        if (notificationMenu && !event.target.closest('[onclick="toggleAdminNotifications()"]') && !notificationMenu.contains(event.target)) {
            notificationMenu.classList.add('hidden');
        }
        if (mobileMenu && !event.target.closest('[onclick="toggleMobileMenu()"]') && !mobileMenu.contains(event.target)) {
            mobileMenu.classList.add('hidden');
        }
    });
</script>
