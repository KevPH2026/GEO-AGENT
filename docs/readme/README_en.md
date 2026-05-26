# GEO AGENT

> Languages: [简体中文](../../README.md) | [English](README_en.md) | [日本語](README_ja.md) | [Español](README_es.md) | [Русский](README_ru.md) | [Português (BR)](README_pt_BR.md)

GEO AGENT is an AI-search content operations console. It connects source knowledge, editorial planning, model routing, review workflows, site distribution, and analytics so teams can turn trusted material into durable content assets for search engines, answer engines, and multiple owned sites.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](../../LICENSE)

---

## What It Does

GEO AGENT is built for teams that need more than a text generator. It helps decide what to produce, what evidence supports it, where it should be published, and how the next content cycle should improve.

| Capability | What it covers |
|------------|----------------|
| Knowledge hub | Knowledge bases, keywords, title libraries, image libraries, authors, and reusable prompts |
| Task orchestration | Model choice, output volume, cadence, review state, and channel scope |
| Model routing | OpenAI-compatible and Gemini providers, chat / embedding separation, retry and health visibility |
| Review and publishing | Drafts, approvals, local publishing, SEO fields, structured data, and recovery flows |
| Multi-site delivery | Target Agent packages and WordPress REST publishing for multiple content destinations |
| Feedback loop | Analytics for traffic, crawlers, task health, distribution state, and material coverage |

---

## Product Preview

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="../../docs/images/screenshots/analytics-en.png" alt="GEO AGENT analytics" /><br /><sub>Analytics</sub></td>
    <td width="33%" rowspan="2"><img src="../../docs/images/screenshots/site-settings-en.png" alt="GEO AGENT site control" /><br /><sub>Site Control</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/dashboard-en.png" alt="GEO AGENT command center" /><br /><sub>Command Center</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/tasks-en.png" alt="GEO AGENT task planner" /><br /><sub>Task Planner</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/ai-config-en.png" alt="GEO AGENT model routing" /><br /><sub>Model Routing</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/materials-en.png" alt="GEO AGENT material hub" /><br /><sub>Material Hub</sub></td>
  </tr>
</table>

---

## Marketing Visuals

<table>
  <tr>
    <td colspan="2"><img src="../../docs/images/marketing/geo-agent-hero.png" alt="GEO AGENT horizontal marketing banner" /><br /><sub>Launch Banner</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="../../docs/images/marketing/geo-agent-social-card.png" alt="GEO AGENT square marketing card" /><br /><sub>Social Card</sub></td>
    <td width="50%"><img src="../../docs/images/marketing/geo-agent-launch-poster.png" alt="GEO AGENT vertical launch poster" /><br /><sub>Launch Poster</sub></td>
  </tr>
</table>

---

## Operating Flow

1. Import validated source material.
2. Shape titles, keywords, prompts, and editorial angles.
3. Create a task with model, cadence, review policy, and distribution scope.
4. Review drafts before opening automated publishing.
5. Deliver content to Target Agent sites, WordPress, or multiple owned channels.
6. Use analytics and logs to decide what to produce next.

---

## Quick Start

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

Default URLs:

- Public site: `http://localhost:18080`
- Admin: `http://localhost:18080/geo_admin/login`

Production notes live in [Deployment](../deployment/DEPLOYMENT.md).

---

## Responsible Use

Use GEO AGENT for trustworthy content operations. Do not use it to fabricate facts, flood low-quality pages, or publish claims that cannot be checked.

---

## License

GEO AGENT is licensed under [Apache License 2.0](../../LICENSE). Keep the license text, NOTICE file, and required copyright notices when redistributing.
