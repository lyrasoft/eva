# CSS / SCSS / BEM Code Quality Best Practices

<!-- TOC -->
* [CSS / SCSS / BEM Code Quality Best Practices](#css--scss--bem-code-quality-best-practices)
    * [Common HTML Structure Mistakes](#common-html-structure-mistakes)
        * [Do Not Style the Page Wrapper Class Itself](#do-not-style-the-page-wrapper-class-itself)
        * [Do Not Use a `div`, `span`, or Icon as a Button](#do-not-use-a-div-span-or-icon-as-a-button)
        * [`label` Must Be Able to Activate Its `input`](#label-must-be-able-to-activate-its-input)
        * [Avoid Classes on Article Content Elements](#avoid-classes-on-article-content-elements)
    * [Common CSS Styling Mistakes](#common-css-styling-mistakes)
        * [Do Not Style Basic Elements Directly](#do-not-style-basic-elements-directly)
        * [Do Not Reimplement All Existing Bootstrap Styles in CSS](#do-not-reimplement-all-existing-bootstrap-styles-in-css)
        * [Do Not Duplicate Reusable Styles](#do-not-duplicate-reusable-styles)
    * [Common Bootstrap Mistakes](#common-bootstrap-mistakes)
        * [Do Not Add a Large Number of Variables to `theme-colors`](#do-not-add-a-large-number-of-variables-to-theme-colors)
        * [Do Not Directly Modify Built-in Bootstrap Classes for Non-shared Styles](#do-not-directly-modify-built-in-bootstrap-classes-for-non-shared-styles)
        * [Do Not Put `col` on the Component Itself](#do-not-put-col-on-the-component-itself)
        * [A Full-width `div` Does Not Need `col-12`](#a-full-width-div-does-not-need-col-12)
        * [Do Not Rebuild an Entirely New Button Type](#do-not-rebuild-an-entirely-new-button-type)
        * [Do Not Heavily Change the HTML Structure of Form Inputs (or Any Component)](#do-not-heavily-change-the-html-structure-of-form-inputs-or-any-component)
        * [Avoid Using Too Many `me-*` Classes for Spacing](#avoid-using-too-many-me--classes-for-spacing)
        * [Do Not Forget Vertical Spacing Between Sections](#do-not-forget-vertical-spacing-between-sections)
    * [Common BEM Naming Mistakes](#common-bem-naming-mistakes)
        * [Do Not Use the Same Block for an Entire Page or Large Section](#do-not-use-the-same-block-for-an-entire-page-or-large-section)
        * [Do Not Let a Block Extend into a Loop](#do-not-let-a-block-extend-into-a-loop)
        * [Do Not Use an Element Across Blocks](#do-not-use-an-element-across-blocks)
        * [An Element Must Have a Block as Its Parent](#an-element-must-have-a-block-as-its-parent)
        * [Avoid Multiple Levels of Elements](#avoid-multiple-levels-of-elements)
<!-- TOC -->

## Common HTML Structure Mistakes

### Do Not Style the Page Wrapper Class Itself

Bad:

```scss
// `view-about` applies CSS to the entire page, making it difficult to change the scope name later.
// The inner sections also overuse BEM elements, making them difficult to reuse across pages.
.view-about {
  padding: 3rem;
  background: white;

  &__header {}

  &__title {}

  &__body {}

  &__content {}
}
```

Good:

```scss
// Keep the wrapper scope independent so it does not affect the page-wide class.
// Name each inner block independently so it can be reused across pages.
.view-about {
  // A custom inner content-body wrapper
  .l-page-about {
    padding: 3rem;
    background: white;

    .l-header {}

    .l-sub-title {}

    .l-page-body {}

    .l-content {}
  }
}
```

### Do Not Use a `div`, `span`, or Icon as a Button

Beginners often add `cursor: pointer` to a `div` or `span` and treat it as a button because the pointer cursor appears. This is incorrect: buttons and links must use an `a` or `button` element. Unless there is no other choice but to simulate a click target, always use the appropriate element.

Bad:

Use an icon as a button and bind JavaScript to it.

```html
<div>
    <span class="far fa-star" data-task="favorite" style="cursor: pointer"></span>
</div>
```

Good:

Wrap the icon in an `a` or `button`; the JavaScript behavior should be triggered by the `a` or `button`.

```html
<a href="javascript://" data-task="favorite">
    <span class="far fa-star"></span>
</a>
<button type="button" data-task="favorite">
    <span class="far fa-star"></span>
</button>
```

### `label` Must Be Able to Activate Its `input`

A `label` should have a `for` attribute that matches an `input`'s `id`. This lets users focus the input by clicking the label.

```html
<div class="form-group">
    <label for="input-name">Name</label>
    <input id="input-name" type="text" name="name" value="" />
</div>
```

### Avoid Classes on Article Content Elements

For blog posts, news articles, and static pages such as About Us or privacy policy pages, if the content is a plain article, style elements such as `p`, `ul`, `ol`, and `img` with CSS rather than adding classes to the prose elements themselves. This keeps the article content easy to replace later.

Bad: adding many classes to the elements in an article.

```html
<div class="article-content">
    <p class="article-paragraph">...</p>
    <h2 class="mb-4">Title</h2>
    <ol class="detail-list">
      <li class="detail-list__item pl-2">...</li>
    </ol>
</div>
```

Good: use CSS to style the article content elements.

```html
<div class="article-content">
    <p>...</p>
    <h2>Title</h2>
    <ol>
      <li>...</li>
    </ol>
</div>
```

```scss
.article-content {
  p {
    margin: // ...;
  }

  h1, h2, h3, h4, h5, h6 {
    // ...
  }

  ol, ul {
    li {
      padding-left: ...;
    }
  }
}
```

## Common CSS Styling Mistakes

### Do Not Style Basic Elements Directly

Bad:

Styling `a > i` or `a > span` directly affects icons across the entire site. It makes future development difficult because developers cannot tell where the styles are being used or safely change them.

This approach is like an oracle: future engineers will have no way to fix it. Do not write CSS this way.

```scss
a {
  color: $link-color;

  i {
    color: $gray-500;
  }

  span {
    opacity: .5;
  }
}
```

Good:

For the link's own styles, modify the Bootstrap variables directly. Add classes to the `i` and `span` elements according to the needs of each page.

```scss
a {
  i.spinner-icon {
    // ...
  }
}

// OR

.l-main-nav .nav-link {
  i {
    // ...
  }
}
```

### Do Not Reimplement All Existing Bootstrap Styles in CSS

Bad: extensively overriding Bootstrap's existing styles.

```scss
.btn {
  border-radius: 12px;
}

.btn-primary {
  background-color: $orange;
  --bs-color: white;
  &:hover {
    background-color: darken($orange, 5%);
  }
}

.btn-dark {
  border: none;
  border-radius: 2px;
  padding: 20px;
  opacity: 0.2;
  background: $dark;
  color: white;
  transition: all .3s ease-in-out;
  &.active {
    opacity: 1;
    background: $primary;
    box-shadow: 0 12px 16px rgba(59, 88, 24, 0.25);
  }
  &:hover {
    opacity: 1;
  }
  @media (max-width: 426px) {
    padding: 16px 12px;
  }
}

.card {
  border-radius: 12px;
  padding: 20px;
}
```

Good: adjust styles with variables and override only exceptional styles.

```scss
// Define the button's background and color in _variables.scss.
.btn-dark {
  transition: all .3s ease-in-out; // Write CSS manually only for styles Bootstrap cannot configure.
  &:hover {
    opacity: 1;
  }
}
```

```scss
// _variables.scss

$border-radius: 12px;

$primary: $orange;
$dark: $gray-900;

$input-btn-padding-y: 20px;

$card-spacer-x: 20px;
$card-spacer-y: 20px;
```

### Do Not Duplicate Reusable Styles

Bad:

The same styles are repeated on every page by copying and pasting.

```scss
// Lesson page
.c-lesson-card {
  border: 1px dashed rgba(0,0,0,.125);
  border-radius: 0.25rem;
  box-shadow: 0 5px 20px rgb(0 0 0 / 7%);
  padding: 15px;
}

// Article page
.c-article-card {
  border: 1px solid rgba(0,0,0,.125);
  border-radius: 0.25rem;
  box-shadow: 0 5px 20px rgb(0 0 0 / 7%);
  padding: 12px;
}

// Teacher page
.c-teacher-card {
  border: 1px solid rgba(0,0,0,.125);
  border-radius: 20px;
  box-shadow: 0 5px 20px rgb(0 0 0 / 7%);
  padding: 15px;
}
```

Good:

Create a shared class, then let each component change only what it needs.

```scss
// Global _card.scss
.c-std-card {
  border: 1px solid rgba(0,0,0,.125);
  border-radius: 0.25rem;
  box-shadow: 0 5px 20px rgb(0 0 0 / 7%);
  padding: 15px;
}

// Lesson page
.c-lesson-card {
  border: 1px dashed rgba(0,0,0,.125);
}

// Article page
.c-article-card {
  padding: 12px;
}

// Teacher page
.c-teacher-card {
  border-radius: 20px;
}
```

## Common Bootstrap Mistakes

### Do Not Add a Large Number of Variables to `theme-colors`

Bad:

Putting every color into `theme-colors` causes the colors to be copied into every component, making the compiled CSS excessively large.

```scss
$theme-colors: map-merge($theme-colors, (
  'primary-900': $primary-900,
  'primary-700': $primary-700,
  'primary-500': $primary-500,
  ...

  'category-purple': $category-purple,
  'category-orange': $category-orange,
  'category-green': $category-green,
  ...

  'category-purple-light': $category-purple-light,
  'category-orange-light': $category-orange-light,
  'category-green-light': $category-green-light,
  ...
```

Good:

Add only a few necessary, commonly used colors.

```scss
$theme-colors: map-merge($theme-colors, (
  'orange': $orange-500,
  'primary-light': $primary-300
  'primary-dark': $primary-900,
  ...
```

Other colors can go into `$colors`, which generates CSS variables for use.

```scss
$colors: map-merge($colors, (
  'primary-900': $primary-900,
  'primary-700': $primary-700,
  'primary-500': $primary-500,
  ...

  'category-purple': $category-purple,
  'category-orange': $category-orange,
  'category-green': $category-green,
  ...

  'category-purple-light': $category-purple-light,
  'category-orange-light': $category-orange-light,
  'category-green-light': $category-green-light,
  ...
  )
)

// ...

.category-folder {
  background: var(--bs-category-purple)
}
```

### Do Not Directly Modify Built-in Bootstrap Classes for Non-shared Styles

Bad:

Do not put styles specific to a particular section directly on a built-in standard class; this causes global style leakage.

```
.mb-lg-3 {
  color: red;
  border: 1px solid blue;
}
```

Good:

Give the section-specific styles their own class.

```
.c-tag-badge {
  color: red;
  border: 1px solid blue;
}
```

Only styles shared by all components should go on a Bootstrap class, for example:

```scss
.btn {
  font-family: ...;
  border-bottom: ...;
  box-shadow: ...;
}
```

### Do Not Put `col` on the Component Itself

`row` and `col-*` add extra padding, which can break your existing styles. Write components or cards independently; do not combine them with `col`. The `div` used as a column should have only the responsibility of arranging its own layout.

Bad: `col` and `card` are on the same element.

```
<div class="row">
    <div class="col-4 card">
        <div class="card-body"></div>
    </div>
    <div class="col-4 card">
        <div class="card-body"></div>
    </div>
</div>
```

Good: keep them separate.

```
<div class="row">
    <div class="col-4">
        <div class="card">
            <div class="card-body"></div>
        </div>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-body"></div>
        </div>
    </div>
</div>
```

### A Full-width `div` Does Not Need `col-12`

For a full-width `div`, there is no need to add `row` and `col` just for the sake of it.

Bad:

```
<div class="row">
    <div class="col-12">
        ...
    </div>
</div>
```

Good:

Just use a `div`.

```
<div>
    ...
</div>
```

### Do Not Rebuild an Entirely New Button Type

Bad:

When creating an extra-large or extra-small button, many people rewrite all of its styles from scratch and use inconsistent names. (This guidance applies to all components.)

```scss
.btn-custom-big {
  // Bad: hardcoded width and height
  width: 200px;
  height: 60px;

  // Bad: using flex to center the text because the dimensions are hardcoded, or it would be off-center
  display: flex;
  align-items: center;
  justify-content: conter;

  // Bad: recreating all styles manually
  background: $primary;
  color: white;
  border-radius: 15px;
  border: none;
  &:hover {
   background: #123456;
  }
}
```

Good:

To add a large or small button, extend the existing `btn` styles and control its size with the corresponding padding.

```scss
// Or btn-hero
.btn-xl {
  padding: 1.75rem 1.25rem;
}

.btn-xs {
  padding: .5rem .25rem;
}
```

To add a button with a different color or a special shape, make good use of Bootstrap's built-in mixins.

```scss
.btn-special {
  @include button-variant(#581493);
}
```

Exception:

For a special-purpose button with a unique design that is used only once or twice, or for a one-off style on a page, it is fine to hardcode the styles directly.

```scss
.btn-contact-cta {
  --bs-btn-bg: white;
  --bs-btn-color: var(--bs-primary);
}
```

### Do Not Heavily Change the HTML Structure of Form Inputs (or Any Component)

(This guideline applies to all components.)

Bad:

```html
// Bootstrap's original styles
<div class="form-group mb-4">
  <label for="..." class="form-label">Email</label>
  <input id="..." type="email" class="form-control">
</div>

// Some developers heavily change the structure
<div class="custom-input">
  <label for="..." class="custom-input__label">Email</label>
  <input id="..." type="email" class="custom-input__control">
</div>
```

Good:

As a general rule, preserve the original Bootstrap HTML structure as much as possible.

```html
// Bootstrap's original styles
<div class="form-group mb-4">
  <label for="..." class="form-label">Email</label>
  <input id="..." type="email" class="form-control">
</div>

// A custom design for an input is allowed
<div class="input-password mb-4">
  <label for="..." class="form-label">Email</label>
  <div class="input-group">
    <input id="..." type="password" class="form-control">
    <span class="far fa-eye input-password-toggle"></span>
  </div>
</div>
```

For a form with special styles, there are two approaches.

One is to add a class for customization:

```html
<input id="..." type="text" class="form-control std-input">
<select id="..." type="text" class="form-select std-input">

// CSS
.form-control.std-input {
  //
}

.form-select.std-input {
  //
}
```

The other is to wrap the form in a specific class:

```html
<form class="form-std">
  <input id="..." type="text" class="form-control">
  <input id="..." type="text" class="form-control">
  <input id="..." type="text" class="form-control">
</form>
```

This lets you maintain both the basic form styles and the custom form styles.

### Avoid Using Too Many `me-*` Classes for Spacing

Bad:

Spacing is set manually everywhere, and the final item is often forgotten.

```
<div class="d-flex items">
    <div class="item me-3">
    <div class="item me-3">
    <div class="item me-3">
    <div class="item">
</div>
```

Good:

Use flex `gap` to set the spacing.

```
<div class="d-flex items gap-3">
    <div class="item">
    <div class="item">
    <div class="item">
    <div class="item">
</div>
```

### Do Not Forget Vertical Spacing Between Sections

When responsive layouts or rows wrap, the items can become crowded if vertical spacing is forgotten. Use the `gap` property here as well.

For a row, add `gy-*` to create vertical spacing between cards on multiple rows:

```
<div class="row gy-4">
```

For a regular flex layout, use `gap-*` to set vertical spacing as well.

The example below has no `gap`; spacing is controlled manually, so it is easy to forget to account for the vertical spacing too.

After switching to `d-flex flex-wrap gap-2`, spacing remains consistent in both directions, and there is no extra space before the first item or after the last.

## Common BEM Naming Mistakes

### Do Not Use the Same Block for an Entire Page or Large Section

Bad:

The entire page uses `home`, which defeats the purpose of splitting the page into blocks.

```html
<div class="home container">
    <div class="home__section1">
        <div class="home__sidebar">
            <div class="home__latest-articles">
            </div>
        </div>
        <div class="home__body">
            <div class="home__news-item-list">
                <div class="home__news-item">
                    <img class="home__news-item-image" src="...">
                    <div class="home__news-item-text">...</div>
                </div>
                <div class="home__news-item">...</div>
                <div class="home__news-item">...</div>
            </div>
        </div>
    </div>
</div>
```

Good:

Distinguish blocks and elements according to their purpose and section. Start a new block for `news-list` and `news-item` instead of naming everything `news__`; otherwise, it will be difficult to copy and reuse elsewhere.

```html
<div class="home-page container">
    <div class="news"> <-- Block
        <header class="news__header">
            <h1>Title</h1>
        </header>
        <div class="news__sidebar">
        </div>
        <div class="news-list"> <-- Block
            <div class="news-item"> <-- Block
                <img class="news-item__img" src="..." alt="...">
                <div class="news-item__text">...</div>
            </div>
            <div class="news-item">
                <img class="news-item__img" src="..." alt="...">
                <div class="news-item__text">...</div>
            </div>
            <div class="news-item">
                <img class="news-item__img" src="..." alt="...">
                <div class="news-item__text">...</div>
            </div>
        </div>
    </div>
</div>
```

Bad: likewise, do not make every section the same block. For example, with `l-x-sidebar`, do not make everything below it an element. Elements cannot extend independently or be reused by others.

```scss
.l-x-sidebar {
  &__title {}

  &__menu {}

  &__notice {}
}
```

Good: only items that depend on the block should be elements.

```scss
.l-x-sidebar {
  // These elements cannot be removed independently.
  &__title {}
  &__icon {}
  &__overlay {}

  // This menu is a new block with its own elements.
  .l-x-sidebar-menu {
    &__header {}

    // Do not extend into a loop; each menu item is its own block.
    .c-menu-item {}
  }

  .l-x-sidebar-notice {} // <-- This notice is also a new block.
}
```

### Do Not Let a Block Extend into a Loop

This makes it difficult to restructure a page.

Bad:

```html
<div class="l-lesson-list">
    @foreach($leesons as $lesson)
    <div class"l-lesson-list__item"> <-- Do not extend into the loop.
        <h3 class="l-lesson-list__title">{{ $lesson->getTitle() }}</h3>
        ...
    </div>
    @endforeach
</div>
```

Good:

```html
<div class="l-lesson-list">
    @foreach($leesons as $lesson)
    <div class"c-lesson-item"> <-- Start a new block inside the loop.
        <h3 class="c-lesson-item__title">{{ $lesson->getTitle() }}</h3>
        ...
    </div>
    @endforeach
</div>
```

### Do Not Use an Element Across Blocks

Do not let the hierarchies of two blocks overlap.

Bad:

```
<div class="main-section">
    <header class="header">
        <div class="main-section__title"> <-- The block hierarchies overlap.
            <a class="header__link" href="...">
            </a>
        </div>
    </header>
</div>
```

Good:

```
<div class="main-section">
    <header class="header">
        <div class="header__title">
            <a class="header__link" href="...">
            </a>
        </div>
    </header>
</div>
```

### An Element Must Have a Block as Its Parent

Do not create an element without a block.

Bad:

```
<div class="main-section">
    <header class="header__wrapper">
        <div class="header__title">
            <a class="header__link" href="...">
            </a>
        </div>
    </header>
</div>
```

Good:

```
<div class="main-section">
    <header class="header">
        <div class="header__inner">
            <a class="header__link" href="...">
            </a>
        </div>
    </header>
</div>
```

### Avoid Multiple Levels of Elements

Do not use more than one `__` to create multiple levels.

Bad:

```
<div class="main-section">
    <header class="header">
        <div class="header__title">
            <a class="header__title__link" href="...">
            </a>
        </div>
    </header>
</div>
```

Good:

Make them two separate elements instead.

```
<div class="main-section">
    <header class="header">
        <div class="header__title">
            <a class="header__link" href="...">
            </a>
        </div>
    </header>
</div>
```

Or start a new block instead.

```html
<div class="main-section">
    <header class="header">
        <div class="header__title">
            <a class="header-link" href="...">
            </a>
        </div>
    </header>
</div>
```
