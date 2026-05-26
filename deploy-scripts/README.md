# GEO AGENT Deployment Scripts

This folder contains helper scripts for repeatable Docker deployment on VPS, cloud hosts, and panel servers.

## One-command bootstrap

```bash
curl -fsSL https://raw.githubusercontent.com/KevPH2026/GEO-AGENT/main/deploy-scripts/geoflow-docker-deploy.sh -o geoflow-docker-deploy.sh
bash geoflow-docker-deploy.sh
```

Key environment variables:

| Variable | Purpose |
|----------|---------|
| `GEOFLOW_REPO_URL` | Source repository, defaults to GEO AGENT |
| `GEOFLOW_APP_DIR` | Install directory, defaults to `/opt/geo-agent` |
| `GEOFLOW_BRANCH` | Branch to deploy |
| `GEOFLOW_NONINTERACTIVE` | Run without prompts |

The script checks Docker, prepares `.env.prod`, starts the stack, seeds the first admin only when needed, and runs a health check.
