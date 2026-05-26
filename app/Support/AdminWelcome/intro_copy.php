<?php

declare(strict_types=1);

return [
    'zh-CN' => [
        'meta' => [
            'badge' => '启动校准',
            'switch_label' => 'English',
            'close' => '关闭',
            'links_label' => '需要更多细节时，可以查看项目仓库和更新日志。',
            'author_link' => '维护者主页',
            'github_link' => '项目 GitHub',
            'changelog_link' => '更新日志',
        ],
        'letter' => [
            'title' => 'GEO AGENT 启动校准清单',
            'subtitle' => '先把知识、模型、审核、分发和数据回流校准好，再开始规模化生产。',
            'blocks' => [
                ['type' => 'paragraph', 'content' => 'GEO AGENT 的价值不在于更快生成更多页面，而在于让每一批内容都有资料依据、审核标准、发布去向和复盘信号。'],
                ['type' => 'heading', 'content' => '先确认基础设施'],
                ['type' => 'list', 'items' => ['修改默认管理员密码', '确认站点域名、后台路径、语言和时区', '检查 PostgreSQL、Redis、队列、调度器和 storage 权限', '配置至少一个 chat 模型；需要 RAG 时再配置 embedding 模型']],
                ['type' => 'heading', 'content' => '第一轮内容不要贪多'],
                ['type' => 'list', 'items' => ['先导入真实资料和关键词', '创建 1 到 3 篇草稿任务', '检查标题、正文、图片、SEO、Schema 和引用边界', '确认质量后再开启自动发布与多站点分发']],
                ['type' => 'heading', 'content' => '运营时看三类信号'],
                ['type' => 'list', 'items' => ['素材是否覆盖核心问题', '任务是否稳定完成并通过审核', '分发站点和 AI crawler 是否产生可复盘数据']],
            ],
        ],
    ],
    'en' => [
        'meta' => [
            'badge' => 'Launch Check',
            'switch_label' => '中文',
            'close' => 'Close',
            'links_label' => 'Use these links for repository details and release notes.',
            'author_link' => 'Maintainer Profile',
            'github_link' => 'Project GitHub',
            'changelog_link' => 'Changelog',
        ],
        'letter' => [
            'title' => 'GEO AGENT Launch Checklist',
            'subtitle' => 'Calibrate knowledge, models, review, distribution, and feedback loops before scaling content output.',
            'blocks' => [
                ['type' => 'paragraph', 'content' => 'GEO AGENT is not about producing more pages faster. It is about making every content batch traceable, reviewable, distributable, and measurable.'],
                ['type' => 'heading', 'content' => 'Verify the foundation'],
                ['type' => 'list', 'items' => ['Change the default admin password', 'Confirm domain, admin path, language, and timezone', 'Check PostgreSQL, Redis, queue workers, scheduler, and storage permissions', 'Configure at least one chat model; add embeddings when RAG is needed']],
                ['type' => 'heading', 'content' => 'Keep the first run small'],
                ['type' => 'list', 'items' => ['Import real source material and keywords', 'Create one to three draft articles', 'Review title, body, images, SEO, Schema, and evidence boundaries', 'Enable automated publishing and multi-site delivery only after quality checks']],
                ['type' => 'heading', 'content' => 'Watch three signals'],
                ['type' => 'list', 'items' => ['Material coverage for core questions', 'Task stability and review pass rate', 'Distribution and AI crawler data that can inform the next cycle']],
            ],
        ],
    ],
];
