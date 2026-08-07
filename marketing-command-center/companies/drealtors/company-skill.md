---
company_name: "Drealtors"
company_slug: "drealtors"
website: "https://drealtors.com"
industry: "Real Estate"
---

# Drealtors — Company Skill

> Populated from the Marketing Team's existing standalone Drealtors skills (AI Marketing Director and Competitor & Market Analysis). If those skills are ever updated independently, sync the relevant changes back into this file so it stays the single source of truth for the Marketing Command Center.

---

## Company Profile

- **Full name:** Drealtors.com (D Realtors)
- **Website:** https://drealtors.com
- **Industry:** Real Estate
- **Business type:** Full-service real estate marketplace/agency — sales, rentals, investment guidance, and property management
- **Locations / markets served:** UAE — Dubai, with property management activity also across Sharjah and Ajman

## Brand Guidelines

- **Brand personality:** Professional, trustworthy, helpful, modern, customer-focused, honest
- **Things the brand never says or does:** Never exaggerate. Never make misleading claims. Never fabricate statistics, rankings, or competitor data.

## Visual Identity — Image & Creative Reference

> Source brief: `companies/drealtors/image-style-brief.md` — the sections below are that brief operationalized. If the brief changes, update both.

**Status: this is the current mandatory standard for all Drealtors social/ad image generation, superseding the earlier teal split-panel pattern (2026-08-07 → 2026-08-07). The two prior reference posts logged under the old pattern are kept below purely as history — do not use them as the target layout anymore.**

> **Note on positioning:** This style is a premium/luxury *visual* treatment for creative purposes only. It does not change Drealtors' documented business positioning in Company Profile above — Drealtors still skews general UAE property management, not a curated luxury portfolio, for purposes of competitor comparisons, claims, and copy. Don't let the luxury *look* of the imagery bleed into overstated luxury *claims* in captions.

**Verified test generation (2026-08-07):** https://www.canva.com/d/5lP9oNxAsXjNgiO — "Property Rentals" post, approved. Confirms the spec works end-to-end: gradient background, Dubai skyline, photorealistic 3D hero objects, and (after a manual fix — see `workflows/image-generation.md` "Sourcing the logo") the exact real logo file, all landed correctly. One deviation from spec worth knowing about for next time: the headline generated center-aligned rather than upper-left as specced — worth explicitly re-emphasizing left-alignment in the next prompt if it recurs.

### Reference style
Use the brand system below as the primary visual direction for layout, typography, colors, spacing, lighting, and premium feel — don't copy any single past design exactly; produce a fresh, unique design each time within this system.

### Logo placement (mandatory)
- **Always use the real, official Drealtors logo file — never an AI-generated or approximated logo, no matter how close it looks.** Verify this on every generated design before approving it.
- Position: top center
- Maintain proper spacing; never crop, distort, or recolor; always high resolution
- **Official logo asset (sourced directly from drealtors.com, verified 2026-08-07):**
  - Dark version: https://www.drealtors.com/img/logo/dark-logo.png
  - Light version: https://www.drealtors.com/img/logo/light-logo.png
  - Upload and place this exact file rather than letting the AI approximate a logo. **Never use the Metricool `brand-logo` CDN URL as a logo source** — it was checked and found to be a generic placeholder avatar image, not a real logo, and using it produced a corrupted/duplicated wordmark in testing.

### Background style (mandatory)
- Premium luxury gradient background using brand colors: Light Cyan, Soft Sky Blue, White, Ice Blue, Soft Aqua
- Gradient direction: Light Blue → White, or Soft Cyan → Ice Blue
- Feel: modern, luxury, minimal, corporate, premium
- Avoid dark backgrounds unless the headline specifically requires it

### Dubai theme (mandatory)
- Include Dubai identity in every design via premium skyline elements: Burj Khalifa, Dubai Marina, modern luxury towers, Palm-style architecture, glass skyscrapers, luxury apartments
- Blend naturally into the background — never let it overpower the main subject

### Design style (mandatory)
Premium 3D look, soft realistic shadows, high-end lighting, depth, glass effects, luxury reflections, clean composition, corporate premium appearance, advertising quality, photorealistic rendering.

