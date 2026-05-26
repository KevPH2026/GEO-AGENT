# GEO AGENT

> Languages: [简体中文](../../README.md) | [English](README_en.md) | [日本語](README_ja.md) | [Español](README_es.md) | [Русский](README_ru.md) | [Português (BR)](README_pt_BR.md)

GEO AGENT é uma central de operações de conteúdo para a era da busca com IA. Ele conecta conhecimento fonte, planejamento editorial, roteamento de modelos, revisão, distribuição de sites e analytics para transformar materiais confiáveis em ativos de conteúdo duráveis para buscadores, answer engines e múltiplos sites próprios.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](../../LICENSE)

---

## O que resolve

GEO AGENT foi criado para equipes que precisam de mais do que um gerador de texto. Ele ajuda a decidir o que produzir, quais evidências sustentam o conteúdo, onde publicar e como melhorar o próximo ciclo.

| Capacidade | O que cobre |
|------------|----------------|
| Hub de conhecimento | Bases de conhecimento, palavras-chave, títulos, imagens, autores e prompts reutilizáveis |
| Orquestração de tarefas | Escolha de modelo, volume, cadência, estado de revisão e escopo de canais |
| Roteamento de modelos | Provedores compatíveis com OpenAI e Gemini, separação chat / embeddings, retentativas e saúde |
| Revisão e publicação | Rascunhos, aprovações, publicação local, SEO, dados estruturados e recuperação |
| Entrega multissite | Pacotes Target Agent e publicação WordPress REST para vários destinos |
| Ciclo de feedback | Analytics de tráfego, crawlers, saúde das tarefas, distribuição e cobertura de materiais |

---

## Prévia do produto

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="../../docs/images/screenshots/analytics-en.png" alt="GEO AGENT analytics" /><br /><sub>Analytics</sub></td>
    <td width="33%" rowspan="2"><img src="../../docs/images/screenshots/site-settings-en.png" alt="GEO AGENT site control" /><br /><sub>Controle do site</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/dashboard-en.png" alt="GEO AGENT command center" /><br /><sub>Centro de comando</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/tasks-en.png" alt="GEO AGENT task planner" /><br /><sub>Planejador</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/ai-config-en.png" alt="GEO AGENT model routing" /><br /><sub>Modelos</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/materials-en.png" alt="GEO AGENT material hub" /><br /><sub>Materiais</sub></td>
  </tr>
</table>

---

## Fluxo operacional

1. Importe materiais fonte validados.
2. Modele títulos, palavras-chave, prompts e ângulos editoriais.
3. Crie uma tarefa com modelo, cadência, política de revisão e escopo de distribuição.
4. Revise os rascunhos antes de liberar a publicação automática.
5. Entregue conteúdo para sites Target Agent, WordPress ou vários canais próprios.
6. Use analytics e logs para decidir o que produzir em seguida.

---

## Início rápido

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

URLs padrão:

- Site público: `http://localhost:18080`
- Admin: `http://localhost:18080/geo_admin/login`

As notas de produção estão em [Deployment](../deployment/DEPLOYMENT.md).

---

## Uso responsável

Use GEO AGENT para operações de conteúdo confiáveis. Não use para fabricar fatos, publicar páginas de baixa qualidade em massa ou divulgar afirmações que não possam ser verificadas.

---

## Licença

GEO AGENT é licenciado sob a [Apache License 2.0](../../LICENSE). Preserve o texto da licença, o arquivo NOTICE e os avisos de copyright exigidos ao redistribuir.
