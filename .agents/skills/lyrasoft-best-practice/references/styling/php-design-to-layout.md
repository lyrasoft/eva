# Turning a Design into a Page Layout

## Scope

- This guide uses PHP / Windwalker / Bootstrap / Blade layout implementation as its example.
- It also applies to local single-page Vue + Bootstrap layouts.
- It does not cover complete Vue applications such as Nuxt or Vue SPAs.

## References

- Using Bootstrap SCSS and utility classes correctly: `./bootstrap-scss.md`
- CSS / SCSS organization guidelines: `./../organizing/css-scss-organizing.md`

## Basic file structure

@../assets/assets-files-structures.md

## Workflow

- The user provides a Figma design for a page to implement.
- Use the project's existing `design-system` page to identify available components and shared styles in its SCSS files.
- Implement the page from the design as a Blade template in the correct location, and write its styles in an SCSS file.
- Extract images into suitable locations and give them descriptive names; do not use random codes.

## Task variants

### Headers and footers

- Use `l-main-header` and `l-main-footer` as wrapper classes for headers and footers.
- For header menus, prioritize `<x-menu-root :menu="$menu" class="navbar-nav" dropdown tag="ul"></x-menu-root>` to display hover dropdown menus.
  - For detailed menu documentation or mobile offcanvas menu requirements, refer to the [Luna menu quick reference](https://lyrasoft.atlassian.net/wiki/spaces/Windwalker/pages/1632075786/Luna).
- If the header is designed to be sticky, also add `scroll-padding-top` to the `html` element so page scrolling has a consistent offset and does not obscure the target.

### Banners and heroes

- We usually use Swiper for banner carousels. Unless the user requests it, do not add Swiper; implement a static layout first.
- Use `l-banner` or `l-hero` as the wrapper class, and add `l-banner--{name}` or `l-hero--{name}` as needed to distinguish styles or page-specific requirements.
- Use BEM names such as `__title`, `__content`, and `__image` for inner elements to make them easier to maintain.

### Landing pages and home pages

- Marketing pages that showcase features usually contain multiple sections.
- Prefer wrapping each section in a `<section>` and naming it `l-section l-section--{name}` for maintainability. If section styles differ between pages, customize the section naming.
- Wrap section headings in a `<header>`.
- Wrap section content in `<div class="l-section__content">` to make it easier to maintain.

### Content list pages

- Lists for articles, news, blogs, FAQs, products, and similar content usually contain multiple items.
- Wrap each item in an `<article>` and use `<aside>` for metadata or related content to improve SEO and readability.
- Wrap the entire list in a `<section>`.
- Add microdata / schema.org markup where appropriate.

### Content detail pages

- Article, news, blog, FAQ, and about pages usually have a single main content section.
- Prefer wrapping the content in an `<article>` and use `<aside>` for metadata or related content to improve SEO and readability.
- Add microdata / schema.org markup where appropriate.

## Cautions

### CSS/JS locations and imports

@../assets/css-js-imports.md

### Image handling

@../assets/image-handling.md

### Design System compliance

- Prefer dedicated components provided by the Design System, and extend their styles to meet page requirements.
- Avoid changing Design System components or overriding them globally unless necessary. Ask the user if unsure.
- If you find an obvious Design System issue, report it to the user and wait for confirmation before making changes or filing an issue.
- For styles or components not covered by the Design System, first implement them within the page scope. Ask the user whether they should be added to the Design System as dedicated components.

### Layout and components

- For styles that clearly indicate links, such as News or Articles lists, add an `<a href="#">` in advance; do not use only a `<div>` or `<li>`, so the styles remain correct when a real link is added.
  - If you are concerned about a Code Review flag, add a comment noting that a real link will be added later.

### Writing JS/TS

- TypeScript in MVC best practices: `../windwalker/mvc-ts-best-practices.md`

### Visual Effects and Dynamic Features

@web-effect.md

### Mock data

- When a layout is expected to use dynamic data, use a variable for mock data and add a `// Todo:` comment reminding developers to replace it.

```blade
<?php
// Todo: Fetch product data from the xxx database here.
$products = [
    // ...
];
?>
@foreach ($products as $product)
    <div class="c-product">
        <h3 class="c-product__title">{{ $product['title'] }}</h3>
        <p class="c-product__description">{{ $product['description'] }}</p>
    </div>
@endforeach
```

## Validation

- After implementation, run E2E tests to check for broken layouts or deviations from the design.
- If the task includes responsive or mobile layouts, check the page at the relevant viewport widths.
- Confirm that styles follow the Design System, do not override existing component styles, and reuse or extend its dedicated components correctly.

## References

- Blade macros: <https://windwalker.io/documentation/framework/frontend/blade-macros.md>
- Windwalker JavaScript flow: <https://windwalker.io/documentation/framework/frontend/javascript.md>
- Unicorn JavaScript flow: <https://windwalker.io/documentation/unicorn/javascript-frontend/unicorn-js.md>
