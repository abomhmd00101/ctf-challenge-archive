import os
import sqlite3
from pathlib import Path

from flask import Flask, jsonify, request
from graphql import GraphQLError, build_schema, graphql_sync


APP_DIR = Path(__file__).resolve().parent
DATA_DIR = APP_DIR / "data"
DB_PATH = DATA_DIR / "challenge.db"
FLAG = os.environ.get("FLAG", "0xV01D{graphql_resolver_union_injection}")

TYPE_DEFS = """
type User {
  id: ID!
  username: String!
  displayName: String!
  role: String!
  bio: String!
}

type Query {
  about: String!
  users(search: String!): [User!]!
}
"""

INDEX_HTML = """
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Shadow Directory</title>
  <style>
    :root {
      color-scheme: dark;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: #101318;
      color: #e7edf3;
    }
    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 32px;
    }
    main {
      width: min(920px, 100%);
    }
    h1 {
      margin: 0 0 8px;
      font-size: clamp(32px, 6vw, 56px);
      line-height: 1;
    }
    p {
      color: #aeb8c4;
      line-height: 1.6;
      margin: 0 0 24px;
    }
    .panel {
      border: 1px solid #27313d;
      border-radius: 8px;
      background: #151a21;
      overflow: hidden;
    }
    textarea, pre {
      box-sizing: border-box;
      width: 100%;
      min-height: 220px;
      margin: 0;
      padding: 16px;
      border: 0;
      resize: vertical;
      background: #0d1117;
      color: #d7e0ea;
      font: 15px/1.5 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }
    pre {
      min-height: 180px;
      white-space: pre-wrap;
      border-top: 1px solid #27313d;
    }
    button {
      margin: 12px;
      border: 0;
      border-radius: 6px;
      padding: 10px 14px;
      background: #2f81f7;
      color: white;
      font-weight: 700;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <main>
    <h1>Shadow Directory</h1>
    <p>A small internal directory exposed a GraphQL endpoint. The public fields look harmless.</p>
    <div class="panel">
      <textarea id="query">query {
  users(search: "a") {
    id
    username
    displayName
    role
    bio
  }
}</textarea>
      <button id="run">Run Query</button>
      <pre id="output"></pre>
    </div>
  </main>
  <script>
    const queryBox = document.querySelector("#query");
    const output = document.querySelector("#output");
    document.querySelector("#run").addEventListener("click", async () => {
      output.textContent = "Loading...";
      const res = await fetch("/graphql", {
        method: "POST",
        headers: { "content-type": "application/json" },
        body: JSON.stringify({ query: queryBox.value })
      });
      output.textContent = JSON.stringify(await res.json(), null, 2);
    });
  </script>
</body>
</html>
"""


schema = build_schema(TYPE_DEFS)
app = Flask(__name__)


def get_connection():
    connection = sqlite3.connect(DB_PATH)
    connection.row_factory = sqlite3.Row
    return connection


def init_database():
    DATA_DIR.mkdir(exist_ok=True)
    with get_connection() as db:
        db.executescript(
            """
            DROP TABLE IF EXISTS users;
            DROP TABLE IF EXISTS audit_log;

            CREATE TABLE users (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              username TEXT NOT NULL UNIQUE,
              display_name TEXT NOT NULL,
              role TEXT NOT NULL,
              bio TEXT NOT NULL,
              secret TEXT NOT NULL
            );

            CREATE TABLE audit_log (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              event TEXT NOT NULL,
              created_by TEXT NOT NULL
            );
            """
        )
        db.executemany(
            """
            INSERT INTO users (username, display_name, role, bio, secret)
            VALUES (?, ?, ?, ?, ?)
            """,
            [
                (
                    "guest",
                    "Guest User",
                    "viewer",
                    "Can read public directory entries.",
                    "no secrets here",
                ),
                (
                    "mira",
                    "Mira Stone",
                    "analyst",
                    "Maintains onboarding notes for new operators.",
                    "favorite report: weekly-metrics",
                ),
                (
                    "rakan",
                    "Rakan Vale",
                    "engineer",
                    "Keeps legacy services alive during migrations.",
                    "debug token rotated last quarter",
                ),
                (
                    "admin",
                    "Directory Admin",
                    "admin",
                    "Private administrative account.",
                    FLAG,
                ),
            ],
        )
        db.executemany(
            "INSERT INTO audit_log (event, created_by) VALUES (?, ?)",
            [
                ("directory service deployed", "admin"),
                ("public GraphQL endpoint enabled", "mira"),
                ("search resolver patched quickly before launch", "rakan"),
            ],
        )


def resolve_about(_obj, _info):
    return "Shadow Directory exposes a small public employee search API."


def resolve_users(_obj, _info, search):
    if len(search) > 180:
        raise GraphQLError("search is too long")

    sql = (
        "SELECT id, username, display_name AS displayName, role, bio "
        f"FROM users WHERE username LIKE '%{search}%' "
        f"OR display_name LIKE '%{search}%' ORDER BY id ASC"
    )

    try:
        with get_connection() as db:
            rows = db.execute(sql).fetchall()
    except sqlite3.Error as exc:
        raise GraphQLError(f"database rejected search: {exc}") from exc

    return [dict(row) for row in rows]


schema.get_type("Query").fields["about"].resolve = resolve_about
schema.get_type("Query").fields["users"].resolve = resolve_users


@app.get("/")
def index():
    return INDEX_HTML


@app.get("/health")
def health():
    return jsonify({"status": "ok"})


@app.post("/graphql")
def graphql_endpoint():
    payload = request.get_json(silent=True) or {}
    result = graphql_sync(
        schema,
        payload.get("query"),
        variable_values=payload.get("variables"),
        operation_name=payload.get("operationName"),
    )

    response = {}
    if result.errors:
        response["errors"] = [error.formatted for error in result.errors]
    if result.data is not None:
        response["data"] = result.data
    return jsonify(response), 400 if result.errors and result.data is None else 200


if __name__ == "__main__":
    init_database()
    app.run(host="0.0.0.0", port=int(os.environ.get("PORT", "5000")))
