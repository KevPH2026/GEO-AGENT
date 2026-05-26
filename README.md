# GEO AGENT

> Languages: [简体中文](README.md) | [English](docs/readme/README_en.md) | [日本語](docs/readme/README_ja.md) | [Español](docs/readme/README_es.md) | [Русский](docs/readme/README_ru.md) | [Português (BR)](docs/readme/README_pt_BR.md)

GEO AGENT 是一个面向 AI 搜索时代的内容运营中枢。它把可信资料、标题策略、模型配置、审核发布、站点分发和数据回流放进同一个工作台，帮助团队把知识变成可被搜索引擎、问答引擎和多个站点持续引用的内容资产。

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](LICENSE)
[![GitHub stars](https://img.shields.io/github/stars/KevPH2026/GEO-AGENT?style=social)](https://github.com/KevPH2026/GEO-AGENT/stargazers)
[![GitHub issues](https://img.shields.io/github/issues/KevPH2026/GEO-AGENT)](https://github.com/KevPH2026/GEO-AGENT/issues)

---

## 它解决什么

很多内容系统只管“写出来”，GEO AGENT 更关注“为什么写、依据是什么、发到哪里、效果如何回收”。它适合需要长期建设 AI 搜索可见度、品牌信源和多站内容网络的团队。

| 能力 | 说明 |
|------|------|
| 资料中枢 | 管理知识库、关键词、标题、图片和作者，让内容生产先有事实底座 |
| 任务编排 | 以任务为单位控制模型、数量、发布节奏、审核状态和渠道范围 |
| 模型路由 | 支持 OpenAI-compatible 与 Gemini，区分 chat / embedding，并记录调用健康度 |
| 审核发布 | 草稿、审核、发布、回收站、SEO 字段和结构化数据保持在一条链路里 |
| 多站分发 | 通过 Target Agent 或 WordPress REST 把内容同步到不同站点和栏目 |
| 数据回流 | 用访问、任务、分发、素材和 AI crawler 数据判断下一轮内容策略 |

---

## 产品预览

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="docs/images/screenshots/analytics.png" alt="GEO AGENT 数据分析" /><br /><sub>数据分析</sub></td>
    <td width="33%" rowspan="2"><img src="docs/images/screenshots/site-settings.png" alt="GEO AGENT 站点控制" /><br /><sub>站点控制</sub></td>
    <td width="33%"><img src="docs/images/screenshots/home.png" alt="GEO AGENT 指挥台" /><br /><sub>指挥台</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="docs/images/screenshots/task-management.png" alt="GEO AGENT 任务编排" /><br /><sub>任务编排</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="docs/images/screenshots/ai-config.png" alt="GEO AGENT 模型路由" /><br /><sub>模型路由</sub></td>
    <td width="33%"><img src="docs/images/screenshots/materials.png" alt="GEO AGENT 资料中枢" /><br /><sub>资料中枢</sub></td>
  </tr>
</table>

---

## 营销素材

<table>
  <tr>
    <td colspan="2"><img src="docs/images/marketing/geo-agent-hero.png" alt="GEO AGENT 横版营销图" /><br /><sub>横版发布 Banner</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/images/marketing/geo-agent-social-card.png" alt="GEO AGENT 方形营销图" /><br /><sub>方形社媒图</sub></td>
    <td width="50%"><img src="docs/images/marketing/geo-agent-launch-poster.png" alt="GEO AGENT 竖版营销海报" /><br /><sub>竖版发布海报</sub></td>
  </tr>
</table>

---

## 推荐工作流

1. **导入资料**：把产品说明、FAQ、案例、竞品对比和内部知识整理到知识库。
2. **设计选题**：用关键词库和标题库规划内容方向，而不是临时让模型自由发挥。
3. **创建任务**：选择模型、素材、生成数量、发布节奏、审核策略和分发范围。
4. **审核发布**：先以草稿或审核状态验证质量，再逐步打开自动发布。
5. **分发到站点**：同步到 Target Agent 站点、WordPress 或多栏目内容网络。
6. **复盘数据**：用趋势、访问、crawler、分发日志和素材健康度决定下一批任务。

---

## 快速启动

### Docker 开发环境

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

默认入口：

- 前台：`http://localhost:18080`
- 后台：`http://localhost:18080/geo_admin/login`

### 生产 Docker

```bash
cp .env.prod.example .env.prod
vi .env.prod
docker compose --env-file .env.prod -f docker-compose.prod.yml build
docker compose --env-file .env.prod -f docker-compose.prod.yml up -d
```

部署脚本和更多说明见 [docs/deployment/DEPLOYMENT.md](docs/deployment/DEPLOYMENT.md)。

---

## 运行依赖

- PHP 8.2+
- PostgreSQL，推荐 pgvector 镜像
- Redis
- Composer 2.x
- Node.js / npm，用于前端资源构建

---

## 使用边界

GEO AGENT 应用于真实资料整理、可信内容生产和多站点运营。不要用它制造虚假信息、批量污染搜索结果或发布无法核验的内容。系统能提高效率，但内容质量仍取决于资料来源、审核标准和运营判断。

---

## License

本项目采用 [Apache License 2.0](LICENSE)。分发时请保留许可证文本、NOTICE 和必要版权声明。
