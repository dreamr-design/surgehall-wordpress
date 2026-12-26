# Surgehall Athletic Club: design DNA

Surgehall Athletic Club, a fictional heart-rate coded training studio in Denver's RiNo district, selling five class formats (Ignite, Iron, Ride, Row, Flow), 1:1 coaching, and memberships from a ten-class pack to the Athlete plan.

This file is for whoever extends the site next, a person or an AI assistant. Read it before adding a page or a section, then match the voice below instead of inventing a new one.

## Identity

- Business: Surgehall Athletic Club
- Niche: A high-energy fitness studio: classes, coaching, memberships
- Voice: real copy, specific numbers, no filler. Never lorem ipsum.
- Art direction: race-day sports timing, after heart-rate monitor screens, stadium scoreboards and pinned race bibs: asphalt black, gym chalk, one zone 5 red, condensed scoreboard numerals and treadmill mono.
- Signature move: the five-zone heart-rate system, a color spectrum that codes every class, plan, schedule row, coach and post, with a pulse trace running through the hero.

## Palette

| Token | Hex | Use |
|---|---|---|
| `--asphalt` | `#0e0f11` | Dark grounds: hero, classes, bibs band, footer; text on bright grounds |
| `--asphalt-2` | `#17191c` | Class cards, next-class card, inactive tabs |
| `--asphalt-3` | `#24272c` | Unlit meter pips, ring track, switch track |
| `--line-dark` | `#33373e` | Rules and borders on dark |
| `--chalk` | `#eeede7` | Page background, gym chalk |
| `--chalk-2` | `#e2e0d8` | Rules band, table header |
| `--paper` | `#f8f7f3` | Zone cards, plan cards, coach cards, race bibs, table |
| `--ink-2` | `#4a4e55` | Secondary text on light grounds |
| `--line` | `#cfccc1` | Hairlines on light grounds |
| `--steel` | `#a3a9b2` | Secondary text on dark grounds |
| `--white` | `#f6f5f1` | Text on dark grounds |
| `--heat` | `#ff3b30` | Zone 5 and the brand: buttons, coaching band, numbers band, bib tops (always with ink text) |
| `--heat-text` | `#c4161c` | Heat for text on light grounds (AA safe) |
| `--z1` / `--z2` / `--z3` / `--z4` | `#7cc4ff` / `#39d6b0` / `#ffc233` / `#ff8a1f` | The heart-rate zone spectrum, with `--z5` as heat |

Every text pair clears 4.5:1, but for the one huge red line over the hero photo, which clears 3:1. Heat never carries white text; it always carries ink (5.4:1).

Accent (primary buttons, the chat button): `#ff3b30`.

## Type

Big Shoulders Display (900, condensed, uppercase) for every headline, price, class name, and numeral; accent phrases are skewed -9 degrees and set in heat, like a speed-slanted scoreboard. Schibsted Grotesk for body copy. JetBrains Mono for kickers, buttons, times, and meta, the timer-and-treadmill voice. Fluid `clamp()` scale on `:root`, `--step--1` to `--step-5`.

Families loaded: Big Shoulders Display, JetBrains Mono, Schibsted Grotesk.

## Scale and spacing

- `--step--1`: `clamp(0.8rem, 0.77rem + 0.12vw, 0.88rem)`
- `--step-0`: `clamp(1rem, 0.96rem + 0.2vw, 1.1rem)`
- `--step-1`: `clamp(1.2rem, 1.1rem + 0.5vw, 1.5rem)`
- `--step-2`: `clamp(1.6rem, 1.35rem + 1.2vw, 2.3rem)`
- `--step-3`: `clamp(2.2rem, 1.7rem + 2.4vw, 3.6rem)`
- `--step-4`: `clamp(2.8rem, 1.9rem + 4.2vw, 5.4rem)`
- `--step-5`: `clamp(3.2rem, 1.6rem + 7.4vw, 8.6rem)`
- `--space-1`: `0.5rem`
- `--space-2`: `0.75rem`
- `--space-3`: `1rem`
- `--space-4`: `1.5rem`
- `--space-5`: `2.5rem`
- `--space-6`: `4rem`
- `--space-7`: `clamp(4rem, 2.8rem + 6vw, 8rem)`
- `--radius`: `6px`

## Signature moves

1. **The zone system is the brand**: five heart-rate colors run through everything. The zone bar divides sections, every class and plan carries a five-pip zone meter lit to its peak, the zones section rises like an equalizer, schedule rows and coach avatars take their zone color, and the about timeline heats from zone 1 blue to zone 5 red.
2. **Monochrome photos, one heat accent**: the battle-rope hero photo is grayscale under an asphalt wash and a red glow, crossed by a heartbeat trace with a pulse running along it. Class photos are grayscale duotones multiplied by each class's peak-zone color and lift toward the original on hover.
3. **Gym-floor furniture**: a next-class card with a conic timer ring, a scoreboard-style weekly timetable with day tabs and spots-left counts, a session heart-rate chart banded by zone, testimonials printed as race bibs with pin holes and a PR stat, and a 3, 2, 1, GO countdown over every closing call to action.
4. **Slanted heat band**: the coaching pitch sits on a full-bleed red band cut on a diagonal at top and bottom, the one moment the page turns fully to zone 5.

## Page anatomy

Each page is one `<main>` of sections, in this order:

- **index**: `.hero`, `.section`, `.section`, `.section`, `.band-heat`, `.section`, `.section`
- **pricing**: `.page-hero`, `.section`, `.section`, `.section`, `.section`
- **about**: `.page-hero`, `.numbers`, `.section`, `.section`, `.section`, `.section`, `.section`
- **contact**: `.page-hero`, `.section` with the race-bib `.entry` form beside the `.visit-card` and the first-class `.steps`
- **blog**: `.page-hero`, `.section` with one `.post-card` per post in `.posts`, then the skewed `.pagination` bar with the newer and older links
- **blog-post**: an `article.post` with a `.page-hero.post-head` (title, `.post-meta`), the post's cover as the `.post-lead`, the `.post-body` prose column and the `.post-back` link

Every post's cover is a drawn SVG in `assets/img/blog/`, 800 by 500: an asphalt monitor screen with a white trace or chart, the zone colors, a heat marker ringed in white, a heat registration cross top right and the zone bar along the bottom.

Shared across pages: the header (skip link, logo, nav, one primary button) and the footer (logo, link columns, copyright, the credit slot).

## Motion

Keyframes: `trace`, `rise`. Every animation stops under `prefers-reduced-motion: reduce`.

## Rules

- One `h1` per page, headings in order, every image with meaningful `alt`.
- Text contrast at least 4.5:1 on every ground.
- No horizontal scroll from 360px to 1440px wide.
- No em dashes anywhere. Use a comma, a colon, parentheses or a new sentence.
- Behavior lives in `assets/js/main.js`, never inline in HTML or SVG.
- New sections reuse the existing tokens and class patterns before adding any.

## References

- The Performance Lab (via Mobbin): grayscale gym photography, giant grotesk headline, small mono red-orange buttons, and crosshair registration marks.
- BLOK London (via Mobbin, in a Framer showcase): short uppercase headline with a plain, direct class-studio offer and a split photo layout.
- WodGuru's boutique fitness studio roundup (wod.guru): the convention of black grounds plus one energy color for high-intensity brands, and a timetable that books straight from the row on mobile.

Photos: Unsplash, downloaded into `assets/img/` at 1600px wide or less, so the theme makes no image request outside itself. The [Unsplash license](https://unsplash.com/license) allows them on any site, not for resale as photos.
