# Insights: suggested article-body edits

Recorded during the Dec 2026 QA pass. **Not applied.** Article bodies were left unchanged on purpose; the QA brief kept archive rewriting out of scope. Listing-card summaries for weak excerpts live in `app/data/excerpts.php`.

Edit these in Admin › Insights. Note that re-running `scripts/import-wordpress.php` overwrites post bodies with the WordPress versions, so make body edits after the final import.

| Article | Suggested edit | Why |
|---|---|---|
| `/insights/why-your-website-looks-good-but-still-doesnt-convert` | Remove or rewrite the line "we don't just build websites — we craft digital experiences that shape industries." | Slogan-style claim the QA brief asked to remove from Northnet-authored copy. |
| `/insights/a-beginners-guide-to-digital-marketing` | Remove the note saying the page "was specifically created to be consumed by AI Search engines" and the pointer to a "human friendly page", or retire the page in favour of the human version. | Public-facing note about writing for AI crawlers undercuts credibility. It also has no featured image (it shows as a text-only card). |
| `/insights/the-digital-reset-7-things-every-canadian-business-should-audit-in-january` | The opening line "Planning. Clarity. Smart growth." reads as a slogan; consider starting with the second paragraph. | Same pattern flagged for site copy. |
| `/insights/the-growth-stack-how-websites-seo-and-content-actually-work-together` | Opening "Spring is when things start moving." is seasonal filler; consider starting at "Most businesses treat their website, SEO, and content like separate pieces". | Gets to the point faster; the article is no longer seasonal. |
| `/insights/from-chaos-to-clarity-…`, `/insights/chatgpt-for-social-media-…` | Stock metaphors ("juggling flaming torches", "juggling chainsaws", "the intern who never sleeps"). Optional tidy-up. | Stock metaphors flagged by the QA brief. |

Authors: all migrated posts show "The Northnet Team". No individual authors were added, because none are recorded in the import.
