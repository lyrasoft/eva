# CSS / SCSS Best Practices

- Use Bootstrap 5 as the foundation. Change its variables with SCSS and recompile instead of importing the original CSS and extensively overriding it.
- Write HTML with a well-structured flex layout.

## Overriding Bootstrap

```scss
// Bad: directly override component styles and hardcode colors
.btn-primary {
  background: #FF6666;
  border: 1px solid #FF6666;
  border-radius: 8px;
}

// Good: override Bootstrap variables in _variables.scss
$primary: #355B81;
$btn-border-radius: 8px;

// Good: override styles only when variables cannot be adjusted and the style is definitely shared site-wide
.btn {
  transition: ...;
}

// OK: a small override inside a component is not obviously wrong, but changing a variable is still preferred
.btn-primary {
  background: #355B81;
}
```

For details, see `../styling/bootstrap-scss.md`.

## Main entry

Load `main.scss` on every page in this order: variables → bootstrap → base → components → layout → pages.

The basic structure is:

```scss
// Good: variables → Bootstrap → project styles
@import "variables";
@import "bootstrap/scss/bootstrap";

@import "base/base";
// more..

@import "components/card";
// more..

@import "layout/header";
// more..

@import "pages/about";
// more..
```

Build commands:

```
yarn build
yarn dev # Watch for changes
```

## Directory structure

- `base/`: foundational project styles
- `components/`: reusable component styles
- `layout/`: layout styles
- `pages/`: styles for each page

## Page wrappers

Windwalker View generates body classes for each page. Use the page's body class to scope its styles and avoid affecting other pages.

Example body classes for a frontend page: `stage-front module-front-article view-article-list layout-article-list h-no-transition env-env`.

- See the View body class rules: <https://windwalker.io/documentation/framework/core-concepts/views/views.md#body-classes>
- Do not use a body class as a BEM block, or it cannot be reused across pages:
  - MVC views usually use a `.view-*` class as the wrapper.
  - Static pages usually use `.view-page .layout-*` as the wrapper.

```scss
// Bad: the page class affects the whole page, and inner BEM elements cannot be reused across pages
.view-article {
  padding: 3rem;
  &__header {}
  &__title {}
}

// OK: there is a wrapper, but inner names are still tied to the page and are difficult to reuse across pages
.view-article {
  .article-page {
    padding: 3rem;
    .article-page-title {}
  }
}

// Good: the wrapper provides an independent scope, and inner block names are not tied to the page, so they can be reused
.view-article {
  .article-page {
    padding: 3rem;
    background: white;

    .page-header {}
    .page-title {}
    .page-body {}
  }
}
```

## Class Naming and Organization

### Put the adjective last when there are many style variants

For example, use `card-shadow` and `card-rounded` rather than `shadow-card` and `rounded-card`.

### Consider `h-*` classes for additional style controls

For example, use `.card.h-shadow` and `.card.h-rounded` rather than `.card.card-shadow` and `.card.card-rounded`.

### Prefer composition class names

For example, `.btn.btn-article-cta` inherits the existing `.btn` styles, rather than redefining those styles in a standalone `.btn-article-cta` class.

### Prefer extending Bootstrap utilities for global styles

For example, use `.rounded-1|2|3|4|5` and `.shadow-lg|xl|xxl` instead of defining `.h-shadow-xxl` yourself, to avoid duplicate maintenance.
