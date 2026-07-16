# Shadow Directory

**Category:** Web  
**Difficulty:** Medium  
**Vulnerability:** GraphQL resolver SQL injection  
**Flag:** `V01D{graphql_resolver_union_injection}`

## Challenge Description

A rushed internal employee directory was placed behind a GraphQL API. The public schema looks small, but one resolver was written in a hurry.

Find the flag.

## Run Locally

```bash
docker compose up --build
```

Then open:

```text
http://localhost:5000/
```

GraphQL endpoint:

```text
POST http://localhost:5000/graphql
```

## Sample Query

```graphql
query {
  users(search: "a") {
    id
    username
    displayName
    role
    bio
  }
}
```

## Maintainer Notes

The flag is stored in the `secret` column of the `admin` user. The `secret` column is intentionally not exposed in the GraphQL schema. Players must identify that the `users(search:)` resolver concatenates input into a SQL query, then use a UNION-based payload to project the secret into an exposed field.
