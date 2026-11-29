# Windwalker Debugging Methods

## App Mode / Env

Windwalker provides the following env variables:

```dotenv
APP_ENV=dev|prod
APP_DEBUG=0|1
APP_VERBOSITY=0-3
```

They control the application's debug state and output level. For details, see:
- [Environment Variables](https://windwalker.io/documentation/framework/core-concepts/applications/environment-variables.md)
- [Exceptions](https://windwalker.io/documentation/framework/core-concepts/http-routing/exceptions.md)

## Error reporting

- The config `etc/conf/error-reporting.config.php` sets the error suppression level; Windwalker uses it to decide which errors to report.
- The config `etc/conf/error.config.php` sets the error handling mechanism, including the Report Level. The built-in error page is used only when the Report Level matches; otherwise, PHP's built-in error handling is used, or information is hidden according to the ini settings.

For details, see:
- [Debugging](https://windwalker.io/documentation/guides/start/debugging.md)
- [Error Handling](https://windwalker.io/documentation/framework/core-concepts/error-handling.md)

## MCP server

If the project has the Windwalker MCP installed, a set of debug tools is available.

- `doc_search`: Search the official Windwalker documentation
- `chat`: Ask a question and get an AI answer based on the official docs
- `application_info`: Environment, paths, versions, packages and console commands
- `database_connections`: List available database connections
- `database_query`: Run a SQL query (non-read-only statements need user confirmation)
- `database_schema`: Show table schemas (columns and indexes)
- `last_error`: Most recent error log entries with stack trace
- `read_logs`: Query the application log files (Monolog, rotating by day)
- `debugger_history`: Local web profiler request history (filter by method/url/status)
- `debugger_data`: One profiler record: db/routing/http/profiler/events/system, with `keyword`, `minTime`, `connection`, `includeBacktrace`, `limit` filters and `sort=time` (slowest first)

### Recommended filter parameters

The defaults below are taken from the `lyrasoft/agents` source code, to avoid exceeding the output limit on the first call:

- `debugger_history`: default `limit=20` (maximum 100). Recommended: `limit=10`, and narrow the time range with `since="-10 minutes"`; add `status=500` when looking only for errors.
- `debugger_data`: defaults `limit=50`, `maxLength=20000`, `section=basic`. Recommended: `section="db"`, `sort="time"`, `limit=10`, `includeBacktrace=false`.
- The `system` section is very large; use `path` to target a field, for example `path="response.status"`.
- `minTime` is in milliseconds; use it only when looking for slow queries, for example `minTime=100`.
- When `path` is specified, `keyword`, `minTime`, `sort`, and `limit` are ignored.

For detailed documentation, see: <https://github.com/lyrasoft/agents/blob/main/README.md>

## Commands

Windwalker also provides the `windwalker debug:*` family of commands, which can show the compiled results of configuration files. Prefer using filter parameters to avoid returning excessive information at once.

- `debug:routes`: Lists all compiled routes, including name, HTTP method, path, handler, middleware, and group.
  - `debug:routes`: The default output is a grouped tree structure. Add `-t` for a table, or `--json` for easier parsing.
  - Use `-s <keyword>` to search names, paths, handlers, middleware, or groups; use `--name`, `--pattern`, or `--handler` for precise matching.
  - To find a specific feature, narrow the scope with `-S <stage>` (such as `admin`), `-g <group>`, or `-M POST`.
- `debug:config`: Lists all compiled configuration; use a dot path to view only part of it.
  - `debug:config`: Use a dot path to select a section, for example `php windwalker debug:config database.connections.local`.
  - Use `-s <keyword>` to search configuration, combined with `-f` (flat) or `-D 2` (limit expansion depth).
  - Sensitive values (`password`, `secret`, `token`) are masked by default; do not use `--reveal` unless necessary, and do not paste its output into tickets, chats, or shared logs.

All of the commands above have extensive filter options. For detailed usage, run `--help` or see the documentation: <https://windwalker.io/documentation/framework/console/commands/debug.md>
