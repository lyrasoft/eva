# Image Export and Handling

## Images downloaded from Figma

- Export images in a suitable format for their intended use:
  - Abstract illustrations and geometric shapes: PNG or SVG.
  - Large banners, photos, and realistic illustrations: JPG or WebP.
  - Prefer WebP when supported by the target environment; look for a suitable conversion tool.
- If the user does not have a WebP conversion tool, suggest installing one:
  - macOS: `brew install webp`
  - Windows: <https://developers.google.com/speed/webp/docs/precompiled?hl=en>
- Use appropriate image dimensions:
  - Banner and background images usually do not need to exceed 1920px in width.
  - Export images to match their rendered size in the design; do not use oversized images in small elements.
  - If an image's aspect ratio does not match its HTML element, use `cover` sizing to avoid distortion.
