# LoveCount redesign — ready-to-apply file

The redesigned `index.html` for **[geahid/LoveCount](https://github.com/geahid/LoveCount)** is here
because the Arena sandbox token can only write to `geahid/geahid`, not to `LoveCount`.

## Apply it in 4 steps (browser only, ~30 seconds)

1. Open the raw file and copy **all** of it:
   👉 https://raw.githubusercontent.com/geahid/geahid/arena/15188f60-geahid/LoveCount-redesign/index.html
   (`Ctrl+A`, `Ctrl+C`)
2. Open LoveCount's file editor (you must be logged in as geahid):
   👉 https://github.com/geahid/LoveCount/edit/main/index.html
3. Select everything (`Ctrl+A`), paste (`Ctrl+V`), then click **Commit changes…**
4. Wait ~1 minute for GitHub Pages — the live page at
   https://geahid.github.io/LoveCount/ updates automatically.

## What the redesign includes

- Realistic **lub-dub heartbeat** (two pulses + rest) with synced glow aura and floor light
- Glossy **3D heart**: depth shading, cleft shadow, bounce light, moving specular sweep
- Mini hearts **rising inside** the heart silhouette (clipped to its shape)
- **Mouse parallax** tilt, twinkling starfield, dust motes, fluttering petals
- Staggered **entrance animations**; counter **rolls up** from 0, digits **flip** on change,
  cards flash on minute/hour/day ticks, live dot on seconds
- Cinematic vignette, pulsing name glow, `prefers-reduced-motion` support

Verified: no runtime errors; counter reads 582 days as of 2026-12-13.