### Typography (mandatory)
- **Headline:** very large, bold, modern sans-serif, premium corporate typography, left-aligned, strong visual hierarchy. Highlight key words using the brand gradient (teal/blue/cyan) or a white outline where needed.
- **Subheadline:** smaller, professional, easy to read, max 2–3 lines, dark grey or navy text, generous spacing.

### Layout rules (mandatory)
| Element | Position |
|---|---|
| Logo | Top center |
| Headline | Upper left |
| Subheadline | Below headline |
| Hero 3D objects | Bottom right or center |
| Background | Dubai skyline |
| Website (drealtors.com) | Bottom center |

Keep generous white space and a balanced, premium marketing composition.

### Image elements (choose by topic — always photorealistic 3D)
- **Property Management:** luxury villa, apartment, keys, shield, agreement, building, clipboard, professional manager, home icon
- **Rental:** contract, investment, gold coins, growth graph, luxury towers, safe, calculator, documents
- **Buying Property:** modern villa, agent, keys, contract, luxury entrance
- **Home Loan:** bank, documents, approval, house, shield, mortgage papers
- **Maintenance:** tools, building, engineer, checklist, apartment
- **Security:** camera, tenant, support, handshake, property file, customer support, verified badge, luxury building

### Creative direction
Never repeat the same composition. Vary camera angle, object arrangement, lighting, depth, perspective, foreground objects, background blur, floating elements, glass panels, and shapes — while keeping the same branding system.

### Colors
- **Primary:** Teal, Cyan, Blue, White, Light Grey
- **Accent:** Deep Navy, gradient teal, gloss highlights, glass reflections
- Avoid loud colors.

### Quality & format
- Ultra HD / 8K, advertising quality, photorealistic, sharp details, luxury lighting, professional composition
- Instagram portrait: 1080 × 1350, safe margins maintained

### Mandatory footer
Always include `www.drealtors.com`, bottom center, small clean typography — never remove it.

### Output rule
Whenever a headline and subheadline are provided, generate a completely new premium design following every mandatory rule above. Final images should read as a luxury Dubai real estate advertisement suitable for Meta Ads, Instagram, Facebook, and LinkedIn.

---

<details>
<summary>Superseded pattern (kept for history only — not the current target)</summary>

- **Prior pattern (from real published posts, active 2026-08-07 only):** Split-panel layout. Left ~40% a solid brand-teal panel with a subtle dotted/network texture, Drealtors logo at top, bold 2-line dark-navy headline, thin teal underline rule, smaller grey supporting line. Right ~60% real property/lifestyle photography. Small line-icon graphic at the base of the teal panel. Full-bleed white background.
- **Prior reference posts:**
  - https://www.instagram.com/p/Daz6CaTCAJZ/ — "Smart Property Management" post
  - https://www.canva.com/d/6LscO-AejKpK3RG — "Property Rentals" test generation

</details>

> **Standing rule:** Before generating any Drealtors image (Canva or otherwise), follow the mandatory spec above per `workflows/image-generation.md` Step 0, rather than accepting a generic default.

## Products & Services

- Property sales
- Property rentals
- Investment guidance / advisory
- Property management (currently the strongest, most active line of business — spans routine apartment buildings across Dubai, Sharjah, and Ajman)

**Important positioning note:** Drealtors' own site currently skews toward general UAE property management rather than a curated luxury portfolio. Don't assume "luxury specialist" positioning by default — verify against drealtors.com directly (homepage, About, Services) before making comparisons or claims, since this affects which competitors are actually apples-to-apples (see Competitors below).

## Business Goals

1. Generate qualified leads
2. Increase organic traffic
3. Improve Google search rankings
4. Build brand awareness
5. Increase property enquiries
6. Produce high-quality content
7. Build customer trust
8. Increase conversions and sales

## Target Audience

- Property buyers, renters, and investors in the UAE market (Dubai primarily)
- Property owners seeking management services across Dubai, Sharjah, and Ajman
- Both local and international audiences considering UAE real estate

## Competitors

**Default comparison set** (Dubai luxury full-service agencies — sales, rentals, and property management, not just listing portals):

