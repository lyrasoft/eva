# Bootstrap 5 / 6 compatibility in `views/`

Templates carry both BS5 and BS6 responsive classes, e.g. `col-lg-5 lg:col-5`. BS6 uses the `bp:class` prefix instead of the `class-bp` infix. In HTML use the unescaped colon. Reference: https://getbootstrap.com/llms.txt and https://getbootstrap.com/docs/6.0/guides/migration/

## Dual-class rule

- Keep the BS5 class and append the BS6 prefix class: `d-none d-md-block md:d-block`, `navbar-expand-lg lg:navbar-expand`, `mb-lg-0 lg:mb-0`.
- BS6 breakpoints: `lg` is 1024px (was 992px), `xl` is 1280px, `xxl` is renamed `2xl`.

## Not shareable (needs separate markup)

### Navbar collapse → Drawer

- Files: `admin/global/layout/header.blade.php`, `admin/global/layout/toolbar.blade.php`, `global/header.blade.php`
- BS5: toggled with `data-bs-toggle="collapse"` and `.collapse.navbar-collapse`
- Admin: keep the BS5 Collapse markup; the `bs6-adapter` (`vendor/windwalker/unicorn/assets/scss/bootstrap/bs6-adapter.scss`) re-adds `.navbar-collapse`, `.navbar-expand-*` and `.navbar-toggler`, since BS6 Collapse still exists. The old `_navbar-compat.scss` shim is obsolete
- BS6 native: `data-bs-toggle="drawer"`; the collapsible region is `<dialog class="drawer">` with `.drawer-header` / `.drawer-body`

### `.navbar-dark`

- Files: same as above
- BS5: `.navbar-dark`
- BS6: removed; add `data-bs-theme="dark"` to `.navbar` with a background utility (`.bg-1`, or keep `.bg-dark`)
- Admin: the adapter also provides `.navbar-dark` (white text tokens), so `data-bs-theme` is not required
- Shared: keep `navbar-dark bg-dark` and add `data-bs-theme="dark"` (supported by BS 5.3+); applied in both `header.blade.php` files

### Dropdown → Menu

- Files: `global/header.blade.php`
- BS5: `data-bs-toggle="dropdown"`, `.dropdown`, `.dropdown-menu`, `.dropdown-item`
- BS6: `data-bs-toggle="menu"`, `.menu-*` classes

### Modal → Dialog

- Files: `admin/global/widget/batch.blade.php`
- BS5: `.modal`, `.modal-dialog`, `.modal-lg`, `.modal-*`
- BS6: `.dialog-lg`, `data-bs-toggle="dialog"`, `data-bs-dismiss="dialog"`

### Dismissible alert

- Files: `layout/messages/bs5-messages.blade.php`
- BS5: `.alert-dismissible`, `.fade show`
- BS6: `.alert-dismissible` removed (put `.btn-close` directly in the alert); `.fade` no longer needed. Leaving them is harmless

## Pre-existing issues (version-independent)

- `admin/global/widget/batch.blade.php`: `.close` and `data-dismiss` are BS4 syntax; use `.btn-close` and `data-bs-dismiss`. `.btn-default` does not exist in BS5.
- `admin/global/layout/sidemenu.blade.php`: `nav-stacked` is BS3 and has no effect.
- `layout/pagination/basic-pagination.blade.php`: `sr-only` appears only in comments (BS5 is `visually-hidden`).

## Other BS6 notes

- Navbar-expand, card-group and horizontal list-group variants use container queries in BS6; they need a query container (e.g. `.contains-inline`) on a parent.
- `.btn-close` color follows `data-bs-theme`; `.btn-close-white` is removed.

- The adapter build (`plugins/bs6-adapter-only.ts`) rewrites CSS variables to `--bs-*`, because the CDN BS6 dist is prefixed while the SCSS source is not.

## unicorn `bootstrap6` theme is BS6-only

- `vendor/windwalker/unicorn/views/ui/bootstrap6/` uses native BS6 classes and does not rely on `bs6-adapter`.
- Dropdowns use `data-bs-toggle="menu"` with `.menu` / `.menu-item`; modals use `<dialog class="dialog">` (opened via `showModal()`, closed via `this.closest('dialog').close()`); checkboxes use `<input class="check">`; buttons use `btn-solid|btn-outline theme-*`.
- Floating labels must render the label after the input is NOT allowed: the label goes before the input.
- The BS6 JS bundle is loaded in `AdminMiddleware`.
