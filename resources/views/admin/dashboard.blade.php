@extends('admin.layouts.app')

@section('content')
    @php
        $singleSiteCards = [
            [
                'title' => __('admin.dashboard.navigation.ai_config_title'),
                'desc' => __('admin.dashboard.navigation.ai_config_desc'),
                'href' => route('admin.ai-models.index'),
                'icon' => 'cpu',
                'tone' => 'agent-tone-cyan',
            ],
            [
                'title' => __('admin.dashboard.navigation.materials_title'),
                'desc' => __('admin.dashboard.navigation.materials_desc'),
                'href' => route('admin.materials.index'),
                'icon' => 'database',
                'tone' => 'agent-tone-green',
            ],
            [
                'title' => __('admin.dashboard.navigation.url_import_title'),
                'desc' => __('admin.dashboard.navigation.url_import_desc'),
                'href' => route('admin.url-import'),
                'icon' => 'link',
                'tone' => 'agent-tone-cyan',
            ],
            [
                'title' => __('admin.dashboard.navigation.create_task_title'),
                'desc' => __('admin.dashboard.navigation.create_task_desc'),
                'href' => route('admin.tasks.create'),
                'icon' => 'plus-circle',
                'tone' => 'agent-tone-green',
            ],
            [
                'title' => __('admin.dashboard.navigation.articles_title'),
                'desc' => __('admin.dashboard.navigation.articles_desc'),
                'href' => route('admin.articles.index'),
                'icon' => 'file-text',
                'tone' => 'agent-tone-graphite',
            ],
            [
                'title' => __('admin.dashboard.navigation.site_settings_title'),
                'desc' => __('admin.dashboard.navigation.site_settings_desc'),
                'href' => route('admin.site-settings.index'),
                'icon' => 'settings',
                'tone' => 'agent-tone-gold',
            ],
            [
                'title' => __('admin.dashboard.navigation.analytics_title'),
                'desc' => __('admin.dashboard.navigation.analytics_desc'),
                'href' => route('admin.analytics'),
                'icon' => 'bar-chart-3',
                'tone' => 'agent-tone-coral',
            ],
            [
                'title' => __('admin.dashboard.navigation.prompt_config_title'),
                'desc' => __('admin.dashboard.navigation.prompt_config_desc'),
                'href' => route('admin.ai-prompts'),
                'icon' => 'message-square-text',
                'tone' => 'agent-tone-coral',
                'links' => [
                    ['label' => __('admin.dashboard.navigation.body_prompt_label'), 'href' => route('admin.ai-prompts')],
                    ['label' => __('admin.dashboard.navigation.special_prompt_label'), 'href' => route('admin.ai-special-prompts')],
                ],
            ],
            [
                'title' => __('admin.dashboard.navigation.admin_users_title'),
                'desc' => __('admin.dashboard.navigation.admin_users_desc'),
                'href' => route('admin.admin-users.index'),
                'icon' => 'users',
                'tone' => 'agent-tone-graphite',
            ],
        ];

        $multiSiteCards = [
            [
                'title' => __('admin.dashboard.navigation.distribution_channels_title'),
                'desc' => __('admin.dashboard.navigation.distribution_channels_desc'),
                'href' => route('admin.distribution.index'),
                'icon' => 'radio-tower',
                'tone' => 'agent-tone-green',
            ],
            [
                'title' => __('admin.dashboard.navigation.create_channel_title'),
                'desc' => __('admin.dashboard.navigation.create_channel_desc'),
                'href' => route('admin.distribution.create'),
                'icon' => 'square-plus',
                'tone' => 'agent-tone-cyan',
            ],
            [
                'title' => __('admin.dashboard.navigation.distribution_jobs_title'),
                'desc' => __('admin.dashboard.navigation.distribution_jobs_desc'),
                'href' => route('admin.distribution.jobs'),
                'icon' => 'list-checks',
                'tone' => 'agent-tone-gold',
            ],
            [
                'title' => __('admin.dashboard.navigation.remote_content_title'),
                'desc' => __('admin.dashboard.navigation.remote_content_desc'),
                'href' => route('admin.distribution.jobs'),
                'icon' => 'file-pen-line',
                'tone' => 'agent-tone-coral',
            ],
            [
                'title' => __('admin.dashboard.navigation.create_task_title'),
                'desc' => __('admin.dashboard.navigation.create_task_desc'),
                'href' => route('admin.tasks.create'),
                'icon' => 'workflow',
                'tone' => 'agent-tone-graphite',
            ],
            [
                'title' => __('admin.dashboard.navigation.analytics_title'),
                'desc' => __('admin.dashboard.navigation.analytics_desc'),
                'href' => route('admin.analytics'),
                'icon' => 'chart-no-axes-combined',
                'tone' => 'agent-tone-coral',
            ],
        ];

        $skillResourceCards = [
            [
                'title' => __('admin.dashboard.skill_resources.template_title'),
                'desc' => __('admin.dashboard.skill_resources.template_desc'),
                'href' => 'https://github.com/KevPH2026/GEO-AGENT/tree/main/resources/views/theme',
                'icon' => 'layers-3',
                'tone' => 'agent-tone-green',
            ],
            [
                'title' => __('admin.dashboard.skill_resources.design_title'),
                'desc' => __('admin.dashboard.skill_resources.design_desc'),
                'href' => 'https://github.com/KevPH2026/GEO-AGENT/tree/main/docs',
                'icon' => 'palette',
                'tone' => 'agent-tone-coral',
            ],
            [
                'title' => __('admin.dashboard.skill_resources.cli_title'),
                'desc' => __('admin.dashboard.skill_resources.cli_desc'),
                'href' => 'https://github.com/KevPH2026/GEO-AGENT',
                'icon' => 'terminal',
                'tone' => 'agent-tone-graphite',
            ],
        ];
    @endphp

    <div class="admin-dashboard-page">
        <section class="agent-command-hero">
            <div class="agent-hero-panel">
                <p class="agent-eyebrow">GEO AGENT</p>
                <h1 class="agent-hero-title">{{ __('admin.dashboard.navigation.heading') }}</h1>
                <p class="agent-hero-copy">{{ __('admin.dashboard.navigation.subtitle') }}</p>
                <div class="agent-hero-actions">
                    <a href="{{ route('admin.tasks.create') }}" class="agent-primary-action">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        {{ __('admin.dashboard.quick_start.task_button') }}
                    </a>
                    <a href="{{ route('admin.analytics') }}" class="agent-secondary-action">
                        <i data-lucide="chart-no-axes-combined" class="h-4 w-4"></i>
                        {{ __('admin.dashboard.navigation.analytics_title') }}
                    </a>
                </div>
            </div>
            <aside class="agent-signal-panel">
                <div class="agent-signal-row">
                    <span class="agent-signal-label">{{ __('admin.dashboard.navigation.single_site_title') }}</span>
                    <span class="agent-signal-value">{{ count($singleSiteCards) }}</span>
                </div>
                <div class="agent-signal-row">
                    <span class="agent-signal-label">{{ __('admin.dashboard.navigation.multi_site_title') }}</span>
                    <span class="agent-signal-value">{{ count($multiSiteCards) }}</span>
                </div>
                <div class="agent-signal-row">
                    <span class="agent-signal-label">{{ __('admin.dashboard.skill_resources.title') }}</span>
                    <span class="agent-signal-value">{{ count($skillResourceCards) }}</span>
                </div>
            </aside>
        </section>

        <section class="agent-runway mb-8">
            <div class="agent-runway-header">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">{{ __('admin.dashboard.quick_start.eyebrow') }}</p>
                <h2 class="mt-2 text-xl font-semibold text-gray-900">{{ __('admin.dashboard.quick_start.title') }}</h2>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-gray-500">{{ __('admin.dashboard.quick_start.subtitle') }}</p>
            </div>

            <div class="agent-runway-grid">
                <div class="agent-runway-step">
                    <div class="flex items-start gap-4">
                        <div class="agent-step-number">1</div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">{{ __('admin.dashboard.quick_start.api_title') }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">{{ __('admin.dashboard.quick_start.api_desc') }}</p>
                            <a href="{{ route('admin.ai-models.index') }}" class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                <i data-lucide="plug-zap" class="mr-1.5 h-4 w-4"></i>
                                {{ __('admin.dashboard.quick_start.api_button') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="agent-runway-step">
                    <div class="flex items-start gap-4">
                        <div class="agent-step-number">2</div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('admin.dashboard.quick_start.material_title') }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">{{ __('admin.dashboard.quick_start.material_desc') }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('admin.knowledge-bases.index') }}" class="inline-flex items-center rounded-full border border-orange-100 bg-orange-50 px-3 py-1.5 text-xs font-medium text-orange-700 hover:bg-orange-100">
                                    {{ __('admin.dashboard.quick_start.knowledge') }}
                                </a>
                                <a href="{{ route('admin.title-libraries.index') }}" class="inline-flex items-center rounded-full border border-green-100 bg-green-50 px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-100">
                                    {{ __('admin.dashboard.quick_start.titles') }}
                                </a>
                                <a href="{{ route('admin.keyword-libraries.index') }}" class="inline-flex items-center rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100">
                                    {{ __('admin.dashboard.quick_start.keywords') }}
                                </a>
                                <a href="{{ route('admin.image-libraries.index') }}" class="inline-flex items-center rounded-full border border-purple-100 bg-purple-50 px-3 py-1.5 text-xs font-medium text-purple-700 hover:bg-purple-100">
                                    {{ __('admin.dashboard.quick_start.images') }}
                                </a>
                                <a href="{{ route('admin.authors.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                    {{ __('admin.dashboard.quick_start.authors') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="agent-runway-step">
                    <div class="flex items-start gap-4">
                        <div class="agent-step-number">3</div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">{{ __('admin.dashboard.quick_start.task_title') }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">{{ __('admin.dashboard.quick_start.task_desc') }}</p>
                            <a href="{{ route('admin.tasks.create') }}" class="mt-4 inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <i data-lucide="plus" class="mr-1.5 h-4 w-4"></i>
                                {{ __('admin.dashboard.quick_start.task_button') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-8">
            <div class="mb-5">
                <h2 class="text-xl font-semibold text-gray-900">{{ __('admin.dashboard.navigation.single_site_title') }}</h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('admin.dashboard.navigation.single_site_desc') }}</p>
            </div>
            <div class="agent-card-grid">
                @foreach ($singleSiteCards as $card)
                    <div class="agent-link-card">
                        <a href="{{ $card['href'] }}" class="block">
                            <div class="flex items-start gap-4">
                                <div class="agent-card-icon shrink-0 {{ $card['tone'] }}">
                                    <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base font-semibold text-gray-900">{{ $card['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-gray-500">{{ $card['desc'] }}</p>
                                </div>
                            </div>
                        </a>

                        @if (! empty($card['links']))
                            <div class="mt-4 flex flex-wrap gap-2 pl-14">
                                @foreach ($card['links'] as $link)
                                    <a href="{{ $link['href'] }}" class="rounded-full border border-gray-200 px-3 py-1 text-xs font-medium text-gray-600 hover:border-[#bfe8cf] hover:bg-[#eefbf3] hover:text-[#16845f]">
                                        {{ $link['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-8">
            <div class="mb-5">
                <h2 class="text-xl font-semibold text-gray-900">{{ __('admin.dashboard.navigation.multi_site_title') }}</h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('admin.dashboard.navigation.multi_site_desc') }}</p>
            </div>
            <div class="agent-card-grid">
                @foreach ($multiSiteCards as $card)
                    <a href="{{ $card['href'] }}" class="agent-link-card">
                        <div class="flex items-start gap-4">
                            <div class="agent-card-icon shrink-0 {{ $card['tone'] }}">
                                <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-base font-semibold text-gray-900">{{ $card['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-gray-500">{{ $card['desc'] }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section>
            <div class="mb-5">
                <h2 class="text-xl font-semibold text-gray-900">{{ __('admin.dashboard.skill_resources.title') }}</h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('admin.dashboard.skill_resources.desc') }}</p>
            </div>
            <div class="agent-card-grid">
                @foreach ($skillResourceCards as $card)
                    <a href="{{ $card['href'] }}" target="_blank" rel="noopener noreferrer" class="agent-link-card">
                        <div class="flex items-start gap-4">
                            <div class="agent-card-icon shrink-0 {{ $card['tone'] }}">
                                <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-base font-semibold text-gray-900">{{ $card['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-gray-500">{{ $card['desc'] }}</p>
                                <span class="mt-4 inline-flex items-center text-sm font-medium text-blue-600">
                                    {{ __('admin.dashboard.skill_resources.open') }}
                                    <i data-lucide="external-link" class="ml-1.5 h-4 w-4"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
