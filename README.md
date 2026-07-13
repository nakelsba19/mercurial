# Nakambé — Boutique Hotel Ouagadougou (WordPress theme)

Custom WordPress theme scaffold for a luxury 4-star boutique hotel in
Ouagadougou, Burkina Faso. Editorial, image-led design inspired by
Honeyrose Montreal's typographic restraint and the warmth/prestige of
Ouagadougou's established luxury hotels — warm earth tones, a metallic
gold accent, self-hosted display serif + sans body type.

Stack: **Tailwind CSS + vanilla JS (native ES modules, no framework, no
bundler graph) + clean procedural PHP**, built for fast loading on
constrained mobile networks.

## Requirements

- WordPress 6.4+, PHP 8.0+
- Node 18+ (build tooling only — not required at runtime)

## Getting started

```bash
npm install
npm run build      # compiles Tailwind CSS + minifies JS into assets/dist/
npm run watch:css   # Tailwind in watch mode during development
```

Then activate the theme (`nakambe-hotel`) from **Appearance → Themes**.

### Fonts

Fonts are self-hosted (no third-party Google Fonts request) for
performance on slower mobile connections. Download variable woff2 builds
of **Fraunces** (display serif) and **Inter** (body sans) and place them
at:

```
assets/fonts/fraunces-variable.woff2
assets/fonts/inter-variable.woff2
```

`inc/enqueue.php` preloads both and `assets/src/css/fonts.css` declares
the `@font-face` rules (copied to `assets/dist/fonts.css` by `npm run
build`).

## Architecture

```
style.css                 Theme header + CSS custom-property design tokens
functions.php              Bootstrap — requires inc/*.php in explicit order
index.php / front-page.php / header.php / footer.php
single-room.php / archive-room.php
single-event_space.php / archive-event_space.php
page-templates/
  template-rooms.php       "Rooms & Suites" page template
  template-events.php      "Events & Cost Simulator" page template
inc/
  setup.php                 Theme supports, nav menus, image sizes
  enqueue.php                Fonts, compiled CSS, conditional JS loading
  template-tags.php          Small render helpers (nakambe_cta_button, etc.)
  customizer.php              Contact details + booking provider settings
  cpt-rooms.php                Room CPT, Room Type taxonomy, meta + meta box
  cpt-events.php                Event Space CPT, Event Type taxonomy
  booking-integration.php        Abstracted booking hooks/filters/shortcode
  event-cost-simulator.php        Pricing config + REST endpoints + CPT
template-parts/
  header/navigation.php, footer/site-info.php
  rooms/card.php, rooms/grid.php
  events/simulator.php
  booking/widget.php
assets/
  src/css/app.css            Tailwind entry
  src/css/fonts.css           @font-face declarations
  src/js/main.js, room-filter.js, event-simulator.js   Vanilla JS, one file per feature
  dist/                        Build output (gitignored except .gitkeep)
  fonts/, images/
```

### Room & Event Space CPTs

- `room` (Rooms & Suites) — taxonomy `room_type`; meta: nightly rate,
  capacity, size (m²), bed configuration, amenities.
- `event_space` (Event Spaces) — taxonomy `event_type`, seeded with
  *Wedding*, *Corporate Seminar*, *Gala*; meta: capacity, base hall rental.
- `event_inquiry` (private, admin-only) — stores "Hold Date" submissions
  from the Event Cost Simulator.

### Event Cost Simulator

`inc/event-cost-simulator.php` is the single source of truth for pricing
(`nakambe_get_event_pricing_config()`). The same numbers are:

1. Localized into `assets/src/js/event-simulator.js` for an instant,
   no-network estimate as the guest edits the form.
2. Recomputed server-side (`nakambe_compute_event_estimate()`) as the
   authoritative price behind two REST routes:
   - `POST /wp-json/nakambe/v1/event-quote` — stateless quote
   - `POST /wp-json/nakambe/v1/event-hold` — quote + persists an
     `event_inquiry` post + emails the reservations address

Because the hold-date total is always recalculated server-side, a
tampered client payload can't produce a bogus stored/emailed price.

Drop `[nakambe_event_simulator]` into any page, or use the
**Events & Cost Simulator** page template.

### Booking integration

Nothing in the templates talks to a specific booking engine. Every CTA
resolves through `nakambe_get_booking_url( $context, $args )`, filterable
via `nakambe_cta_url`, and every widget renders through
`nakambe_render_booking_widget( $args )` (also available as
`[nakambe_booking_widget]`). Configure the provider in **Customizer →
Hotel Settings → Booking Integration**:

- `none` — contact-to-book CTA (call / WhatsApp / email), the default
- `iframe` — embeds the configured URL as a responsive widget
- `link` — CTAs become an outbound link to the configured URL

To wire up a real channel manager / booking plugin/API, hook
`nakambe_cta_url` (to build deep links, e.g. per-room/date) and/or
`nakambe_booking_provider` from a plugin or child theme — no template
changes required.

## Performance notes

- Self-hosted fonts, preloaded, `font-display: swap`
- One compiled CSS file, no per-component stylesheets
- Per-template conditional JS loading (room filter / event simulator
  scripts only load on the templates that use them) as native ES modules
  with `defer`
- `nakambe-card` / `nakambe-hero` / `nakambe-wide` image sizes keep
  editorial imagery cropped and sized instead of shipping full uploads
- No default WP `wp_generator` / RSD / WLW head cruft

## Open item

The brief referenced integrating "21st.dev MCP infrastructure" for an
unspecified use case (the example use case in the brief was left as a
placeholder). No such integration is wired into this scaffold — nothing
here currently depends on it. If there's a specific use case (e.g.
AI-assisted component generation during development), let's scope it
before wiring anything in, since MCP tooling is a dev-time concern and
wouldn't run inside the WordPress runtime itself.
