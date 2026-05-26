# GEO AGENT

> Languages: [简体中文](../../README.md) | [English](README_en.md) | [日本語](README_ja.md) | [Español](README_es.md) | [Русский](README_ru.md) | [Português (BR)](README_pt_BR.md)

GEO AGENT — это консоль контент-операций для эпохи AI-поиска. Она связывает исходные знания, редакционное планирование, маршрутизацию моделей, ревью, дистрибуцию сайтов и аналитику, чтобы команда могла превращать проверенные материалы в устойчивые контент-активы для поисковых систем, answer engines и нескольких собственных сайтов.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](../../LICENSE)

---

## Что решает

GEO AGENT создан для команд, которым нужен не просто генератор текста. Он помогает понять, что производить, какие доказательства использовать, где публиковать результат и как улучшать следующий контент-цикл.

| Возможность | Что покрывает |
|------------|----------------|
| Центр знаний | Базы знаний, ключевые слова, библиотеки заголовков и изображений, авторы, повторно используемые prompts |
| Оркестрация задач | Выбор модели, объем, расписание, статус ревью и каналы распространения |
| Маршрутизация моделей | OpenAI-compatible и Gemini провайдеры, разделение chat / embeddings, повторы и health-статус |
| Ревью и публикация | Черновики, согласования, локальная публикация, SEO, structured data и восстановление |
| Мультисайтовая доставка | Target Agent пакеты и публикация через WordPress REST для нескольких площадок |
| Обратная связь | Аналитика трафика, crawlers, состояния задач, дистрибуции и покрытия материалов |

---

## Обзор интерфейса

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="../../docs/images/screenshots/analytics-en.png" alt="GEO AGENT analytics" /><br /><sub>Аналитика</sub></td>
    <td width="33%" rowspan="2"><img src="../../docs/images/screenshots/site-settings-en.png" alt="GEO AGENT site control" /><br /><sub>Настройки сайта</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/dashboard-en.png" alt="GEO AGENT command center" /><br /><sub>Командный центр</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/tasks-en.png" alt="GEO AGENT task planner" /><br /><sub>Планировщик</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/ai-config-en.png" alt="GEO AGENT model routing" /><br /><sub>Модели</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/materials-en.png" alt="GEO AGENT material hub" /><br /><sub>Материалы</sub></td>
  </tr>
</table>

---

## Рабочий процесс

1. Импортируйте проверенные исходные материалы.
2. Настройте заголовки, ключевые слова, prompts и редакционные углы.
3. Создайте задачу с моделью, расписанием, правилами ревью и каналами доставки.
4. Проверьте черновики до включения автоматической публикации.
5. Доставляйте материалы на Target Agent сайты, WordPress или другие собственные каналы.
6. Используйте аналитику и логи, чтобы решить, что производить дальше.

---

## Быстрый старт

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

URL по умолчанию:

- Публичный сайт: `http://localhost:18080`
- Админка: `http://localhost:18080/geo_admin/login`

Заметки для production-развертывания находятся в [Deployment](../deployment/DEPLOYMENT.md).

---

## Ответственное использование

Используйте GEO AGENT для надежных контент-операций. Не используйте его для фабрикации фактов, массовой публикации низкокачественных страниц или утверждений, которые нельзя проверить.

---

## Лицензия

GEO AGENT распространяется по [Apache License 2.0](../../LICENSE). При повторном распространении сохраняйте текст лицензии, файл NOTICE и обязательные уведомления об авторских правах.
