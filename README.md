# Mental-Health-Site
## Run it in your browser (no XAMPP/WAMP)

1. On this repo's page, click **Code → Codespaces → Create codespace on main**.
2. Wait for it to build. The **Website** port opens in a new tab — that's the live preview.
   phpMyAdmin is in the **Ports** tab (user `root`, password `root`).

The database is created automatically from `database/schema.sql`.

Demo logins:

| Role    | Username | Password   | Lands on      |
|---------|----------|------------|---------------|
| Patient | `demo`   | `demo123`  | home.php      |
| Admin   | `admin`  | `admin123` | dashboard.php |

### Run locally with Docker instead

```bash
docker compose up
```

Website: http://localhost:8080 · phpMyAdmin: http://localhost:8081

XAMPP/WAMP still works too: import `database/schema.sql` in phpMyAdmin.
