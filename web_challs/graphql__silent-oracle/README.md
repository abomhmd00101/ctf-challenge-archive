# Shadow Directory — GraphQL SQL Injection

A Dockerized Web CTF challenge where a GraphQL resolver interpolates the `search` argument into SQLite. Players use a UNION payload to map a hidden `secret` column into the exposed `bio` field.

- Player files: [handout](./handout/)
- Maintainer notes and full solution: [for_auther](./for_auther/)

Run from `handout` with `docker compose up --build`, then open `http://localhost:5000`.

