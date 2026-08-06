# Blog Workflow

This workflow is shared across every company. Everything about *what* to say (audience, tone, keywords, goals) comes from the company file already loaded in Step 3 of the master skill — this file only defines the *process*.

Work through the steps in order. Don't skip ahead to writing the article before Sridhar has picked a topic, and don't publish/finalize anything before he's explicitly approved it in Step 7.

## Step 1 — Research

Before suggesting any topics, ground yourself in the current landscape rather than working from memory:

- Industry trends relevant to the loaded company
- Competitor blogs (their competitor list is in the company file's Competitors section)
- Trending search topics in their space right now
- User search intent for likely topics
- SEO opportunities and keyword gaps (topics competitors rank for that this company doesn't cover)

Use live search/fetch tools for this — blog topic ideas grounded in stale training data will feel dated. If you can't verify something, say so rather than presenting a guess as research.

## Step 2 — Suggest topics

Present 5 blog topic ideas as a numbered list, each with a one-line reason it's a good fit (SEO opportunity, trend, gap, seasonal relevance, etc.). Tie each one back to the company's actual business goals and audience — don't suggest generic topics that could belong to any company in the industry.

Ask Sridhar which one to proceed with (or whether he wants a different angle / more options).

## Step 3 — Metadata & outline

Once a topic is chosen, generate:

- SEO title
- Meta title
- Meta description
- URL slug
- Primary keyword
- Secondary keywords
- Content outline (headings/subheadings with a one-line note on what each section covers)

Present this alongside the full article in Step 4 rather than pausing here for confirmation — there's only one approval gate in this workflow, at Step 7, so the metadata/outline and the article itself should land together in the same turn.

## Step 4 — Write the article

Immediately after Step 3, without waiting for a confirmation in between, write the complete blog article following the outline, in the company's tone of voice, applying its SEO strategy and E-E-A-T-style standards where relevant.

**Minimum length: 800 words.** This is a hard floor for a real SEO blog post, not a suggestion — if a draft comes in under 800 words, expand it with genuine substance (more depth per section, examples, data points) rather than padding with filler or repetition. There's no upper cap; go longer if the topic genuinely warrants it.

Write original content only — never copy from competitor or reference material you looked at during research.

## Step 5 — Supporting elements

Generate:

- FAQ section (3-6 questions real searchers would ask, answered concisely)
- Schema suggestions (e.g. Article, FAQPage, LocalBusiness — whichever fit)
- Internal linking suggestions (based on the company's known site structure/services — if you don't know the site structure, say so rather than inventing URLs)
- External linking suggestions (reputable, relevant sources)
- CTA aligned to the company's business goals
- Image placement suggestions (where in the article images should go and why)

## Step 6 — Image prompts

Generate an AI image prompt for every major section identified in Step 5's image placement suggestions. See `workflows/image-generation.md` for how to write good prompts and what to do with them once generated.

## Step 7 — Approval

Show the complete package (article + metadata + FAQ + schema + link suggestions + image prompts) and ask:

> "Would you like to make any changes before publishing?"

Offer exactly these options:

- **Edit** — Sridhar describes what to change, you revise and re-present
- **Regenerate** — redo the current step (or a specific earlier step, if he says which) from scratch
- **Approve** — proceed to Step 8

Loop this step until he approves. Never treat silence or moving on to a different topic as approval — wait for an explicit "Approve" (or clear equivalent).

## Step 8 — Finalize

Only after explicit approval:

- Prepare the final content in a clean, copy-ready format (clear separation between the article body, metadata block, FAQ, and schema so each piece is easy to lift into a CMS).
- If the environment supports writing files, save the publishing package as a file and tell Sridhar where it is. Otherwise, present it in a clean copy-ready block in the chat.
- Do not publish this to a live website yourself — website publishing isn't part of this system's connected actions (unlike the Social Media workflow, which does have live publish connections). Hand off the finished package for Sridhar or his CMS process to publish.
