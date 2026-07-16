# The Altered Grimoire — Magic Hash + IDOR

A PHP Web CTF challenge with a two-stage solve:

1. Authenticate through PHP loose comparison using a SHA-256 magic hash.
2. Abuse an IDOR in role updates to promote the current account to admin.

- Player files: [handout](./handout/)
- Maintainer notes and full solution: [for_auther](./for_auther/)

Run from `handout` with `docker compose up --build`, then open `http://localhost:8080`.

