# Shared Design-to-Code Layout and Templating Guide

## Work types

### General layout adjustments and fixes

Read these documents first:

- `../instructions/assets.instructions.md` Asset and compilation guide
- `../instructions/cs.instructions.md` Coding standards guide
- `../instructions/windwalker.instructions.md` Windwalker development guide
- `../skills/lyrasoft-best-practice/references/organizing/css-scss-organizing.md` CSS / SCSS organization guide

- Put files in the correct locations according to the documentation, and add menu links using the header menu or the specified menu registration structure.
  - The top navigation menu is usually at `resources/menu/front/mainmenu.menu.php`.
  - See the menu documentation: <https://windwalker.io/documentation/luna/systems/menu/static-menus.html#loading-from-files>

### Icons and images

- We have a Font Awesome Pro license. Prefer the v6 CSS class approach, use icon classes that match the Figma design, and apply the specified size and color.
- If the design uses a custom icon or there is not enough information to find a suitable Font Awesome icon, try converting it to SVG and placing it in an appropriate location.
- See `fontAwesomeScript` in `FrontMiddleware|AdminMiddleware` for the included CSS class set.

### Figma layout implementation

If the `figma-design-to-code` skill is not installed in the project, ask the user to install it or, with the user's consent, install it with:

```
npx skills@latest add figma/mcp-server-guide --skill figma-design-to-code
```

- Use the Figma MCP to inspect the design and create SCSS variables and component styles accordingly.
- If the specified design does not match the existing Design System or appears to be the wrong page, report this to the user and wait for confirmation before making changes.

## Validation

- Enable E2E tests to confirm the layout matches the Figma specifications.
- Confirm compliance with the Design System.
- Recheck `../skills/lyrasoft-best-practice/references/styling/php-design-to-layout.md` to confirm compliance.
