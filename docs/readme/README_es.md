# GEO AGENT

> Languages: [简体中文](../../README.md) | [English](README_en.md) | [日本語](README_ja.md) | [Español](README_es.md) | [Русский](README_ru.md) | [Português (BR)](README_pt_BR.md)

GEO AGENT es una consola de operaciones de contenido para la era de la búsqueda con IA. Conecta conocimiento fuente, planificación editorial, enrutamiento de modelos, revisión, distribución de sitios y analítica para convertir materiales confiables en activos de contenido duraderos para buscadores, motores de respuesta y múltiples sitios propios.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](../../LICENSE)

---

## Qué resuelve

GEO AGENT está pensado para equipos que necesitan más que un generador de texto. Ayuda a decidir qué producir, qué evidencia lo respalda, dónde publicarlo y cómo mejorar el siguiente ciclo de contenido.

| Capacidad | Qué cubre |
|------------|----------------|
| Centro de conocimiento | Bases de conocimiento, palabras clave, títulos, imágenes, autores y prompts reutilizables |
| Orquestación de tareas | Modelo, volumen, cadencia, estado de revisión y alcance de canales |
| Enrutamiento de modelos | Proveedores compatibles con OpenAI y Gemini, separación chat / embeddings, reintentos y salud |
| Revisión y publicación | Borradores, aprobaciones, publicación local, SEO, datos estructurados y recuperación |
| Entrega multisitio | Paquetes Target Agent y publicación WordPress REST para varios destinos |
| Bucle de mejora | Analítica de tráfico, crawlers, salud de tareas, distribución y cobertura de materiales |

---

## Vista del producto

<table>
  <tr>
    <td width="34%" rowspan="3"><img src="../../docs/images/screenshots/analytics-en.png" alt="GEO AGENT analytics" /><br /><sub>Analítica</sub></td>
    <td width="33%" rowspan="2"><img src="../../docs/images/screenshots/site-settings-en.png" alt="GEO AGENT site control" /><br /><sub>Control del sitio</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/dashboard-en.png" alt="GEO AGENT command center" /><br /><sub>Centro de mando</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/tasks-en.png" alt="GEO AGENT task planner" /><br /><sub>Planificador</sub></td>
  </tr>
  <tr>
    <td width="33%"><img src="../../docs/images/screenshots/ai-config-en.png" alt="GEO AGENT model routing" /><br /><sub>Modelos</sub></td>
    <td width="33%"><img src="../../docs/images/screenshots/materials-en.png" alt="GEO AGENT material hub" /><br /><sub>Materiales</sub></td>
  </tr>
</table>

---

## Flujo operativo

1. Importa material fuente validado.
2. Define títulos, palabras clave, prompts y ángulos editoriales.
3. Crea una tarea con modelo, cadencia, política de revisión y alcance de distribución.
4. Revisa los borradores antes de abrir la publicación automática.
5. Entrega contenido a sitios Target Agent, WordPress o varios canales propios.
6. Usa analítica y registros para decidir qué producir después.

---

## Inicio rápido

```bash
git clone https://github.com/KevPH2026/GEO-AGENT.git
cd GEO-AGENT
cp .env.example .env
vi .env
docker compose build
docker compose up -d
```

URLs predeterminadas:

- Sitio público: `http://localhost:18080`
- Administración: `http://localhost:18080/geo_admin/login`

Las notas de producción están en [Deployment](../deployment/DEPLOYMENT.md).

---

## Uso responsable

Usa GEO AGENT para operaciones de contenido confiables. No lo uses para inventar hechos, inundar la web con páginas de baja calidad ni publicar afirmaciones que no se puedan verificar.

---

## Licencia

GEO AGENT se distribuye bajo la [Apache License 2.0](../../LICENSE). Conserva el texto de la licencia, el archivo NOTICE y los avisos de copyright necesarios al redistribuirlo.
