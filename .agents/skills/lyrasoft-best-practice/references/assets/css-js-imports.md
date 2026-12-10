# CSS / JS Locations and Imports

- Do not put global JavaScript code in `main.ts`; place it under `resources/assets/src/{front|admin}` and import it as needed.
- TypeScript for an MVC page can go in that page's `assets` directory.
- For a static page, short TypeScript snippets can go in a Blade macro; longer code or code that needs reuse can go under `resources/assets/src/{front|admin}`.
- Import third-party packages normally in the page; Vite will handle compilation. Add types under `resources/assets/src/types` as needed.
- For CSS class naming and organization, see [CSS / SCSS Best Practices: Class Naming and Organization](../organizing/css-scss-organizing.md#class-naming-and-organization).
