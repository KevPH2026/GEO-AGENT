# GEO AGENT

> Languages: [简体中文](../../README.md) | [English](README_en.md) | [日本語](README_ja.md) | [Español](README_es.md) | [Русский](README_ru.md) | [Português (BR)](README_pt_BR.md)

GEO AGENT は AI 検索時代のコンテンツ運用コンソールです。ソース知識、編集計画、モデルルーティング、レビュー、サイト配信、分析をひとつにまとめ、信頼できる素材を検索エンジン、回答エンジン、複数の自社サイトで使える長期的なコンテンツ資産に変えます。

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](../../LICENSE)

---

## 何ができるか

GEO AGENT は、単なる文章生成ツール以上のものが必要なチームのために設計されています。何を作るべきか、どの根拠を使うべきか、どこへ公開するべきか、次の制作サイクルをどう改善するべきかを判断しやすくします。

| 機能 | 対応範囲 |
|------------|----------------|
| ナレッジハブ | ナレッジベース、キーワード、タイトル、画像、著者、再利用可能なプロンプト |
| タスク運用 | モデル選択、出力量、実行間隔、レビュー状態、配信範囲 |
| モデルルーティング | OpenAI 互換プロバイダと Gemini、chat / embedding の分離、リトライ、ヘルス確認 |
| レビューと公開 | 下書き、承認、ローカル公開、SEO、構造化データ、復旧フロー |
| マルチサイト配信 | Target Agent パッケージと WordPress REST による複数サイトへの配信 |
| フィードバック | トラフィック、クローラー、タスク状態、配信状況、素材カバレッジの分析 |

---

## プレビュー

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="../../docs/images/screenshots/analytics-en.png" alt="GEO AGENT analytics" /><br /><sub>分析</sub></td>
    <td width="33%" rowspan="2"><img src="../../docs/images/screenshots/site-settings-en.png" alt="GEO AGENT site control" /><br /><sub>サイト管理</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/dashboard-en.png" alt="GEO AGENT command center" /><br /><sub>運用センター</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/tasks-en.png" alt="GEO AGENT task planner" /><br /><sub>タスク計画</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/ai-config-en.png" alt="GEO AGENT model routing" /><br /><sub>モデル設定</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/materials-en.png" alt="GEO AGENT material hub" /><br /><sub>素材ハブ</sub></td>
  </tr>
</table>

---

## 運用フロー

1. 検証済みのソース素材を取り込む。
2. タイトル、キーワード、プロンプト、編集角度を整える。
3. モデル、実行間隔、レビュー方針、配信範囲を指定してタスクを作る。
4. 自動公開を有効にする前に下書きをレビューする。
5. Target Agent サイト、WordPress、または複数の自社チャネルへ配信する。
6. 分析とログを見て次に作る内容を決める。

---

## クイックスタート

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

デフォルト URL:

- 公開サイト: `http://localhost:18080`
- 管理画面: `http://localhost:18080/geo_admin/login`

本番環境の注意点は [Deployment](../deployment/DEPLOYMENT.md) を参照してください。

---

## 利用方針

GEO AGENT は、検証可能で信頼できるコンテンツ運用に使ってください。事実の捏造、低品質ページの大量生成、確認できない主張の公開には使わないでください。

---

## ライセンス

GEO AGENT は [Apache License 2.0](../../LICENSE) のもとで提供されています。再配布時はライセンス本文、NOTICE ファイル、必要な著作権表示を保持してください。
