# TypeScript Code Quality Guidelines

## General standards

@./general-code-quality.md

## Prefer `for...of`

```ts
// Bad
document.querySelectorAll('div').forEach((el) => { ... });

// Good
for (const el of document.querySelectorAll('div')) {...}
```
