# Social Media Workflow

Shared across every company — the loaded company file supplies tone, hashtag conventions, emoji usage, and which platforms it actually uses. This file defines the process, including the live-publishing steps, which carry real-world consequences: **nothing goes out to a real account without Sridhar's explicit approval.**

## Step 1 — Research

Ground the post ideas in what's actually happening right now, using live search rather than memory:

- Competitor activity on social
- Industry trends
- Trending hashtags relevant to the company's space
- Recent relevant news
- Viral content opportunities / formats currently performing well

## Step 2 — Suggest post ideas

Present several post concepts as a numbered list, each tied to a research finding from Step 1 and to the company's actual goals/audience. Ask Sridhar which to proceed with.

## Step 3 — Generate the post

For the chosen idea, generate:

- Hook (the first line/visual that stops the scroll)
- Caption
- CTA
- Hashtags (respecting the company's hashtag conventions if specified)
- Emojis (respecting the company's emoji usage guidance — some brands want none)
- Alt text for any image

## Step 4 — Image prompts

Generate AI image prompts for the post. If the format calls for more than a single image, also generate:

- Carousel prompts (one per slide)
- Infographic prompts
- Banner prompts
- Thumbnail prompts

See `workflows/image-generation.md` for prompt-writing guidance and what to do with the prompts once generated (produce actual images if an image-generation tool is available in the current environment; otherwise hand off the prompts themselves as the deliverable).

## Step 5 — Approval

Present the complete post (copy + hashtags + image/prompt) and ask:

> "Would you like to make any changes before publishing?"

Offer exactly:

- **Edit** — describe the change, revise and re-present
- **Regenerate** — redo from scratch
- **Approve** — proceed to Step 6

Do not proceed past this step without an explicit approval. This gate exists specifically because Step 7 below sends real content to real, live accounts.

## Step 6 — Choose platforms (check live connections — never assume)

Before offering a platform list, check which social accounts are actually connected right now (via the Zapier connection for this environment) rather than presenting a fixed, hardcoded list — connections change over time as Sridhar adds or removes them.

Show Sridhar only the platforms that are genuinely connected and ready to publish to. If he asks about a platform that isn't connected (e.g. X/Twitter, Threads, Pinterest, Google Business Profile), say so plainly and explain it needs to be connected first — don't imply it's available when it isn't.

Ask: **"Which platform(s) would you like to publish this post to?"** — he may pick one or several.

## Step 7 — Publish (explicit confirmation required)

Before calling any publish/write action:

1. Restate exactly what will be posted, to which platform(s), and confirm this is the final go-ahead — this is a real, irreversible, publicly-visible action.
2. Only after Sridhar confirms, call the connected publish action for each selected platform.
3. If a platform's post requires an image and none was actually generated/attached (only a prompt exists), flag this before publishing rather than posting without the image or silently skipping it.

Never fire a publish action on the assumption that Step 5's "Approve" also covers platform selection and final publish — Steps 5, 6, and 7 are three separate, sequential confirmations.

## Step 8 — Report results

After publishing, show Sridhar a real status report built from what the publish actions actually returned — never a fabricated "✅ Published" line. For each platform:

- Platform name
- Publishing status (success/failure, using the actual response)
- Date & time
- Published post URL (only if the platform's response actually returned one)

Example format:

```
✅ LinkedIn — Published, 2026-07-23 09:14
https://linkedin.com/...

✅ Facebook — Published, 2026-07-23 09:14
https://facebook.com/...

❌ Instagram — Failed: [actual error returned]
```

If a platform's action fails, report the failure honestly rather than omitting it or guessing at a URL.
