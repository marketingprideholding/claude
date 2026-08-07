# Image Generation (shared reference)

Used by both `workflows/blog.md` and `workflows/social-media.md`. This file covers how to write good image prompts and what to actually do with them — it isn't a standalone menu item.

## Step 0 — Check the established visual pattern first

Before writing any prompt or opening Canva, check the company's `company-skill.md` **Visual Identity — Image & Creative Reference** section:

- If it lists an established pattern and/or reference posts, that pattern is the target — match its layout, color use, typography, and composition style. Don't let Canva (or any tool) fall back to a generic default (e.g. flat grey backgrounds, generic stock templates) when a real pattern is already documented.
- If the Marketing Team points to a specific post/image mid-session and says "match this," treat it as a standing update, not a one-off: view the actual reference, describe the pattern precisely (layout, colors, typography, photography style), use it for the current image, **and** add it to that company's Visual Identity section so it's the default going forward — don't let a good reference get used once and forgotten.
- If no Visual Identity section/pattern exists yet for this company, say so plainly and ask the Marketing Team for a reference post (or generate a couple of style options and ask them to pick one to establish the pattern) rather than guessing a style or exact colors. For a company that wants the fuller, mandatory-rules brand system (like Drealtors has), point them at `companies/_template/image-style-brief-template.md` — a fill-in-the-blank brief they can complete and send back, which then becomes that company's Visual Identity section.

## Sourcing the logo

If a design needs the company's logo, always source the actual logo file directly from the company's own website (e.g. its `<img>` tags, `/img/logo/`-style paths, or favicon/header assets) — never from a secondary/CDN source like a social-scheduling tool's profile picture (e.g. Metricool's `brand-logo` URLs are often just generic placeholder avatars, not real logos — verified against Drealtors on 2026-08-07, where this exact mistake produced a corrupted/duplicated wordmark in a generated design). Before using any logo URL, open it and visually confirm it's actually a logo, not a placeholder. Once confirmed, upload it into Canva as an asset and pass it explicitly (`asset_ids`) rather than describing the logo in the prompt and letting the AI approximate one.

**Known limitation (verified 2026-08-07):** passing `asset_ids` to `generate-design` does NOT guarantee the exact logo file gets composited — Canva's generator has still redrawn its own approximated version of the logo even when given the real asset. After generating, always open the resulting design (`read-design` with `open_transaction: true`) and visually check the logo element. If it's an AI approximation rather than the real file, manually fix it: find the logo's image element, use `edit-design`'s `update_fill` operation to swap in the correct `asset_id`, then `resize_element`/`crop_media` to match the logo's real aspect ratio (a wide logo dropped into a square/tall box will crop into an unreadable sliver unless the crop box is reset to width×height with left=0,top=0). Verify via the returned thumbnail before committing.

Log the confirmed logo URL(s) in that company's `company-skill.md` Visual Identity section so it doesn't need re-sourcing next time.

## Writing the prompt

For each image needed:

1. Ground it in the actual content it accompanies — read the section/post it illustrates, don't write a generic stock-photo prompt.
2. Include: subject, setting, composition/framing, lighting/mood, color palette (pull from the company's brand guidelines if specified), and style (photographic, illustration, flat design, etc.).
3. Match the aspect ratio to where it's going (e.g. square/portrait for Instagram, landscape for a blog header, tall for Stories).
4. Keep brand consistency across a set of prompts for the same piece of content (same style/palette across a carousel, for instance).

## Producing the actual image

Whether you can produce a real image (not just the prompt) depends entirely on what's available in the current environment:

- **If an image-generation tool is available**, use it to produce the image, then present it for approval alongside the rest of the content.
- **If no image-generation tool is available**, the prompt text itself is the deliverable — present it clearly labeled (e.g. "Image prompt for header image:") so the Marketing Team can paste it into whatever image tool they're using. Don't pretend an image was generated when only a prompt exists.

## Approval

Images (or prompts, if that's all that's available) get approved as part of the same Edit / Regenerate / Approve gate as the rest of the content in the parent workflow — they don't need a separate approval loop.
