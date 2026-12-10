# TypeScript in Windwalker MVC Best Practices

This guide covers code quality and best practices for writing TypeScript within Windwalker MVC.

It does not cover pure Vue SFCs or complete Vue applications such as Nuxt or Vue SPAs.

## Function organization

In general, prefer native `function` declarations and place them at the bottom of the file.

```ts
doSomething();

function doSomething() {}
```

Composition-style organization is also acceptable. Keep each concern in a separate block.

```ts
// Flower
const flower = document.querySelector<HTMLDivElement>('.flower')!;
initFlower(flower);

function initFlower(flower: HTMLDivElement) {};

// Bird
const bird = document.querySelector<HTMLDivElement>('.bird')!;
initBird(bird);

function initBird(bird: HTMLDivElement) {};
```

## Prefer Unicorn for PHP data transfer

See `../../../windwalker/references/knowledge/unicorn-js-script-pipeline.md`

```php
$unicornScript->data('item', $item);
```

```ts
import { data } from '@windwalker-io/unicorn-next';

const item = data<FooItem>('item');
```

## Types

## Use types for AJAX responses whenever possible; avoid `any` and `unknown`

Windwalker uses the JSON API format: <https://windwalker.io/documentation/framework/core-concepts/api-systems/json-api.md>

The response format is:

```ts
{
  "status": number,
  "message": string,
  "data": any,
  "success": boolean,
  "code": string
}
```

Use Unicorn's `ApiReturn` type or define your own type.

```ts
import type { FooItem } from '~js/types/entity';
import { ApiReturn, useHttpClient } from '@windwalker-io/unicorn-next';

const { post } = useHttpClient();

const res = await post<ApiReturn<FooItem>>('@some_ajax/foo', { id: 123 });

if (res.success) {
  const item = res.data.data;
}

res.data.success;
res.data.message;
res.data.data;
res.data.code;
res.data.status;
```

### Type Generations

`lyrasoft/toolkit` provides the following commands to generate TypeScript interfaces:

```bash
./windwalker type:entity {Entity}
./windwalker type:data {Data}
./windwalker type:enum {Enum}
```

Use `--help` or inspect the source code in `vendor` to learn how to use them correctly.

By default, generated files are placed under `resources/assets/src/types/{type}`.

If the TypeScript project is inside the `app/` directory, pass a second argument to specify the destination, or add the following environment variable to `.env.base` so you do not have to specify the destination manually in the future:

```dotenv
# Type
TOOLKIT_TYPE_GEN_DEST=app/src/types
```

## HTML Select

- Prefer `for...of` over `.forEach()`.
- Add type annotations when possible, such as `document.querySelector<HTMLSelectElement>('...')`.
- For elements that are guaranteed to exist, use the `!` assertion, for example `document.querySelector<HTMLSelectElement>('...')!`.
- Do not use properties or methods that do not exist on an element, such as `button.href = ''`.

## Calling JavaScript from HTML

- Prefer using Unicorn's `useMacro()` to handle this: <https://windwalker.io/documentation/unicorn/javascript-frontend/basics/macros.md>
- Call a Unicorn macro function from HTML with `onclick="u.{macroFunName}(...)"`
- For large pages, use Vue instead of writing overly complex TypeScript.

## External npm packages

- If an external package includes native TypeScript declarations, import them directly.
- If it does not include native TypeScript declarations, first try installing `@types/{package}`.
- If `@types/{package}` is unavailable, or the package must be loaded with `<script>` or `$asset->js()`, add type declarations for the features you use under `resources/assets/src/types/`.

```ts
// In global.d.ts
import someGlobal from 'some-package';

declare global {
  // Declare an existing module loaded via UMD
  const some: typeof someGlobal;

  // Manually declare a global object
  const SomeUmdPackage: {
    hello: (name: string) => void;
    // ...
  }

  // more...
}

// For an existing JS module without @types, put the declaration in a separate {module}.d.ts file.
declare module 'module-name' {
    export interface SomeModule {
    }
}
```
