# SecureVault Magic Web Challenge

Category: Web
Difficulty: Medium
Flag: `V01D{magic_sha256_idor_admin_takeover}`

## Run

```bash
docker compose up --build
```

Open:

```text
http://localhost:8080/
```

## Challenge Flow

Players must discover the leaked user database path, identify a SHA-256 magic hash, log in through PHP loose comparison, abuse the role update IDOR, and then access the admin path.

The admin route is:

```text
/admin.php
```
