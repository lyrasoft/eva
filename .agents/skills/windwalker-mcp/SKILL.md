---
name: windwalker-mcp
description: Use the Windwalker MCP server (lyrasoft/agents) to inspect a running Windwalker app - application info, database, logs, last errors, web debugger profiler, and docs search. Use when debugging runtime behavior, slow queries, errors, or when framework docs are needed.
---

# Skill: windwalker-mcp

## Purpose

Query the live Windwalker application through the `windwalker-mcp-*` tools instead of guessing from code. Tools are provided by `lyrasoft/agents` (`php windwalker agents:mcp`).

## When to use

- A request fails or a page misbehaves: check logs and the profiler record.
- Slow page or query: inspect `debugger_data` DB section.
- Need table structure or sample data: use `database_schema` / `database_query`.
- Need framework usage: use `doc_search` / `chat` before reading vendor source.

## Expected behavior

- Prefer these tools over reading log files or running ad-hoc SQL via the shell.
- Start with small, filtered calls (see "First-call defaults"); widen only if needed.
- Do not speculate: cite tool output as evidence.
- If a tool returns "Not connected", the MCP session dropped; ask the user to restart/reconnect the MCP server. New tool parameters also require a restart.

## Tools

| Tool | Use for |
|------|---------|
| `application_info` | Environment, paths, versions, installed packages, console commands |
| `database_connections` | List connection names |
| `database_schema` | Columns/indexes; omit `tables` to list table names only |
| `database_query` | One read-only SQL (SELECT/SHOW/DESCRIBE/EXPLAIN/WITH); `#__` is the table prefix; max 200 rows |
| `last_error` | Latest ERROR+ log entries with stack trace |
| `read_logs` | Filter logs by channel, time, level, keyword, regex |
| `debugger_history` | Recent profiler request records (newest first) |
| `debugger_data` | One profiler record, by section |
| `doc_search` | Search official Windwalker docs |
| `chat` | Ask an AI question grounded in Windwalker docs |

Dev mode is forced inside the MCP, so debugger tools always read local profiler data.

## Workflows

### Debug a failing request

1. `last_error` (`count: 1`) for the stack trace.
2. `debugger_history` with `status: 500` or `url: "<fragment>"`, `limit: 5`.
3. `debugger_data` with that `id`, `section: http` / `routing` / `events` as needed.

### Find slow queries

1. `debugger_history` (`limit: 5`) to pick a request.
2. `debugger_data` with `section: db`, `sort: time`, `limit: 3-5`, `includeBacktrace: false`.
3. Run `database_query` with `EXPLAIN <sql>` for the slowest. Skip non-explainable statements such as `SET sql_mode`.
4. Re-run with `includeBacktrace: true` only for 1-2 queries to find the caller.

### Investigate logs

1. `read_logs` with `listChannels: true`.
2. `read_logs` with `channel`, `minLevel: "warning"`, `from: "-1 hour"`, `limit: 20`, `withContext: false`.
3. Add `keyword` or `regex` to narrow, then `withContext: true` for details.

### Look up schema / data

1. `database_schema` without `tables`, then again with the needed tables.
2. `database_query` with an explicit column list and `limit` (default 50).

## First-call defaults (avoid overload)

| Tool | Suggested arguments |
|------|---------------------|
| `application_info` | `includeCommands: false` |
| `database_schema` | no `tables` first, then specific tables |
| `database_query` | `limit: 20` |
| `last_error` | `count: 1` |
| `read_logs` | `listChannels: true`, then `minLevel`, `from`, `limit: 20`, `withContext: false` |
| `debugger_history` | `limit: 5` |
| `debugger_data` | `section: basic`; for `db` use `sort: time`, `limit: 5` |

Avoid:

- `includeBacktrace: true` together with a large or `0` `limit` (output is truncated).
- `debugger_data` `section: system` without `path` (very large).
- `limit: 0` (unlimited) on `debugger_data`.

## `debugger_data` sections

`basic`, `db`, `routing`, `http`, `profiler`, `events`, `system`. Useful filters: `path` (dot path, e.g. `response.status`), `keyword`, `minTime` (ms), `connection` (db), `sort: time` (db/profiler, slowest first, applied before `limit`), `maxLength` (default 20000).

## Related documentation

- Package docs: `vendor/lyrasoft/agents/README.md` (Tool Parameters, Recommended First-Call Parameters)
- Windwalker skill: `../windwalker/SKILL.md`