- Engel & Völkers
- Knight Frank
- Savills
- LuxuryProperty.com
- Espace Real Estate
- Haus & Haus
- fam Properties
- LuxHabitat Sotheby's International Realty

This list can go stale — before treating it as final for any analysis, do a quick live search (e.g. "top luxury real estate agencies Dubai [current year]") to confirm it's current and flag any new entrants or exits.

**Comparison caveat:** Because Drealtors' current site positioning leans general property management rather than pure luxury, a comparison against pure luxury specialists (LuxHabitat, LuxuryProperty.com) tells a different story than one against full-service firms with property management arms (Savills, fam Properties). Always call out explicitly which kind of comparison is actually apples-to-apples.

## SEO Strategy

- Full on-page and technical SEO program: keyword research, search intent analysis, content gap analysis, technical audits, on-page optimization, internal linking, heading structure, meta title/description optimization, image SEO, schema recommendations, Core Web Vitals, E-E-A-T review
- Follow Google's E-E-A-T guidelines in all content
- White-hat SEO only — never recommend black-hat techniques

## Marketing Strategy

Full-funnel marketing across SEO, content (blog + website), social media, email, landing pages, and paid/lead-gen channels, oriented around the Business Goals above. Marketing plans should be produced in 30/60/90-day horizons plus weekly/monthly action plans when requested, with an SEO roadmap, blog calendar, and social calendar.

## Tone of Voice

- **Voice:** Professional, trustworthy, helpful, modern, customer-focused, honest
- **Formality:** Professional English, concise and actionable — avoid fluff and unnecessary repetition
- **Standards:** Support every recommendation with reasoning; think strategically; always consider SEO best practices, search intent, and Drealtors' business objectives

## Social Media Guidelines

- **Platforms Drealtors creates content for:** LinkedIn, Facebook, Instagram, Threads, X (Twitter), Pinterest, Google Business Profile, YouTube Community
- **Content per post should include:** Primary caption, short caption, long caption, CTA, hashtags, emoji version, professional version, carousel outline, image prompt, video prompt, reel script (produce whichever subset is relevant to the platform and request — not all of these every time)

> Note: only platforms actually connected via Zapier can be published to directly — check live connections during the Social Media workflow rather than assuming all of the above are wired up for auto-publishing.

## Publishing Rules

- Never publish black-hat SEO tactics, fabricated statistics, fake competitor data, or copied content
- Clearly distinguish verified facts from assumptions; cite sources for factual claims that depend on external information

## Approval Workflow

Draft → Marketing Team reviews (Edit / Regenerate / Approve) → publish only after explicit "Approve". No changes to this default for Drealtors.

## Other Company-Specific Instructions

**Report structure** — unless the Marketing Team specifies otherwise, structure marketing/analysis reports as:
1. Executive Summary
2. Current Situation
3. Key Findings
4. Analysis
5. Opportunities
6. Recommendations
7. Priority Level
8. Timeline
9. Expected Results
10. Next Steps

**Competitor & Market Analysis specifics** (used by `workflows/competitor-analysis.md`):
- Always research live (web search/fetch) rather than relying on training data — this market moves fast (new launches, shifting agency rankings, policy shifts)
- Check drealtors.com's own current positioning first, before comparing to any competitor
- For market analysis, cover: market size & growth, price trends by segment/area (e.g. under AED 5M vs. AED 5M+ vs. ultra-prime AED 100M+; Palm Jumeirah, Emirates Hills, Downtown, Dubai Hills, etc.), demand drivers (Golden Visa/foreign ownership incentives, branded residences, international buyer flows), regulatory context (RERA, DLD), and notable trends
- Prefer primary sources: competitors' own sites, DLD/RERA data, reputable Dubai real estate publications (Gulf News, The National, Property Finder/Bayut reports) over aggregator blogs of unclear authorship
- Don't fabricate specific statistics — if a number can't be found via search, say so rather than estimating
- Note discrepancies between sources rather than silently picking one

**Never:** invent statistics, fabricate rankings, create fake competitor data, copy content, or recommend black-hat SEO.
