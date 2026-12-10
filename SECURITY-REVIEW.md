# Security Review

**Review date:** 2026-12-10

**Scope:** `vendor/lyrasoft/banner`

## Findings

### HIGH — Stored cross-site scripting through banner links

- **Locations:** `vendor/lyrasoft/banner/src/Module/Admin/Banner/Form/EditForm.php:51-53`; `vendor/lyrasoft/banner/views/banner/banner-item.blade.php:63-68`
- **Confidence:** 9/10
- **Details:** The banner link is accepted as a generic text value and rendered as an anchor's `href` without restricting its URL scheme. A user able to create or edit banners can store a `javascript:` URL. When a visitor clicks that banner, the script can execute in the application's origin.
- **Recommendation:** Validate banner links server-side to allow only intended schemes (such as `http` and `https`), and enforce the same restriction before rendering the `href`.
