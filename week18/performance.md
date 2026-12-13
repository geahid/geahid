# Week 18 · Mobile performance and SEO

[Deployment checklist](../DEPLOY.md) · Local measurements, not TechXP results

The Week 16 account pages had no images or JavaScript. The Week 18 baseline therefore includes a new public portal home with an original campus illustration, a small brand mark and a keyboard helper. It was the heaviest page in the small synthetic rehearsal, not a benchmark of the unmodified Week 16 site or a large production account.

## Baseline and isolated changes

Lighthouse 12.8.2, Chromium 133, default simulated mobile throttling on the local home route, one fresh browser per run. Scores are out of 100. Small timing differences from single runs are noise, not statistically reliable improvements.

| Revision / change | Performance | Accessibility | Best practices | SEO | LCP (ms) | CLS | Transfer (bytes) | Δ bytes |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| `50bf925` baseline | 100 | 100 | 100 | 83 | 1,364 | 0 | 74,855 | — |
| `0e3ae7e` images | 100 | 100 | 100 | 83 | 1,054 | 0 | 19,650 | −55,205 |
| `37da314` defer | 100 | 100 | 100 | 83 | 1,053 | 0 | 19,656 | +6 |
| `e24d54b` compression | 100 | 100 | 100 | 83 | 1,057 | 0 | 18,292 | −1,364 |
| Final SEO pass | 100 | 100 | 100 | 100 | 1,054 | 0 | 18,436 | +144 |

### Five largest baseline requests

Separate Chrome DevTools Protocol Network capture, cache disabled, 390 × 844 mobile viewport, Slow 4G-style shaping (562.5 ms latency, 180,000 B/s down, 84,375 B/s up). Sorted by `Network.loadingFinished.encodedDataLength`. These are browser transfer sizes, including response overhead, not disk sizes.

| Rank | Request | Bytes | Diagnosis |
|---:|---|---:|---|
| 1 | `campus.png` | 70,514 | The 1,100 px hero occupied 94% of the transfer despite a maximum 550 px slot; resize and encode as WebP. |
| 2 | `style.css` | 1,893 | Shared responsive layout and form styling is small but compressible. |
| 3 | `/` | 1,559 | The document contains the navigation and help text; keep the markup and compress it. |
| 4 | `guide.js` | 493 | Escape closes the guide; this tiny enhancement need not block parsing. |
| 5 | `mark.svg` | 396 | A small vector next to the brand name is already appropriate; gzip overhead can outweigh savings. |

1. **Images:** The 550 × 550 WebP transferred 15,244 bytes. Both tags reserve dimensions; the hero loads eagerly, the decorative 42 × 42 mark lazily. The hero has descriptive alt text and the mark an empty alt to avoid repeating the adjacent name.
2. **Defer:** The 1 ms LCP difference was negligible. Only six markup bytes were added. Opening the guide and pressing Escape closed it in Chromium after the change.
3. **Compression:** Tested with a local Node gzip proxy matching the text asset types because the PHP server cannot read Apache rules. Chrome reported `content-encoding: gzip` for HTML, CSS, JS and SVG, not WebP. CSS fell to 1,064 bytes; the tiny SVG grew to 422. This tests compression, **not** whether TechXP honors `.htaccess`.

## Search and sharing

The two baseline SEO failures were the missing description and robots file. All seven HTML pages now have distinct titles and descriptions and one `h1`; list entries use `h2`. Logout is a POST action, not a document. Account routes send `X-Robots-Tag: noindex`; authentication and ownership checks, not crawler instructions, protect data. The generated sitemap lists only the public home.

The home has canonical and Open Graph URLs built from config, plus a separate PNG share image that is not downloaded in normal page loads. **Pending:** paste the verified HTTPS home into a chat, check the title, image and description, then attach a cropped screenshot without private messages. A local HTML preview would not demonstrate an external crawler fetching the page.

## Database measurement

The public home runs **0 → 0** application queries. The heaviest database-backed view, `records/index.php`, already fetched all rows in one SELECT, so there was no N+1 to remove. The missing index was on the ownership filter and ordering:

```sql
EXPLAIN SELECT id, name, email FROM students WHERE user_id = 1 ORDER BY id ASC;
```

MySQL 5.7.29, 1,000 synthetic students across two accounts, 10 belonging to the selected account. After `ANALYZE TABLE students`, checked the plan and measured the isolated SELECT with session status counters reset before each run.

| Measurement | Before | After `owner_order (user_id, id)` |
|---|---:|---:|
| `Com_select` | 1 | 1 |
| `EXPLAIN` key / access | PRIMARY / index | owner_order / ref |
| Estimated rows | 1,000 | 10 |
| `Handler_read_next` | 1,000 | 10 |

The improvement was fewer index reads, not fewer queries. The fixtures were removed before exporting the empty schema. Existing installations need a separate index check; importing the fresh schema over live tables is not a migration.
