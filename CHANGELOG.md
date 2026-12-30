# Changelog

All notable changes to the Rivian Software Updates plugin will be documented in this file.

## [2.48.0] - 2026-12-30

### Added
- **Our guess at the next update.** While nothing is in early access, the updates page says which version we expect and in which month, under "Not announced yet". A real early access update replaces it.
- The guess comes from the gaps between recent main updates. There is none when the gaps are uneven, across a New Year, or once the month has passed. `[rsu_history guess="no"]` turns it off.

## [2.47.2] - 2026-12-29

### Fixed
- Lines that join words with a date or version use one font at one size: the current and next card, timeline entries and the build line. Timeline dates keep their own column and font.

## [2.47.1] - 2026-12-29

### Fixed
- The lines under the title on update and hotfix pages use one font at one size. Dates and versions were in a second font at two smaller sizes.

## [2.47.0] - 2026-12-29

### Changed
- **Update and hotfix pages go straight to the release notes.** Two short lines sit under the title: the vehicles and date, then what to read next. On the current update that is its hotfixes. On an older update or hotfix it is the current update for that vehicle.
- The timeline moves below the notes, under its own heading. It is left out when it would only repeat the date.
- The excerpt no longer shows under the title. It still feeds search descriptions, cards and the updates page.

## [2.46.0] - 2026-12-29

### Changed
- **The updates page answers first.** A card on top shows the current update and the next one, and the timeline moves below it under "All updates". Asked for by a reader.
- **Next update** fills in by itself: an update with an early access date and no public release date shows there until it ships. Before that it says "Not announced yet", with an optional sentence you write between `[rsu_history]` and `[/rsu_history]`.
- When R1 and R2 are on different updates, the card names both.

## [2.45.1] - 2026-12-29

### Changed
- **One line instead of the author bio.** Update and hotfix pages end with "Published by" and the author's name, linked to their page. The bio box was longer than most hotfix notes. The author data search engines read is unchanged, and other posts keep the bio.

## [2.45.0] - 2026-12-29

### Changed
- **One timeline for software updates.** Update pages, hotfix pages and the updates page share it: dates on one side, what happened on the other, newest first, and a gold dot on the page you are reading.
- An update page lists its hotfixes, its release and its early access. The dates line and the hotfix links in the vehicle bar are gone.
- A hotfix page puts its notes on its own entry, above a link to the release it fixes and next to any other hotfix for that release.
- The updates page has no card and no boxed lists. The latest release has its one-sentence summary and the "Read the release notes" button, with its hotfixes above it. Every other release is one line.
- The previous and next links leave out pages the timeline already links to.

### Fixed
- Switching back to the first vehicle from far down the page now lands at the top of its notes.

## [2.44.0] - 2026-12-29

### Changed
- **Shorter top on update pages.** Both dates sit on one line, "Released Dec 16 · Early access Dec 11, 2026". The picked vehicle's hotfixes are links on the right of the vehicle bar, and the build number moved below the notes.
- With one vehicle there is no bar. Its name and any hotfixes sit on the dates line.
- A hotfix page reads "Hotfix for 2026.46 · R2 · Dec 29, 2026". The intro under the title is left out when the notes say the same thing word for word; it stays in search descriptions and cards.

### Removed
- The Sections menu. Links to a section still work.

## [2.43.1] - 2026-12-29

### Changed
- **Hotfix pages match.** The "Hotfix, Patch for 2026.36" box is now one labeled item on the dates line: "Hotfix for 2026.36", linked to the full release.

## [2.43.0] - 2026-12-29

### Changed
- **Simpler top of the release page.** The "Patched, This release was followed by" box is gone. Each vehicle's notes now open with its build and any hotfix, both labeled, so a hotfix shows only for the vehicles that got it.
- The hotfix number is no longer printed twice, and generations on the same build are listed once.

## [2.42.3] - 2026-12-24

### Changed
- The release page's jump menu is 16px, up from 14px, so iPhones don't zoom in when you tap it.

## [2.42.2] - 2026-12-15

### Changed
- **Admin table headers in sentence case.** The generations table in vehicle settings drops the uppercase and tracking. Nothing visible to owners.

## [2.42.1] - 2026-12-15

### Changed
- **Clearer focus.** Focus rings use the site's `--rtc-focus` (brass in light, gold in dark), and the update list's Show more button uses the control border (`--rtc-control-line`, 3:1 in both modes).
- **Colors from the site.** Surfaces and text read the site's `--rtc-*` tokens with the dark value as fallback, so a palette change on riviantrackr.com reaches the plugin without a release. The light block keeps only the values with no site token, and the accent-color setting still wins.
- **Dates at 12px.** Release dates in the update list are 12px mono on every screen size (were 13 to 13.5px), like every other date on the site.
- **Admin in sentence case.** Labels in the release editor and settings (Vehicles, Build numbers, Suggested title, section labels, import preview) drop the tracked caps, and nothing is under 12px. Table headers keep their caps.
- `CLAUDE.md` points to the RivianTrackr design system instead of carrying its own copy.

## [2.42.0] - 2026-12-14

### Changed
- **Settings in sentence case.** Labels, headings and buttons read "Default vehicles", "Save changes", "Add generation". The menu entry is Settings, Software updates.
- **Neutral row controls.** The trash icons are grey (red on hover) and the add buttons are white outline buttons, instead of WordPress blue.
- Help text drops its em dashes.

### Removed
- **Tools, RSU Migration.** Every post was migrated long ago (it showed 0 left), so the page and the old Essential Blocks toggle migrator are gone.

## [2.41.4] - 2026-12-14

### Changed
- **Admin in the gold look.** The release editor, import dialog and settings screens drop the old Apple blue for the tire guide admin palette: gold buttons with ink text, brass for gold used as text, warm paper surfaces.
- **Release page dates** are mono 12px with 13px labels, like the other plugins' meta lines.
- **No arrow** on the hotfix banner's "Full release notes" link.
- **Print styles** use brass instead of blue.
- **iPhone mono font.** Admin mono stacks start with `ui-monospace`.

## [2.41.3] - 2026-12-11

### Changed
- **"First noticed" now reads "Early access since"** on release pages, the feed copy and the latest-update widget, and "In early access since" on the updates list, so readers know what the date means. The admin field keeps its name.

## [2.41.2] - 2026-12-11

### Fixed
- **Single-vehicle release pages.** When the bar holds only the Sections dropdown, the dropdown now sits on the left instead of floating right over an empty gap, and the first section heading gets the same 24px of room below the bar's line as multi-vehicle posts.

## [2.41.1] - 2026-11-26

### Fixed
- **Vehicle bar no longer slides under the site header.** The sticky offset measured Blocksy's fixed header wrapper (52px), but the floating header card hangs 16px below it, and with the admin bar showing the card floats below a gap the measurement stopped at. It now probes past small gaps under the admin bar and walks down to the header's visible edge: 68px signed out, 100px signed in on desktop, 64px on phones.

## [2.41.0] - 2026-11-26

### Changed
- **Vehicle bar on release pages.** The vehicle switch and a new "Sections" dropdown sit together in one bar that stays pinned below the site header while reading. The switch is a segmented control (raised active vehicle, 40px tall). The dropdown lists the visible vehicle's sections and opens the native picker on phones. It replaces the "On this page" link list, whose markup stays (hidden) as the dropdown's source.
- **Pinned in the right place.** `--rsu-sticky-offset` is now measured from whatever the theme pins to the top (Blocksy's 52px sticky header, the admin bar) and updated on scroll, so the bar no longer slides under the header. A value a theme sets itself still wins.
- **Switching vehicles mid-page** lands at the top of the other vehicle's notes when the bar is pinned, instead of somewhere in the middle. Scroll resets are instant even where the theme sets smooth scrolling.
- Single-vehicle posts with 3+ sections get the bar with just the dropdown; short hotfix posts get no bar.
- The note callout's neutral border now beats the site theme's gold blockquote border.

## [2.40.2] - 2026-11-25

### Security
- **pdf.js 6.5.438** (was 5.x) in the admin PDF importer, fixing a high-severity advisory: arbitrary JavaScript execution when opening a malicious PDF. The importer now cleans up through the loading task, since pdf.js 6 removed `PDFDocumentProxy#destroy()`. Extracted text is byte-identical to the old build on the PDFs tested.

## [2.40.1] - 2026-11-25

### Changed
- The sidebar widget and the feed/plain-text meta line say "Released" once there is a release date, matching the update page ("Public release TBD" until then).

### Removed
- Leftovers from the old design: the sticky tab bar's pinned-state observer (no styles use it since 2.40.0), the unused `.rsu-patch__arrow`, `.rsu-widget-entry__cta-arrow` and `.rsu-widget-latest__icon` styles, and comments that still described the history vehicle filter.

## [2.40.0] - 2026-11-25

### Changed
- **Simpler release page.** The notes sit on the page like an article instead of inside a card. Gold is left on the active vehicle tab's underline and on link underlines only.
- **One meta line:** "Released November 23, 2026 · First noticed November 13, 2026" (hotfixes add "Available for R1T & R1S"). The label reads "Released" once there is a date and stays "Public release TBD" until then.
- **Vehicle tabs** are text tabs with a gold underline instead of a gold segmented bar. They stay sticky.
- **"On this page"** is a wrapping row of plain links instead of chips, with 40px tap targets. Phones no longer get a sideways-scrolling rail.
- **Notes:** gray bullets, the line before a list ("See what's ahead") reads as a bold sub-heading, section headings are 20px, body links use the site's article link style, the "NOTE" callout is a neutral gray box reading "Note", and generation tags are small outlines reading "Gen 1 only".
- **Hotfix and patch boxes** are neutral outlines; build numbers are plain mono text instead of pills. The hotfix line's separate "Full release notes" link is hidden because the parent version is already a link.
- **Previous / next** are plain links under a hairline instead of boxes.
- New `--rsu-page` token (page color in both modes) for the sticky tab bar.

## [2.39.0] - 2026-11-25

### Changed
- **Simpler `[rsu_history]` page.** A card for the newest release with a "Read the release notes" button, then one line per release grouped by year: version, hotfix count, vehicles and a short release date. Gold appears only on the button; versions are heading color in mono, vehicles are plain text.
- **Hotfixes fold into their release** ("2 hotfixes") instead of getting rows of their own. Per-platform build numbers and the first-noticed date stay on each update post.
- **No year accordions.** The first two years show; older years sit behind a "Show 2024 and earlier" button (new `years` attribute, `0` shows all). Without JavaScript every year shows.
- **Vehicle filter removed** from the history page. The update page tabs still remember the reader's vehicle.

## [2.38.2] - 2026-11-17

### Changed
- The widget link reads "Read release notes" (sentence case) without the trailing arrow, and the hotfix patch links drop their arrow too. The `.rsu-widget-entry__cta-arrow` and `.rsu-patch__arrow` styles are left in place, unused.

## [2.38.1] - 2026-11-17

### Changed
- **Labels in sentence case.** Small labels no longer use uppercase with wide letter spacing (widget title, vehicle and build tags, date labels, hotfix badges, "On this page", previous and next labels). Anything under 12px moves up to 12px. Table column headers keep their uppercase style.
- **Widget heading** reads "Latest software updates" at 15px in heading color, like the site's other sidebar headings, without the cloud icon.
- Label text in the templates is sentence case too: "First noticed", "Public release", "Available for", "All vehicles".

## [2.38.0] - 2026-11-16

### Added
- **Light mode.** When the site sets `data-rt-theme="light"` on `<html>` (RivianTrackr's color modes), the update page, history table and sidebar widget switch to light surfaces and ink text. Without the attribute nothing changes.
- **`--rsu-accent-text` and `--rsu-accent-text-hover`.** Gold used as text now goes through these, so light mode can swap it for brass (`#8a5800`, 6:1 on white) while buttons, tabs and pills keep the gold fill. In dark mode they equal `--rsu-accent` and `--rsu-accent-hover`.
- **`--rsu-shadow`** for the dropdown shadow, softer in light mode.

## [2.37.2] - 2026-10-31

### Changed
- **Muted text passes contrast.** `--rsu-text-muted` moves from `#79766f` (3.9:1 on cards) to `#8f8c85` (at least 4.75:1 on every surface).
- **Mono type on iOS.** `--rsu-mono` now starts with `ui-monospace` and includes `Menlo`. iOS has none of the old named fonts and fell back to Courier New.
- **Nothing under 11px.** Hotfix badges, build labels and generation pills move from 10px to 11px.
- **40px tap targets.** Applies to the history filter buttons, history version links and the hotfix banner link.

## [2.37.1] - 2026-10-04

### Fixed
- **Generation scope pills were drawn as 40px WordPress selects.** WordPress styles every `select` in the admin as a tall button, and that rule outranked the pill's own single-class styling, so the generation selector came out oversized at the right edge of every section, block and bullet row, overlapping its neighbours and clipping the open list. The pill is now scoped under the editor wrapper and resets what WordPress sets, so it is the compact 22px pill the redesign intended, on the same baseline as the close button beside it. On phones the block header's label, handle, move pair, pill and close now fit on one line.

## [2.37.0] - 2026-10-04

### Changed
- **The release notes editor is redrawn as one system.** Three generations of patches had left boxed inputs inside boxed rows inside boxed blocks inside cards, grey side columns, three button styles, and text glyphs for arrows. The builder's styling is replaced wholesale: a section is a quiet card whose heading reads as a bold title and only shows a field when hovered or focused; a block is its text with a small type label, and its handle, move pair and close fade in on hover; a bullet is a dot and its text, with indent, move pair, generation and remove appearing at the end of the line when you point at it; a note is a soft amber sheet. Every control is the same 28px icon button drawn from inline SVG, so nothing depends on the Dashicons font, and the generation selector is a pill that stays invisible until it is set or the row is hovered. The quiet "+ Paragraph", "+ Bullet List", "+ Note" and "+ Add bullet" buttons are plain text links.

### Fixed
- **Bullet move arrows on desktop.** They rendered 9px tall at the top edge of the row with nothing stretching them, so they were close to impossible to hit. They are now proper buttons in the control cluster.
- **Touch layout follows the same system.** Controls are always visible at thumb size, bullets keep their up and down column at the right edge, and the tapped bullet's bar underneath carries indent, generation and remove.

## [2.36.0] - 2026-10-03

### Added
- **Batch PDF import that files itself.** The import dialog now takes several Update Details PDFs at once. Each one is read in the browser, and its title line ("R1T/R1S – Model Year 2025 – Software Version 2025.30.00") sets the vehicle and, through the model year, the generation, both of which you can override per file. Files land on their vehicle's tab, switching the vehicle on if it was off. One file for a vehicle tags its sections with the chosen generation, or none for "All generations". Two files for one vehicle, one per generation, are merged with the same algorithm the migration tool uses: shared content stays untagged, differences get a Gen 1 or Gen 2 pill down to the individual bullet, and Additional Improvements stays last. The preview shows the merged result with its pills before anything is imported, conflicting assignments are called out, and a single file can still be dropped back into the text box for editing.
- **The merge lives in JavaScript too.** `admin/js/rsu-merge.mjs` is a port of `RSU_Migrate::merge_generations()`, including PHP's `similar_text` scoring, and is verified to produce byte-identical output on randomized fixtures.

### Changed
- **Title lines as Rivian writes them.** The extractor now reads "R1T Gen 1 – Model Year 2022-2024 – Software Version 2026.36" and its R1S Gen 2 and R2 siblings: the trim letter is dropped, an explicit "Gen N" sets the generation (the model years are only a fallback), and the line is stripped instead of becoming a section heading.
- **Three parsing fixes seen on real PDFs.** A lead-in sentence ending in a colon ("We improved Navigation by adding the following:") stays a paragraph under its heading instead of becoming one. A line ending in a closing quote is judged by the punctuation inside it, so “Who ya gonna call?” is no longer a heading. Paragraph lines up to 2.25× the body size apart are joined, which keeps multi-line paragraphs whole, and "stations ." loses its stray space.

## [2.35.0] - 2026-10-03

### Fixed
- **Bullets no longer clip to one line on a phone.** The editor measured every textarea the moment the page loaded, while the Meta Boxes panel was still closed, so each one came out one line tall and showed its first few words and nothing else. Browsers with `field-sizing` now size the boxes in CSS alone, everything else is measured only once the panel is on screen and again whenever the builder changes size.
- **Dragging works by touch.** The old handles used passive touch listeners, so a finger on a handle scrolled the page instead of moving the item. Handles now use pointer events with capture and `touch-action: none`, nudge the scroll container when the pointer nears the top or bottom edge, and the blocks nested inside a Note are draggable for the first time.

### Added
- **Move up and down buttons on blocks and bullets.** Sections had them, blocks and bullets did not. Bullets also take Alt+Up and Alt+Down from the keyboard. Moves happen in place, so focus stays where it was.
- **Bullets drag by their dot.** The bullet marker is the drag handle on every device.
- **A phone layout for the builder.** On touch screens the hover-only controls are simply visible, the text fields are 16px so iOS stops zooming into them, the section heading gets a line of its own, and every bullet carries its own up and down arrows at its right edge, with indent, generation, and remove appearing in a bar under the bullet you tap. The bar closes on a completed tap elsewhere, never on touch-down, because closing it early shifts the list under a finger that has not lifted yet.

## [2.34.4] - 2026-10-03

### Fixed
- **"vehicle’s" no longer saves as "vehicleu2019s".** The editor's save path handed the sections JSON straight to `update_post_meta()`, which strips one level of slashes from whatever it is given. Every curly quote, dash, ellipsis, or ® in a release note was stored as `\u2019` by the encoder and came back as a bare `u2019` token, and a straight double quote inside a bullet broke the JSON outright. Non-ASCII characters are now stored literally and the string is slashed before it reaches post meta, so the round trip is exact. The migration tool's two writers get the same guard.
- **Already-affected posts heal themselves.** Posts saved before this release still carry the broken tokens in their JSON. The frontend, the schema markup, and the editor now restore the real character on read for the escapes a release note can plausibly contain (typographic punctuation, Latin letters and symbols, arrows, emoji). Opening and saving such a post stores the repaired text permanently.

## [2.34.3] - 2026-09-04

### Changed
- **"Available For" joins the meta row.** The last solid gold chip at the top of a single-vehicle update page now uses the same label-over-value pattern as First Noticed and Public Release, with the vehicle name in the sans stack. Gold at the top of the page is now reserved for the active tab alone.

## [2.34.2] - 2026-09-04

### Fixed
- **The widget overshot.** 2.34.1 sized the card off a 2x screenshot and doubled everything: 32px padding against the neighbors' roughly 20px, a 28px version against their 20px headlines. Padding is now 20px (16px on small screens), the version returns to 24px, the date values to 14px, the link to 15px, and the gaps tighten to match. The structure from 2.34.1 (eyebrow inside the body, gold icon, no header band) stays.

## [2.34.1] - 2026-09-04

### Changed
- **The widget matches its neighbors.** The Latest Software Updates card now follows the same internal rules as the site's other sidebar cards: the eyebrow sits inside the body with a gold icon instead of in a divided header band, padding is 32px (24px on small screens), the version steps up to the 28px stat-value size, the date values and "Read Release Notes" link come up to the sizes the neighboring cards use, and the blocks get real air between them. Mono version and solid gold vehicle tags are unchanged. CSS only.

## [2.34.0] - 2026-09-04

### Changed
- **Tabs size to their labels.** Vehicle tabs no longer stretch to fill the bar, so the active tab is a control instead of a full-width gold banner. Each tab has a 160px floor and the rest of the bar stays the deep background. Phones still split the bar evenly.
- **The jump list lost its box.** "On this page" is now a label, a row of chips, and a hairline under them, one level of nesting fewer inside the panel.
- **One hover surface.** Tab, timeline row, year header, and filter button hovers all use the 8% accent tint the style guide defines for subtle surfaces. The off-palette hover gray is gone from the token set.
- **One Hotfix badge.** The banner badge, the "Patched" badge on a base release, and the widget's tag now use the outlined tinted style the timeline already uses. Solid gold is reserved for identity (vehicle tags) and the active tab.
- **Vehicle tags share a radius.** The widget's tag moves from 4px to the 6px badge radius the update page uses.
- **The widget icon is ink, not blue.** Gold is the only saturated accent again, per the style guide.

## [2.33.5] - 2026-09-04

### Changed
- **First Noticed and Public Release are metadata again.** The two solid gold pills at the top of an update page are replaced by the quiet label-over-value pattern the widget already uses: an 11px uppercase muted label with the date beneath in the monospace stack. "TBD" drops to the secondary text color instead of sitting in a bold gold block. The pills no longer respond to hover. Gold at the top of the page is now reserved for identity (the "Available For" vehicle chip on single-vehicle posts, which keeps its solid tag treatment with a 6px radius) and for the active vehicle tab. On small screens the pairs wrap in a row rather than stacking into a column.

## [2.33.4] - 2026-09-04

### Changed
- **Widget hover follows the style guide.** Hovering a row in the Latest Software Updates widget no longer changes its background, and the card no longer lifts or casts a shadow. The only hover cue left is the one the card pattern specifies: the border warming toward the accent, plus the existing arrow nudge on the "Read Release Notes" link.

## [2.33.3] - 2026-09-04

### Changed
- **Mobile pass on the update page.** On phones the "On this page" jump list is a single horizontally scrolling rail of chips with a fade on the trailing edge, instead of a tall wrapped block that pushed the notes below the fold. Jump chips, vehicle tabs, and the timeline's vehicle filter now meet the 40–44px tap-target minimum. The hotfix banner's "Full release notes" link takes its own line on narrow screens.
- **The sticky tab bar shows when it is pinned.** Once the bar reaches the top of the viewport it squares its corners and gains a shadow over the notes, so it reads as a toolbar rather than a card floating over text. Driven by an IntersectionObserver that honors `--rsu-sticky-offset`.

## [2.33.2] - 2026-09-04

### Removed
- **The "Show notes for" generation control** added in 2.33.0 is gone from the vehicle panels, along with its script and styles. The "Gen 1 Only" / "Gen 2 Only" pills continue to mark generation-specific items inline as before. Section wrappers, heading anchors, and the `data-generation` attributes on tagged markup stay, so nothing about the rendered notes changes apart from the control disappearing. The stored preference no longer records a generation.

## [2.33.1] - 2026-09-04

### Fixed
- **Section headings lost their top margin.** Wrapping each section in a `<section>` (2.33.0) made every heading the first child of its wrapper, so the "no top margin on the first heading" rule applied to all of them and each heading sat directly under the previous list. Sections now carry the gap themselves (32px, 24px on small screens), the first heading in a section has no top margin, and the last block has no bottom margin, so the rhythm no longer depends on list or heading margins surviving the theme stylesheet.

## [2.33.0] - 2026-09-04

Front-end fixes. This release addresses every problem found in a review of how the plugin presents an update to readers; the ideas that go beyond fixing something are collected in `ROADMAP.md`.

### Fixed
- **The post body is no longer thrown away.** Anything written in the normal editor on an update post now renders as an intro above the vehicle tabs. It used to be dropped on the single view (yet still leaked into feeds and archives).
- **Feeds and excerpts carry the release notes.** RSS items for an update post now include the dates, each vehicle's build numbers, and its notes. Posts with no hand-written excerpt get one built from the intro or, failing that, the default vehicle's notes, so archive cards, related-post widgets, and social previews stop coming up empty.
- **Long release notes can be navigated.** Every section renders as a `<section>` with an anchored heading (`#rsu-r1-charging`), panels with three or more sections get an "On this page" jump list, and the vehicle tab bar sticks to the top of the viewport while scrolling. Themes with a fixed header can set `--rsu-sticky-offset` on `.rsu-update` so the bar and the anchors clear it. A shared section link into a non-default vehicle's panel opens that tab and scrolls to the heading.
- **Generation tags now filter.** Sections, paragraphs, notes, and list items tagged for one generation carry a `data-generation` attribute, and multi-generation panels with tagged content gain a "Show notes for: All / Gen 1 / Gen 2" control that hides whatever does not apply. The choice is remembered per vehicle. Posts saved before this release keep their pills but get no control until re-saved.
- **One date format everywhere.** The update page, the history table, and the widget all read the site's Date Format setting (Settings → General) instead of three different hard-coded formats.
- **The accent-color setting reaches every surface.** Design tokens are declared once for the update page, the history table, and the widget, and the override targets all three. The widget previously hard-coded every color; the history table redeclared its own.
- **One "my vehicle" preference.** The tabs and the `[rsu_history]` filter share a single stored preference, so picking R2 in the timeline opens the R2 tab on the next release and vice versa. "All Vehicles" clears it. The old keys are migrated on first read. The tab script also stops rewriting the URL hash on page load; only an explicit tab choice does that.
- **The timeline sorts by one date.** Rows are placed by public release date (falling back to first noticed, then the post date) for both the year grouping and the order within a year, so a release can no longer file under one year and sort by another. The `order="asc"` attribute now applies to the years as well, instead of only reversing the rows inside each year.
- **Previous and next update links.** Each vehicle panel ends with links to the previous and next update for that vehicle, so a reader is not sent back to the timeline to move between releases.
- **Hotfix rows in the timeline name what they patch.** A "Patch for 2026.30" link sits under the version.
- **Accessibility.** The First Noticed / Public Release pill labels move from roughly 4.3:1 to about 6.4:1 contrast against the gold fill, clearing AA for 11px text. The history table gains a per-year caption and its header row is visually hidden on phones instead of removed from the accessibility tree. Tab labels no longer drop below 13px on small screens.

### Changed
- New `RSU_Dates` helper (`includes/class-rsu-dates.php`) and a shared `RSU_Frontend::enqueue_styles()` used by the update page, shortcode, and widget.
- `RSU_Admin::render_sections_to_html()` wraps each section and emits heading ids; the companion `RSU_Admin::section_anchors()` returns the same ids for jump lists. `parse_html_to_sections()` unwraps `<section>` so re-parsed HTML round-trips.
- Legacy `localStorage` keys `rsu_preferred_platform` and `rsu_history_filter` are replaced by `rsu_preferences`.

## [2.32.0] - 2026-09-02

### Fixed
- **Generation selectors rendered as a tiled pattern once set.** "Gen 1 Only" on a bullet, block, or section painted the dropdown chevron across the whole control, because the active style used the `background` shorthand and reset the icon's repeat. The chevron also vanished on hover for the same reason. Both are now `background-color`.
- **Bullets could not be removed from the keyboard.** Tab inside a bullet is taken by indenting, so the remove button was never reached, and it was `visibility: hidden` until mouse hover on top of that. **Ctrl+Backspace** (Cmd+Backspace on a Mac) now removes the current bullet with an Undo toast, and the button itself fades in whenever the row is hovered or focused.
- **Blank blocks no longer survive a save.** An empty paragraph, a list with no items, or a note with nothing inside is dropped on save instead of reappearing in the editor.

### Changed
- **Less chrome per row.** Generation selectors that are still on "All" stay invisible until the row is hovered or focused; set ones always show. Block drag handles and close buttons do the same, so a paragraph is mostly its text.
- **Sections move without the mouse.** Each section header gained up and down buttons, and Alt+Up / Alt+Down in a heading does the same. A **Collapse all / Expand all** button in the toolbar handles long releases, and collapsed state survives edits.
- **Undo is visible.** Removing a section or block, copying from another vehicle, and importing all show a toast with an Undo button. Ctrl+Z still works.
- **Import dialog is wider and side by side.** Source text and preview sit next to each other at roughly full height, so a whole Rivian document can be checked without scrolling both panes. When a tab already has sections, the dialog offers **Replace the existing sections** instead of always appending.
- **Update Details explains the title convention.** A hint says to title the post with the release family and put per-generation versions under Build numbers.
- **One stylesheet for the editor.** The ~200 lines of CSS inlined in the Release Notes meta box moved into `admin/css/rsu-admin.css`, replacing the older duplicate rules there. The unused undo-bar styles went with them.

## [2.31.0] - 2026-09-02

### Added
- **Build numbers on every release, not just hotfixes.** One Rivian release reaches each platform under its own version string — 2026.31 ships as 2026.31.00 on Gen 1 R1, 2026.31.30 on Gen 2 R1 and 2026.31.40 on R2. The post title stays the release family and the Update Details box now carries a **Build numbers** field per vehicle generation on every post. The chips already shown on hotfixes (release notes page, history table, structured data) now appear for base releases too, and the Latest Software Updates widget lists each generation's exact build under the family headline.
- **Base releases list their patches.** A release notes page shows the hotfixes that followed it, each with its builds and date, so the relationship reads both ways. The hotfix banner gained a direct link to the full release notes.
- **Duplicate-title warning.** Marking a post as a hotfix and picking a base release with the same title shows a warning in the editor, since two posts with one title collide on the URL slug. The suggested hotfix title now derives from the selected base release.

### Changed
- Build numbers moved from `_rsu_hotfix_builds` to `_rsu_builds`. The old key is still read and is migrated on the next save, so nothing published changes.

### Removed
- **The Rivian account integration.** Connecting an account, the vehicle map, the five-minute poll, auto-created drafts, detection emails, the release-notes archive with revision tracking, the pasted-link import, and the per-generation platform and model codes are all gone. Release notes are written by hand or imported from an uploaded PDF or pasted text, as before 2.28. Leftover cron events and options are cleared once on the next admin load; archived documents in `uploads/rsu-release-notes` are left in place and removed on uninstall.

## [2.30.0] - 2026-08-28

### Added
- **Release notes are filed under the generation they were published for.** Rivian ships a separate document per hardware platform and body style — the path carries `r1x` for R1 Gen 1 and `r1x_1_6` for Gen 2, plus `R1T`/`R1S` — so the same software version has different notes for different cars. The document path is now parsed on capture, matched to one of the existing Gen 1 / Gen 2 tags, and imported sections carry that generation so the pills come out right. Notes, revision history, and cached PDFs are all keyed per vehicle *and* generation, so a Gen 1 and a Gen 2 car mapped to the same tab no longer overwrite each other.
- **Import from a pasted Rivian link.** The import dialog gained a URL field: paste any signed Update Details link and the server fetches it (the browser cannot, and the signature dies within the hour), archives it exactly like a polled document, works out which vehicle and generation it belongs to, and loads the parsed text into the existing preview. This is the only way to cover a generation or body style that is not on the connected account — Rivian only signs links for vehicles you own. Pasting a link for a different version warns rather than silently filing it under the wrong post.
- **Generations can claim documents.** Each generation in RSU Settings gained a **Platform code** (e.g. `r1x`) and an optional **Model** (e.g. `R1T`). Setting only the platform code shares one generation across body styles; adding a model code splits body styles into separate generations with their own notes, history, and pills. A platform registry saved before these fields existed still resolves, via built-in defaults for the `gen1`/`gen2` slugs.
- **Identical documents are called out.** The revision history names any other generation holding a byte-identical PDF, so it is visible whether two variants genuinely differ or Rivian simply published the same notes twice.
- **Body style on the archive.** Each stored revision records the platform and model from its path, shown as a badge in the release-notes history.

### Changed
- `get_pending_notes()` returns a flat list of vehicle/generation entries rather than one entry per vehicle, so several documents can be pending on one post at once; the editor imports each into its own generation.
- Cached filenames, revision lookups, download links, and the dismiss/revised endpoints are all generation-scoped. Keys without a generation are unchanged, so documents captured before this release stay readable.

## [2.29.0] - 2026-08-28

### Added
- **Release notes are now watched for revisions, not captured once.** Rivian can reissue the Update Details document for a version it has already shipped — beta builds especially, where the PDF is stamped `THIS IS DRAFT CONTENT` and gets revised before the wide release. The poller keeps checking a tracked version's document hourly for 30 days and compares a SHA-256 of the bytes; a changed document is stored as a new revision and emailed as "release notes have been revised", so the post can be brought up to date. Identical bytes cost one download and nothing else.
- **Every distinct PDF is kept.** Each revision is archived rather than overwritten, and the post editor's Update Details box lists them newest first with the capture time, a `DRAFT` badge where Rivian marked the document as draft content, and a link to open each one. Saving a post, dismissing an import prompt, or deselecting a vehicle all keep the archive — only uninstalling removes it.
- **Draft-content detection.** Documents carrying Rivian's `THIS IS DRAFT CONTENT` marker are flagged on the revision, called out in the notification email, and surfaced in the editor banner, so it is clear when notes are provisional. The marker is found in raw PDF text and inside deflate-compressed content streams.
- **Revised notes are offered, never applied.** When a post already has notes written and Rivian reissues the document, the editor shows a banner instead of importing: "Load revised notes" opens the normal import dialog pre-filled with the new text and its preview, so the revision can be compared against what is already written. Fresh notes on an empty draft still import automatically.

### Changed
- The poller's `awaiting` and `notes_done` state collapsed into a single `tracked` map holding the post, the content hash, and the last check time per version — one structure that covers first capture, late-arriving notes, and revisions.
- Detection emails distinguish three events: a new version, notes arriving for a version already drafted, and notes being revised.

### Security
- The release-notes cache directory is no longer meant to be web-readable: it gets an Apache deny rule and an index guard, archived filenames carry a random suffix (nginx ignores `.htaccess`), and history downloads are streamed through an authenticated `admin-post.php` endpoint behind an `edit_post` check and a per-file nonce. Pre-release documents should not sit at a guessable public URL.

## [2.28.1] - 2026-08-28

### Fixed
- **Release-notes links expire, so the deferred fetch usually failed.** Rivian serves the Update Details PDF from S3 as a pre-signed URL carrying `X-Amz-Expires=3600` — valid for roughly an hour after it is issued. The poller stored that URL and left the download until someone opened the draft, so anything opened later than an hour after detection got a 403 and imported nothing. The document is now downloaded during the poll, while the link is still fresh, and cached under `wp-content/uploads/rsu-release-notes/`; the editor reads that copy. The URL is kept for reference and as a fallback for drafts recorded before this change, and a 401/403 on that fallback now says the link expired rather than reporting a bare status code.
- **The detection email no longer promises an import that cannot happen.** It says the notes will import automatically only when the document was actually captured; if the download failed it says so and points out the link is short-lived.

### Security
- Cached documents are validated before being written (`%PDF-` magic bytes, 20 MB cap) and are read back through `basename()` against a fixed directory, so a tampered meta value cannot traverse out of the cache directory.
- Cached PDFs are deleted when the notes are saved into a post, when a vehicle is deselected, when a pending import is dismissed, and on uninstall.

### Notes
- The document path encodes the platform, model, version, and locale — e.g. `/Vehicle/r1x_1_6/R1S/UpdateDetails/2026310/PDF-digital/US/en-US/update-details-2026310.pdf`, where `2026310` is version `2026.31.0` with the dots removed. These URLs cannot be hand-built for another vehicle or generation: the AWS SigV4 signature covers the exact path, so any edit yields `SignatureDoesNotMatch`. Notes for a given vehicle can only come from `getOTAUpdateDetails` called with that vehicle's own id.

## [2.28.0] - 2026-08-28

### Fixed
- **Drafts could be created empty and stay that way forever.** Rivian frequently publishes the release-notes document some time *after* the version itself appears in the API, so the first poll to see a version often gets `url: null`. The poller recorded the version as seen and then `continue`d past it on every later poll, so the notes were never picked up and the draft sat empty — exactly what happened to 2026.31.0. New versions whose document has not landed yet are now kept on a watch list and re-checked on every poll; the moment the document appears it is attached to the existing draft and a follow-up email goes out. Drafts created before this watch list existed are healed too, via a title match. The watch gives up after a week, since some releases never get a document.
- **A release-notes URL on an unexpected host was discarded silently.** The host allowlist rejected the URL and blanked it, which was indistinguishable from Rivian returning nothing — the two need completely different fixes. The rejected host is now reported in the email and on the settings screen, and the allowlist covers Rivian's CDN and object-storage hosts (`cloudfront.net`, `amazonaws.com`) in addition to its own domains. A new `rsu_rivian_allowed_notes_hosts` filter adds a host without a code change.

### Added
- **Release-notes PDF links in the notification email.** Every detection email now carries the document link under "Official release notes (PDF)". When there is no document yet the email says polling continues and a follow-up is coming; when one was offered on an unrecognized host the email names that host and points at the filter.
- **"Last response from Rivian" panel** on Settings → Rivian Account, showing per vehicle what the most recent check actually returned — the available and current versions, and for each whether a notes document was present (with its link), absent, or rejected for its host. This is the primary evidence when a draft comes up empty, rather than guessing at the cause.

### Security
- The proxy that fetches a release-notes document now caps the response at 20 MB and requires it to actually be a PDF (`%PDF-` magic bytes) before handing it to pdf.js — compensating controls for the widened host allowlist, alongside the existing `edit_post` check, recorded-URL-only rule, and `wp_safe_remote_get` private-network blocking.

### Changed
- The same document is never queued twice: a draft that already has a pending notes URL, has had its notes written by hand, or has left draft status is left alone. Without this the backfill re-attached and re-emailed on every five-minute poll.

## [2.27.0] - 2026-08-27

### Added
- **Rivian account connection.** A new Settings → Rivian Account screen signs in to the Rivian mobile-app GraphQL gateway (`rivian.com/api/gql/gateway/graphql`) with your account email and password, including the one-time verification code when MFA is enabled. The password is used for that single request and never stored — only the returned access, refresh, and user-session tokens are kept, AES-256-CBC encrypted with the site's `AUTH_KEY` in a non-autoloaded option. Expired sessions refresh themselves; if the refresh is rejected the screen says to reconnect.
- **Automatic OTA polling with drafted posts.** `RSU_Rivian_Poller` runs every five minutes on wp-cron, asking `getOTAUpdateDetails` for each mapped vehicle. When a version appears that has not been recorded, it creates a draft post titled with the version, flags it as an update, stamps the noticed date, and adds the vehicle. Versions can surface as `availableOTAUpdateDetails` or — when the car installed between polls — jump straight to `currentOTAUpdateDetails`; both are treated as news. R1 and R2 landing on the same version join one draft rather than creating two, matched on the normalized title so `2026.24` and `Rivian Software Update 2026.24` are recognized as the same release.
- **Vehicle mapping.** The settings screen lists the vehicles on the account (name, model year, last six of the VIN) and maps each to the vehicle tab its notes should land under. Unmapped vehicles are ignored. A "Check now" button runs the poll on demand and reports what it found.
- **Email alerts on detection.** Each new version emails the site admin (or a custom address set in RSU Settings → Rivian Account) with the vehicle, version, a link to the official notes document, and a direct edit link to the draft.
- **Release notes fill themselves in.** Rivian's API returns a link to the release-notes document rather than the notes text, so the poller records the URL on the draft and the editor finishes the job: opening the draft fetches the document through a server-side proxy — the browser cannot request it cross-origin — and runs it through the same pdf.js extraction the manual PDF import uses, dropping the parsed sections into the matching vehicle tab. A banner reports progress and falls back to the existing Import button if parsing fails. Existing notes are never overwritten, and the queued URL is cleared once the post is saved.

### Security
- Release-notes URLs arrive from an external API and are later fetched server-side, so they are constrained to HTTPS on Rivian-controlled domains before ever being followed; the proxy will only fetch a URL this plugin itself recorded for that post and vehicle, and requires `edit_post` on it.

### Notes
- This uses Rivian's private, undocumented mobile-app API. It is unsupported and can change without notice — responses are treated as untrusted shape and failures surface on the settings screen rather than failing silently.
- wp-cron only fires on site traffic, so on a quiet site detection can lag. For prompt polling, disable it and drive it from the server instead: set `define( 'DISABLE_WP_CRON', true );` in `wp-config.php` and add `*/5 * * * * curl -s https://your-site/wp-cron.php?doing_wp_cron > /dev/null` to the crontab.

## [2.26.0] - 2026-08-18

### Added
- **Automatic cache purging when an update is published.** Nothing told the CDN that a new release had landed, so a freshly published update stayed invisible behind Cloudflare until the cache was purged by hand in the dashboard. A new `RSU_Cache` module now hooks the whole lifecycle — publish, edit, scheduled publish (the wp-cron `future` → `publish` path, which never sees a meta box save), unpublish, trash, permanent delete, and plugin settings/vehicle-registry changes — and purges on each. Everything queued during a request coalesces into a single purge that runs on `shutdown`, after the editor's redirect has been sent, so saving a post is not slowed by the API call.
- **Cloudflare purge via the API.** Settings → RSU Settings gained a Cache card holding the zone ID, an API token (needs `Zone → Cache Purge`), and a purge scope. Credentials can instead be defined as `RSU_CLOUDFLARE_ZONE_ID` / `RSU_CLOUDFLARE_API_TOKEN` constants in `wp-config.php`, which take precedence and keep the token out of the database; the settings field then shows that it is constant-defined. The stored token is never echoed back into the HTML — leaving the field blank keeps it, and an explicit "Remove the saved token" checkbox clears it.
- **Purge scope: Everything or Specific URLs.** Default is Everything, because the "Latest Software Update" widget renders in the sidebar of every page, so a targeted purge would leave stale version numbers site-wide. Specific URLs purges the update post, home page, home feed, the archive slug plus its first pagination pages, the post's category archives, and any published post or page embedding `[rsu_history]` — batched 30 at a time to respect Cloudflare's per-request cap, and filterable via `rsu_cache_purge_urls`.
- **Page-cache plugin flushing.** Alongside the edge purge, the plugin's own "Latest Software Update" widget transient is cleared, plus WP Rocket, W3 Total Cache, WP Super Cache, LiteSpeed Cache, Cache Enabler, SG Optimizer, Nginx Helper, Breeze, and WP Engine's Varnish when any of them is active.
- **"Purge Cache Now" button and last-purge status** on the settings screen, showing when the last purge ran, whether it was automatic or manual, the Cloudflare result (including the API's own error message when a token is wrong or lacks the purge permission), and which local caches were cleared.

### Changed
- `RSU_Widget::flush_cache()` now delegates to a new static `RSU_Widget::purge_cache()` so the widget transient can be cleared without a widget instance.

## [2.25.1] - 2026-07-12

### Fixed
- **The Import button in the "Import Release Notes" dialog was invisible.** The dialog is appended to `document.body`, outside `.rsu-admin-wrap` where the `--rsu-*` design tokens are declared, so `var(--rsu-action)` resolved to nothing and the button rendered white-on-white (borders on Cancel and Upload PDF were silently lost the same way, as was the confirm dialog's Cancel styling). The token declarations now also target `.rsu-import-dialog` and `.rsu-confirm-dialog` directly.

## [2.25.0] - 2026-07-12

### Added
- **PDF import for release notes.** The import dialog now has an "Upload PDF" button that accepts Rivian's official "Update Details" PDF and reconstructs the full document structure client-side: section headings (detected by font size), paragraphs (re-joined across line wraps, pages, and hyphenated breaks), two-level bullets (including PDFs whose bullet glyphs are symbol-font characters, with indent depth measured from glyph position), and NOTES callout boxes. The result lands in the dialog's textarea and flows through the existing live preview, so everything can be verified and hand-edited before importing. Parsing uses a bundled pdf.js (esbuild, ~400KB + ~1.2MB worker) that is lazy-loaded only the first time a PDF is chosen — the post editor pays no cost otherwise. Boilerplate (page headers/footers, the document title block, page numbers) is stripped automatically.
- **NOTES blocks in the text parser.** Pasted or PDF-extracted text containing a bare `NOTES`/`NOTE` line, or an inline `Note: …` sentence, now becomes a proper note block (with nested bullets or paragraph) in the section builder instead of degrading to plain text. The import preview renders note blocks with the amber note styling.

## [2.24.0] - 2026-07-12

### Added
- **Live preview in the "Paste Release Notes" import dialog.** Parsed sections now render below the textarea as you paste — headings, bullets, sub-bullets, and paragraphs — so mis-detected headings are visible before anything lands in the builder. The Import button is disabled until at least one section is detected and shows the section count (e.g. "Import 3 sections").
- **Sub-bullets survive the paste import.** The plain-text parser now keeps second-level items: lines indented by 2+ spaces (or a tab), or using hollow/square markers (`○`, `◦`, `▪`), import as indented sub-bullets instead of flattening to top level.
- **Keyboard-driven bullet entry.** Pressing Enter in a bullet inserts a new bullet directly below (inheriting the current indent) and focuses it; Backspace on an empty bullet removes the row and moves focus to the previous one. Combined with the existing Tab / Shift+Tab indent toggle, lists can now be entered without touching the mouse.

### Fixed
- **Edits made just before saving could miss the save.** Builder state syncs to the hidden JSON input on a 300ms debounce, and nothing flushed it when the post was saved — the last keystrokes could be lost. Pending edits now flush immediately on field blur, on Cmd/Ctrl+S, and on classic-editor form submit (the blur flush covers the Block Editor, which serializes meta box forms without a submit event). The debounce is also keyed per vehicle, so switching tabs mid-edit no longer cancels the other tab's pending sync.

### Changed
- **The section-builder JavaScript moved out of the meta box into a built asset.** The ~1,200-line inline `<script>` in `admin/views/meta-box-content.php` now lives in `admin/js/rsu-admin.js`, built by esbuild to `rsu-admin.min.js` (minified, console-stripped, sourcemapped) and enqueued in the footer on post editor screens. The "Paste Release Notes" button's inline `onclick` was replaced with the delegated `data-action` pattern used by every other builder control. No behavior change beyond the fixes above.

## [2.23.8] - 2026-07-12

### Changed
- **Frontend style-guide cleanup — small token alignments, no redesign.** Nudged the release-note and history styles fully onto the ink & brass scale: the `[rsu_history]` vehicle filter buttons move from an off-scale `7px` radius to `8px`; the "Latest Software Updates" widget version number drops from `25px` to the on-scale `24px`; the history filter's active state now pulls its dark-on-gold text from a new `--rsu-text-on-accent` token on the `.rsu-history` root instead of a hardcoded `#15130e`; and the unused `--rsu-success` variable was removed from the `.rsu-update` root. The deliberate blue widget icon is unchanged. Rebuilt the minified CSS.

## [2.23.7] - 2026-07-11

### Changed
- **The update-page date pills now match the widget's gold tags shape-wise** — compact rounded rectangles (`4px` radius, tighter padding, `0.4px` letter-spacing) instead of large full-capsule pills. The solid gold fill and dark text were already shared; this aligns the geometry so the article header and the sidebar widget read as one system.

## [2.23.6] - 2026-07-11

### Fixed
- **The "Latest Software Updates" widget showed the full "Rivian Software Update 2026.24" heading** for posts whose stored title carries the descriptive prefix (e.g. R2 launch posts), instead of the compact build number like the other rows. The widget now strips a leading "Rivian Software Update" prefix from the headline so every row shows a bare version (e.g. "2026.24"); titles already stored as a clean version are unaffected.

## [2.23.5] - 2026-07-11

### Changed
- **The three date pills on an update page — "Available For", "First Noticed", and "Public Release" — now use the solid gold fill** (dark text on `#fba919`, no border), matching the widget's "Hotfix" and vehicle tags. Within each pill the label sits in a muted dark tone and the value in solid dark bold for hierarchy. Replaces the previous outlined tinted style. Hover brightens to the accent-hover gold.

## [2.23.4] - 2026-07-11

### Changed
- **The vehicle tag pill in the "Latest Software Updates" widget now uses the solid gold fill** (dark text on `#fba919`, weight 700, no border), matching the "Hotfix" pill instead of the previous outlined style (gold text on a tinted background with a gold border). The two pills now read as one consistent system.

## [2.23.3] - 2026-07-11

### Changed
- **The "Public Release" date pill is now gold instead of green**, matching the "First Noticed" and "Available For" pills so all three date pills share the site's single gold accent (`#fba919`) rather than mixing in success-green. Same tint-8 background, tint-15 border, and hover glow as the other pills.

### Added
- **Hover glow on the "Available For" pill.** It now warms its background and border toward the accent on hover, matching the interactive feel of the "First Noticed" pill instead of sitting static.
- **"Public Release" always shows a date, falling back to a muted "TBD"** when no release date is set, instead of the pill disappearing entirely. This keeps the dates row consistent and signals "not yet public" rather than leaving readers unsure whether the field is missing or broken.

## [2.23.1] - 2026-06-18

### Fixed
- **The `[rsu_history]` vehicle filter did nothing on mobile.** Tapping a vehicle in the segmented control toggled the active button and updated the per-year counts, but no rows were actually hidden — the timeline kept showing every update. The cause was CSS specificity, not the filter JS: the filter hides non-matching rows with `row.hidden = true`, which depends on the browser's user-agent `[hidden] { display: none }` rule (the lowest-priority rule). On mobile the responsive card layout applies `.rsu-history__table tr { display: block }`, an author-level rule that overrides the UA `[hidden]` rule, so hidden rows stayed visible. Desktop has no `display` override on `tr`, so the filter worked there — hence the mobile-only symptom. Fixed by adding a higher-specificity guard (`.rsu-history__table tbody tr[hidden] { display: none }`) inside the `max-width: 600px` media query and rebuilding the minified CSS. The filter now correctly hides non-matching rows and collapses empty years on phones.

## [2.23.0] - 2026-06-12

### Changed
- **Restyled the entire frontend to the new "ink & brass" theme**, matching the sitewide refresh rolling out on riviantrackr.com. The navy/slate dark palette is replaced with near-neutral charcoal surfaces (`#121418` bg, `#16191e` cards, `#3a3e45` borders) and warm-neutral text (`#ece9e4` body, `#a6a39c` secondary) — cool surfaces, warm text, with gold (`#fba919`) as the only saturated accent. Success green, the widget's blue icon, print styles, and the light admin theme are unchanged.
- **Aligned frontend typography with the site's type system.** Release-note headings move up one step onto the site scale (h2 28px/700/−0.5px, h3 24px/600, h4 20px/600/−0.2px with explicit line-heights); body/list line-height tightened from 1.75 to 1.6; mobile body text no longer drops below 16px. Added antialiased font smoothing to all component roots and a `scale(0.97)` press state on tabs and history filter buttons (disabled under `prefers-reduced-motion`).
- Updated `CLAUDE.md` dark-theme color primitives to document the new palette and heading-weight conventions.

## [2.22.0] - 2026-06-11

### Changed
- **Revamped the "Latest Software Update" widget to match the site's brand** instead of the generic blue "info card" look. Dropped the blue gradient background, the radial glow overlay, and the 💿 emoji. It's now a flat dark card matching the `.card` component (solid `#121e2b`, `1px #374151` border, 12px radius), led by the gold accent (`#fba919`) for vehicle tags, the hotfix badge, and the "Read Release Notes" link. The version number renders in **monospace** so it reads like a software build, and the icon is now a Font Awesome OTA cloud-download glyph (`fa-cloud-arrow-down`) kept in blue as a single deliberate accent. Hover warms the card border toward gold with a subtle lift. No markup-breaking changes — same classes/structure, restyled.

## [2.21.0] - 2026-06-11

### Added
- **Category archive redirect.** A new setting can 301-redirect a category archive (e.g. `/category/rivian/software-update/`) and its pagination to your canonical updates page, consolidating duplicate "list of updates" URLs onto one. The destination is your existing **Updates Archive Slug**, and the matched category slug is configurable (default `software-update`); matching is by slug so nested parent categories don't matter. Individual posts are never redirected — only the category listing. Includes a same-URL guard to avoid redirect loops. Implemented in `RSU_SEO` via `template_redirect`; off by default.

## [2.20.0] - 2026-06-11

### Added
- **Descriptive SEO titles for update posts.** A new "SEO & Schema" settings group lets you give software-update posts a keyword-rich, indexable `<title>` and on-page H1 (e.g. "Rivian Software Update 2026.20") while the stored post title stays a clean version number for the widget, timeline, and structured data. Three settings: a master toggle, an **SEO Title Format** (`%version%`, `%sitename%` placeholders), and a **Post Heading Format** (`%version%`). The `<title>` is set across AIOSEO, Yoast, and Rank Math (with a core `document_title_parts` fallback); the H1 is rewritten via a tightly-scoped `the_title` filter that only touches the queried single update post — never menus, widgets, the document title, or structured data (softwareVersion stays the bare version). New `RSU_SEO` class; the frontend now reads the raw post title internally so the H1 filter can't leak into markup/data attributes. Off by default.

## [2.19.3] - 2026-06-11

### Changed
- Unified the widget card's background glow to the same blue as its text/pills (`#60a5fa`); it previously used a slightly different blue (`#3b82f6`). Cosmetic consistency fix following a full brand/CSS audit — all core color tokens were confirmed to match the brand system, and the print-only high-contrast colors are intentional.

## [2.19.2] - 2026-06-11

### Changed
- Restored the subtle hover lift on the "Latest Software Update" widget card (a 3px rise + shadow), which was dropped in the single-card redesign. The per-row highlight still indicates which row will be clicked. Respects `prefers-reduced-motion`.

## [2.19.1] - 2026-06-11

### Changed
- In the "Latest Software Update" widget, the **First Noticed** field is now hidden for a row when it has no date, instead of rendering "TBD". A bare "First Noticed: TBD" next to a real public release date (e.g. an R2 launch release) read as unfinished. Public Release still shows "TBD" when empty, since "not yet public" is meaningful information.

## [2.19.0] - 2026-06-11

### Changed
- The "Latest Software Update" widget now renders as a **single combined card** rather than a separate card per vehicle. A shared "Latest Software Updates" header sits above one clickable row per vehicle (vehicle pill, version, dates), divided by hairlines; vehicles on the same version still collapse into one row showing both pills. Each row links to its own release notes and the per-row call-to-action is now a compact "Read Release Notes →" link with a clickable row + hover highlight, replacing the heavy full-width button per card. Hotfix rows show an amber "Hotfix" tag. Removed the old per-card markup/classes (`__btn`, `__eyebrow`, `__head`, `-group`, `__vehicles`).

## [2.18.0] - 2026-06-11

### Changed
- The "Latest Software Update" widget is now a single self-contained widget that shows the latest update for **every** vehicle, instead of one instance per vehicle. It resolves each vehicle's newest tagged update and renders one card per version: when R1 and R2 are on **different** versions it shows two cards (each labeled with its vehicle pill); when they're on the **same** version it collapses to a **single** card listing both vehicles. The per-instance vehicle selector is removed — just drop the widget once. (Any previously placed per-vehicle instances keep working; they now each render the full combined view, so remove the duplicate.) Cards are ordered R1-then-R2 per the platform registry, and legacy data with no vehicle tags falls back to the latest overall update.

## [2.17.1] - 2026-06-11

### Changed
- In the per-vehicle "Latest Software Update" widget, the vehicle now appears as its own pill above the eyebrow instead of being folded into the eyebrow text. The eyebrow reads simply "Latest Hotfix" / "Latest Software Update" again, with the vehicle (e.g. "R1T & R1S") shown as a separate tag — previously a long vehicle label like "R1T & R1S" crowded the eyebrow ("Latest R1T & R1S Hotfix"). Automatic (latest-overall) instances show no vehicle tag, as before.

## [2.17.0] - 2026-06-11

### Added
- The `[rsu_history]` update timeline can now be filtered by vehicle. A segmented control ("All Vehicles · R1 · R2") above the year list filters rows client-side so an owner can see just the updates relevant to their vehicle — increasingly useful now that R1 and R2 are on separate OTA tracks. Years with no matching updates are hidden, the per-year counts update live to reflect the filter, and the selection is remembered across visits via `localStorage` (`rsu_history_filter`). The control only appears when more than one vehicle is present in the timeline, and the whole thing degrades gracefully without JS (defaults to showing all). Implemented in a new `frontend/js/rsu-history.js` with each row carrying a `data-vehicles` attribute.

## [2.16.1] - 2026-06-11

### Added
- Single-vehicle update posts now show an "Available For" vehicle pill in the meta row (next to the release dates) so the reader can tell which vehicle the update is for. Previously the vehicle was only indicated by the tabs, which don't render when a post targets just one vehicle (e.g. an R2-only release like `2026.20`), leaving no on-page indication of the vehicle. Multi-vehicle posts are unchanged — their tabs already identify each vehicle. The pill shows the vehicle label plus its description when they differ (e.g. "R1 · R1T & R1S").

## [2.16.0] - 2026-06-11

### Added
- The "Latest Software Update" widget can now be scoped to a specific vehicle. A new **Vehicle** selector in the widget settings lets you add the widget once per vehicle — e.g. one set to **R1 (R1T & R1S)** and one set to **R2** — so each shows the newest update post tagged for that vehicle. This is needed now that R2 ships on a different OTA version than R1 (e.g. R1 on `2026.15`, R2 on `2026.20`). The eyebrow names the vehicle ("Latest R1 Software Update" / "Latest R2 Software Update") so stacked cards are unambiguous, including when both vehicles share the same version. Leaving the selector on **Automatic** preserves the prior behavior (latest update overall), so existing placements are unchanged. Each vehicle variant caches independently and is flushed on any post save.

## [2.15.6] - 2026-06-09

### Added
- Hotfix updates are now flagged with a "Hotfix" state label in the WordPress Posts list table (next to the title, the same way core marks "Draft" or "Sticky"). Since a hotfix and its base release can share an identical title (e.g. both `2026.15`), they were previously indistinguishable in the admin list. Implemented via the `display_post_states` filter reading the `_rsu_is_hotfix` meta.

## [2.15.5] - 2026-06-09

### Fixed
- Actually center the "Available For" pills in the `[rsu_history]` table. The previous attempt set `justify-content: center` on the cell, but the cell uses `display: flex`, which collapses a table cell to its content width — so there was nothing to center within and the pill stayed left. Switched to `text-align: center` on the table cell with inline-block badges (spaced via margin), which fills the column and centers correctly. Mobile stacked cards keep left alignment.

## [2.15.4] - 2026-06-09

### Changed
- Restyled the hotfix row in the `[rsu_history]` table so it no longer reads heavier and louder than the other rows. The "Hotfix" badge is softened from a solid-gold pill to an outlined, accent-tinted badge matching the vehicle badges; the per-generation build chips lose their pill chrome and render as a light secondary line (uppercase muted labels with mono build numbers); and the "Available For" column header and pills are now center-aligned. Bumps `RSU_VERSION` to break the cached stylesheet.

## [2.15.3] - 2026-06-08

### Changed
- Tidied the per-generation build numbers shown under a hotfix in the `[rsu_history]` table. Each build now renders as its own pill so the values read as distinct chips instead of running together, and the vehicle name is dropped from the build label when only one vehicle has builds (the "Available For" column already identifies it) — e.g. `Gen 1 2026.15.01` / `Gen 2 2026.15.30` instead of `R1T & R1S Gen 1 2026.15.01 …`. The vehicle prefix is kept only when more than one vehicle carries builds.

## [2.15.2] - 2026-06-08

### Changed
- Hotfix title suggestion now uses the base release family instead of listing every build (e.g. `2026.15 Hotfix` rather than `2026.15.01 / 2026.15.30 Hotfix`). The family is derived from the first build by dropping its trailing patch segment, keeping the H1/breadcrumb/slug clean; the exact per-generation builds remain fully indexed via the on-page badges, history table, and schema `softwareVersion`.

## [2.15.1] - 2026-06-08

### Added
- **Hotfix title auto-suggest.** When a post is marked as a hotfix, the editor now suggests a title built from the distinct build numbers (e.g. `2026.15.01 / 2026.15.30 Hotfix`). The title auto-fills while it's empty (or still matches a prior suggestion) so a manually edited title is never overwritten, and a "Use title" button applies the suggestion on demand. Works in both the block and classic editors.

## [2.15.0] - 2026-06-08

### Added
- **Hotfix releases.** A software update post can now be marked as a hotfix in the Update Details box. A hotfix links to a base release (e.g. `2026.15`) and carries per-vehicle, per-generation build numbers (e.g. `2026.15.01` for R1 Gen 1, `2026.15.30` for R1 Gen 2), reflecting that Rivian ships generation-specific patch builds under one release family.
  - **Frontend:** hotfixes show a "Hotfix" banner that links back to the base release, and each vehicle panel displays its generation-specific build numbers as badges.
  - **History table:** `[rsu_history]` rows for a hotfix carry a "Hotfix" badge next to the version and list the per-generation build numbers beneath it.
  - **Schema:** per-generation builds are emitted as distinct `SoftwareApplication` `softwareVersion` values, and the article gains an `isBasedOn` reference to the base release.
  - **Widget:** the Latest Update widget reads "Latest Hotfix" when the newest update is a hotfix.

## [2.14.3] - 2026-06-01

### Accessibility
- Latest Update widget now meets WCAG 2.1 AA contrast. The eyebrow uses a lighter blue (`#60a5fa`, 5.8:1) and the CTA button a darker blue (`#2563eb`, white text at 5.2:1); previously both used `#3b82f6`, which fell just short of 4.5:1. The button now darkens on hover so its label stays compliant.
- Removed the link's `aria-label`, which had overridden the card's text and hidden the version dates and CTA from screen readers. The link now derives its accessible name from its visible content, so it reads in full ("Latest Software Update, <version>, First Noticed …, Public Release …, Read Release Notes"). The decorative glow overlay is marked `aria-hidden`.

## [2.14.2] - 2026-06-01

### Fixed
- The Latest Update widget cached its rendered HTML in a transient that was only invalidated on post save, so template/markup changes from a plugin update (e.g. the new emoji header and CTA) could keep serving stale HTML for up to a day. The cache key is now scoped to the plugin version, so every update automatically serves freshly rendered markup.

## [2.14.1] - 2026-06-01

### Changed
- Latest Update widget header now leads with a 💿 software emoji and reads "Latest Software Update" (was a cloud-download icon and "Latest Update"), aligning it with the emoji-led header pattern used by the other site widgets.
- Widget CTA button shortened to "Read Release Notes".

## [2.14.0] - 2026-06-01

### Changed
- Redesigned the Latest Update widget to match the site-wide tire-guide CTA: a vertical dark-gradient card with a radial blue accent glow, an uppercase "Latest Update" eyebrow, a large version title, labeled First Noticed / Public Release date pairs, and a rounded "Read the Release Notes" pill button that lifts on hover. The blue accent is scoped to the widget so it doesn't affect the gold-themed tabs and history table on the same page.

## [2.13.6] - 2026-05-30

### Fixed
- Deselecting a vehicle in the editor now clears that vehicle's stored release notes on save, instead of leaving stale content behind that could resurface if the vehicle was re-checked.
- Block-editor migration is now correctly idempotent when the default vehicles don't include `r1`. The "already migrated" check and the migratable-posts query now detect sections on any vehicle rather than a hardcoded `_rsu_sections_r1` key, so eligible posts no longer re-migrate on every run.
- AIOSEO schema enrichment no longer rewrites `WebPage` graph nodes to `TechArticle` (only `Article`/`BlogPosting` are converted), preventing semantically incorrect or duplicate structured data.
- Section merge during migration preserves the original order of all non-"Additional Improvements" sections on PHP 7.4 (replaced an unstable `usort` with a stable partition).
- History table year grouping uses `date_i18n` for timezone consistency with the rest of the output.

### Accessibility
- Vehicle tabs in the post editor now support full keyboard navigation (Arrow keys, Home/End, Enter/Space) with a roving tabindex, matching the WAI-ARIA tab pattern already used on the frontend.
- Frontend tab panels are now focusable (`tabindex="0"`) so keyboard users have an entry point into panel content, and the tablist declares `aria-orientation`.

### Changed
- Frontend tab switching cancels any in-flight enter animation before activating a new panel, preventing stacked `animationend` listeners (and redundant scroll restoration) during rapid tab switching.
- Removed the non-functional "Title" field from the Latest Software Update widget (it was collected but never rendered).
- Removed the unused `admin/js/rsu-admin.js` bundle (and its esbuild target). It was never enqueued — the editor's JavaScript lives inline in the meta box view.

### Security
- The migration admin page now performs an explicit `current_user_can( 'manage_options' )` check at the point of action.
- The styled confirm dialog sets its message via `textContent` instead of `innerHTML`, hardening against HTML injection from dynamic values.

## [2.13.5] - 2026-05-07

### Added
- Note callouts can now contain a sequence of paragraphs and bullet lists (was previously a single text block).
- Bullet lists support one level of indentation. Use the indent toggle next to the marker, or Tab / Shift+Tab on the focused bullet.

### Changed
- Note paragraphs and bullets render at body 16px / 1.75 (previously 14px) so callouts read at full importance. The yellow tint and accent border still differentiate notes from regular content.
- Mobile h3 and history accordion year-label nudged from 17px to 18px to land on the canonical heading scale.

## [2.13.4] - 2026-04-14

### Fixed
- Latest-update widget on mobile now matches the padding, border-radius, and min-height of the desktop layout, keeping it visually consistent with neighboring widgets on small screens.

## [2.13.3] - 2026-04-09

### Fixed
- History table no longer overflows its container on narrow desktop/tablet viewports. The table now switches to the stacked card layout at 600px (up from 480px) so it reflows before columns get cramped.

## [2.13.2] - 2026-04-09

### Changed
- Widget date text increased to 16px.
- Added mobile responsive styles for the widget (reduced padding, icon size, and font sizes on small screens).

## [2.13.1] - 2026-04-09

### Changed
- Widget title font updated to 20px / weight 800, meta text to bold, cloud icon to 32px.
- Widget card styles matched to existing widget specs (border-radius 20px, padding 24px, min-height 100px, 0.3s transition).

## [2.13.0] - 2026-04-09

### Added
- **Latest Software Update widget**: New WordPress sidebar widget (`RSU_Widget`) that automatically displays the most recent OTA version with First Noticed and Public Release dates. Links to the update post. Blue card background turns white on hover with black text/icon throughout.
- Widget output is cached via a transient and automatically invalidated when any post is saved, so it always reflects the latest OTA.

## [2.12.0] - 2026-04-09

### Added
- **Year-grouped accordion** on `[rsu_history]` shortcode: Updates are now grouped by public release date year and displayed in collapsible `<details>`/`<summary>` sections. The latest year is expanded by default; older years are collapsed.
- Year header shows year label, update count badge, and animated chevron indicator.

### Fixed
- Mobile shortcode history table now shows "First Noticed" and "Public Release" labels on date cells. Previously, the stacked card layout hid the `<thead>` with no replacement labels, making it impossible to distinguish between the two dates.

## [2.11.0] - 2026-04-09

### Added
- **WordPress Block Editor migration**: New migration path for posts that use standard Gutenberg blocks (headings, paragraphs, lists) without Essential Blocks toggle wrappers. Parses `post_content` directly and saves sections for all default vehicles.
- `RSU_Migrate::migrate_block_post()`, `get_block_migratable_posts()`, and `migrate_all_blocks()` methods.
- Migration page now has a dedicated "WordPress Block Editor Posts" section with preview, migrate, and force re-migrate controls.

### Changed
- HTML parser (`parse_html_to_sections`) now skips `<nav>`, `<figure>`, `<style>`, `<script>`, `<iframe>`, and `<form>` elements. This filters out Stackable table-of-contents blocks, video/image embeds, and other non-content elements during migration.

## [2.10.3] - 2026-04-09

### Fixed
- iOS-style toggle knob sized to 28px diameter with 2px inset per design language spec (was 24px / 4px).
- Toggle knob shadow opacity corrected to 0.15 per spec (was 0.2).
- Monospace font stack updated to match design language (`'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono'`).
- Replaced hardcoded color values with CSS custom properties in admin confirm dialog and inline meta-box styles.
- Added missing `--rsu-note-bg`, `--rsu-note-bg-focus`, and `--rsu-bg-hover` tokens to inline Block Editor CSS.

### Added
- `prefers-reduced-motion: reduce` media query in admin and settings stylesheets (frontend already had it).

## [2.10.0] - 2026-04-08

### Added
- **`[rsu_history]` shortcode**: Displays a styled table of all software update posts with OTA Version (linked to post), First Noticed date, Public Release date, and Available For vehicle badges. Supports `limit` and `order` attributes.
- New `RSU_Shortcode` class registered on `plugins_loaded`.
- Dark-themed table styles matching the existing frontend design system, with hover rows, accent-colored version links, and pill-style vehicle badges.
- Responsive card layout on small screens (< 480px): table collapses into stacked cards with hidden headers.
- Print-ready light theme override for the history table.

## [2.9.0] - 2026-04-08

### Added
- **Undo stack**: Destructive actions (delete section/block, duplicate, copy-from, paste import) now push state to an undo stack (max 20 entries). Undo with Ctrl/Cmd+Z when focused inside the section builder.
- **Keyboard shortcuts**: Ctrl/Cmd+Shift+S adds a new section. Enter in an empty section heading auto-creates the first paragraph block.
- **Toast notifications**: Paste import now shows "Imported X sections" confirmation. Copy-from shows "Sections copied". Undo shows "Undone". Failed paste shows "No sections detected".
- **Mobile breakpoint** (< 480px): Date badges stack vertically, tab and content padding tightened, typography scaled down for small phones.
- **Print styles**: Dark theme swaps to light colors for printing. Tabs hidden, all panels shown, generation pills and date badges render cleanly on paper.
- **Multi-vehicle schema**: AIOSEO `about` field now outputs an array of `SoftwareApplication` objects (one per active vehicle) instead of a single generic entry. Standalone schema output matches.

### Changed
- Migrated all inline `onclick` attributes to `data-action` event delegation. Single delegated listener handles all section builder interactions.
- `will-change: opacity, transform` added to panel enter animation for smoother GPU compositing.
- Copy-from `_copyInProgress` flag now auto-resets after 10 seconds to prevent permanent UI lockout.
- Copy-from and paste import now push undo state before modifying sections.

### Fixed
- `get_all_generation_slugs()` now uses static cache to avoid rebuilding the array on every call.
- `parse_html_to_sections()` now runs `wp_kses_post()` on input HTML before DOM parsing for XSS safety.
- Frontend tab switch preserves scroll position to prevent page jump when panel heights differ.

## [2.8.0] - 2026-04-08

### Added
- **Paste Release Notes**: New "Paste Release Notes" button in the editor toolbar opens a dialog where you can paste plain-text release notes. Headings and bullet points are auto-detected and converted into structured sections.
- **Section collapse/expand**: Each section now has a toggle arrow to collapse or expand its content, making long posts easier to navigate.
- **Duplicate section**: New copy button on each section header creates a deep copy of the section (heading, blocks, and generation tags) inserted directly below.
- **Unsaved changes warning**: Browser now warns before navigating away when you have unsaved edits in the section builder. The warning clears on form submit.
- **Drag-to-reorder vehicles**: Settings page now uses drag handles to reorder vehicles instead of manual sort number inputs. Sort values are auto-calculated from position.

### Fixed
- **Date picker UX**: Replaced janky `onfocus` type-switching hack with native `type="date"` inputs. Added `max` date constraint on "First Noticed" field to prevent future dates. Removed unnecessary inline JS for date type initialization.

## [2.7.0] - 2026-04-08

### Performance
- Replaced triple staggered `setTimeout` textarea auto-resize with `requestAnimationFrame` + single delayed pass.
- Cached `getBoundingClientRect()` calls during drag-and-drop instead of recalculating every mousemove.
- Debounced `readFromDOM()` on textarea input (300ms) to reduce JSON serialization during typing.
- Added `contain: layout style` to section cards to isolate reflow scope.

### Fixed
- BreadcrumbList schema now includes the required `item` URL on the last breadcrumb entry.
- `softwareVersion` in schema uses explicit `! empty()` guard to prevent empty values.
- `json_decode()` in schema section extraction now checks `json_last_error()` before using parsed data.
- Focus now moves to next/previous sibling after deleting a section or block instead of jumping randomly.
- Copy-from dropdown guarded against double-click race condition with processing flag.
- JSON parse failures in section builder now log a `console.warn` instead of failing silently.

### Changed
- Replaced all `confirm()` dialogs with styled `<dialog>` modals matching the RivianTrackr design system.
- Replaced hardcoded inline drag-and-drop styles with `.rsu-drag-placeholder` and `.rsu-drag-active` CSS classes.
- Converted LTR-only CSS properties (`border-left`, `padding-left`, `margin-left`, `left`) to logical equivalents (`border-inline-start`, `padding-inline-start`, `margin-inline-start`, `inset-inline-start`) for RTL support.
- Migration page buttons now show a disabled/loading state during form submission.
- esbuild now generates linked source maps for minified JS files.

### Accessibility
- Vehicle checkbox group now has `role="group"` and `aria-label` for screen readers.
- Added tablet breakpoint (1024px) for admin section builder with flex-wrap on headers and bullet rows.
- Tightened mobile (782px) styles with reduced blocks-list padding.

## [2.6.1] - 2026-04-08

### Fixed
- Removed bottom margin bleed on last element inside frontend panel content sections.
- Replaced hardcoded note block colors (`#fef9ee`, `#fdf0d5`) and border color (`#f0f0f0`) with CSS custom properties in admin and settings stylesheets.
- Standardized admin meta box transition duration from 0.15s to 0.2s to match frontend and settings.

### Added
- Subtle hover states on frontend generation pills (background and border transition).
- Subtle hover states on frontend date badges ("First Noticed" and "Public Release").

## [2.6.0] - 2026-04-08

### Fixed
- **localStorage tab preference never read back**: Saved preferred tab was written to localStorage but never restored on page load — only the URL hash was checked. Now falls back to stored preference when no hash is present.
- **Schema `extract_sections` ignored configurable heading level**: Heading extraction regex only matched `h2`/`h3`, missing `h4` when configured. Now reads structured sections JSON directly (with HTML regex fallback for legacy posts matching all heading levels).
- **Frontend CSS loaded in footer causing FOUC**: Stylesheet was enqueued in `wp_footer`, causing a flash of unstyled content. CSS now loads in `<head>` via `wp_enqueue_scripts`; JS remains in footer.

### Changed
- **`RSU_Platforms::get_all()` now uses a static cache**: Eliminates 5+ redundant `get_option()` calls and sort operations per page load.
- Vehicle tabs only render when 2+ vehicles are active. Single-vehicle posts display a full-radius panel without an unnecessary tab button.
- Empty tab panels now show a "No release notes available" message instead of a blank panel.
- `uninstall.php` uses a single batch `DELETE ... WHERE meta_key IN (...)` query instead of looping individual deletes.
- `aioseo_clean_content` filter exits earlier when post ID is missing.
- `package.json` version synced with plugin version (was 1.5.2, now 2.6.0).

### Added
- `Enter` and `Space` key support for tab activation (WAI-ARIA tab pattern compliance).
- `getPreferred()` helper restored for reading stored tab preference from localStorage.
- Sanitized URL hash values — only alphanumeric, hyphens, and underscores are accepted in the platform selector to prevent malformed selectors.

## [2.3.9] - 2026-04-07

### Changed
- Vehicle toggle tab bar now displays even when only one vehicle is active, so users always see which model they are viewing.
- Removed all responsive media query overrides (padding, margins, font sizes, widths) from plugin CSS — layout responsiveness is now fully inherited from the WordPress theme (Blocksy).
- Removed `width: 100%` from `.rsu-update` wrapper to let the theme control container sizing.
- Set proper ARIA `tabindex` attributes on single-vehicle tab for accessibility.

### Removed
- Dead "single platform (no tabs)" CSS rule (`.rsu-update:not(:has(.rsu-tabs))`).
- Unused `getPreferred()` function from frontend JS (localStorage read was no longer called).

## [2.2.0] - 2026-04-07

### Added
- New card-based settings page matching the RivianTrackr admin design system (Apple/iOS-inspired).
- iOS-style toggle switch for Schema Markup setting.
- Dedicated `rsu-settings.css` stylesheet with full RTG design tokens.
- Sticky save bar at the bottom of the settings page.
- Custom-styled inputs, selects, buttons (primary/secondary/danger), and checkbox groups.
- Settings CSS added to esbuild pipeline for minification.

### Changed
- Settings page now renders custom HTML instead of default WordPress Settings API tables.
- Settings page is full-width instead of capped at 900px.
- RSU_Settings class slimmed down — removed all field/section renderer methods; view handles rendering directly.
- Bullet row generation selectors resized to match block-level selectors (11px font, consistent padding).

### Removed
- WordPress Settings API `add_settings_section` and `add_settings_field` calls (form still uses `register_setting` for sanitization).

## [2.1.0] - 2026-04-07

### Changed
- Admin panel restyled to match the RivianTrackr design system (shared with Tire Guide and AI Search Summary plugins).
- Action blue updated from WordPress blue (`#2271b1`) to RTG action blue (`#0071e3`).
- Borders, backgrounds, and text colors aligned to RTG light theme tokens (`#d2d2d7`, `#f5f5f7`, `#1d1d1f`, `#6e6e73`, `#86868b`).
- Error/delete states use RTG error red (`#ff3b30` / `#ffe5e5`).
- Note block accent updated to brand gold (`#fba919`).
- Card border radius increased to 12px, input/block radius to 8px per RTG scale.
- Shadows use RTG subtle/hover levels for more visible card depth.
- All admin colors defined as CSS custom properties on `.rsu-admin-wrap` for easy theming.
- Frontend now renders release notes from sections JSON at display time — settings like heading level and note label apply immediately to all posts without re-saving.

### Fixed
- Changing Section Heading Level or Note Block Label in settings now updates all existing software update posts immediately.

## [2.0.1] - 2026-04-07

### Fixed
- Generation pills now consistently appear after content (right-aligned) across all element types — headings, paragraphs, list items, and notes.
- Generation selector dropdowns in the admin editor restyled to match the plugin's design language — consistent font size, background, border radius, and custom chevron arrow.

## [2.0.0] - 2026-04-07

### Added
- **Vehicle + Generation model**: Top-level tabs are now vehicle models (R1, R2) instead of flat platforms (Gen 1 R1, Gen 2 R1, R2).
- **Generation pills**: Individual blocks, list items, and section headings can be tagged with a generation (e.g. "Gen 1 Only", "Gen 2 Only") shown as inline pill badges.
- Generation selector dropdowns in the section builder for blocks, bullet items, and section headings.
- Vehicles have nested generations in the settings manager — each vehicle can have multiple generations configured independently.
- `RSU_Platforms::get_generations()` and `get_all_generation_slugs()` helper methods.
- Backward compatibility: reads old `_rsu_platforms` meta key when `_rsu_vehicles` is not set.

### Changed
- Platform registry restructured from flat list to vehicle → generation hierarchy.
- Settings page "Platforms" section renamed to "Vehicles" with nested generation management UI.
- `default_platforms` setting renamed to `default_vehicles`; `default_tab` now defaults to `r1`.
- Section JSON format updated: blocks and list items support optional `generation` field; list items changed from plain strings to `{text, generation}` objects.
- Schema description now includes generation info (e.g. "R1 (Gen 1, Gen 2) and R2 (Gen 1)").
- Frontend `aria-label` changed from "Vehicle platform" to "Vehicle model".
- Plugin version bumped to 2.0.0.

## [1.6.0] - 2026-04-05

### Added
- Bullet list blocks now use individual input rows instead of a single textarea, each with an auto-expanding text area and a remove button on hover.
- "+ Add bullet" button at the bottom of each bullet list block for easily adding new items.

### Changed
- All textareas (paragraph, note, bullet items) auto-expand to fit content as you type — no more fixed-height boxes that cut off text or require scrolling.
- Textareas start at one row and grow dynamically; auto-resize also triggers on initial load and tab switches.
- Removed the "This is a Software Update post" toggle checkbox — the release notes editor now shows immediately since all posts are software updates.

## [1.5.2] - 2026-04-05

### Fixed
- Default Frontend Tab setting now works correctly. Previously, localStorage from a prior tab click always overrode the admin setting. The server-rendered default tab is now the source of truth on page load; only a URL hash can override it.

## [1.5.1] - 2026-04-05

### Fixed
- Default Platforms setting now pre-checks platforms when creating a new post (was ignored, leaving all unchecked).
- Default Frontend Tab validated against available platforms to prevent invalid slug from breaking tab selection.
- Clarified settings description: default tab applies to first-time visitors; returning visitors see their last-selected tab.

## [1.5.0] - 2026-04-05

### Changed
- Frontend release notes are now full-width, filling the parent container instead of capped at 800px.
- Three responsive breakpoints: desktop (32px padding), tablet ≤768px (24px), mobile ≤480px (16px).
- Larger body text (16px → 15px on mobile) with increased line-height (1.75) for readability.
- Tabs scroll horizontally on small screens instead of wrapping/breaking.
- Date badges stack vertically on mobile.
- Blockquotes/notes styled with accent left border and tinted background.
- Reduced border-radius on mobile (12px → 8px) for tighter fit.
- Links use `word-break: break-word` to prevent overflow on narrow screens.
- Added `box-sizing: border-box` to all RSU elements for consistent sizing.

## [1.4.1] - 2026-04-05

### Fixed
- Inlined all admin CSS directly in the meta box template to fix styles not loading in the Block Editor.
- Added `!important` overrides on key properties to prevent WordPress admin CSS from stripping card borders, input styling, and button appearance.
- External CSS file retained as fallback but no longer the primary source.

## [1.4.0] - 2026-04-05

### Changed
- Redesigned section builder UI with modern card-based layout, rounded corners, and subtle shadows.
- Tab bar uses clean underline indicator instead of faux-tab borders.
- Color-coded block types: blue left border for Bullet List, amber for Note.
- Improved focus states with soft blue glow on inputs and tinted textarea backgrounds.
- Enhanced empty state with icon and two-line helper text.
- Refined add-block buttons with lighter default style and blue hover highlights.
- Better spacing and typography throughout the editor.

### Fixed
- Rewrote section builder as inline vanilla JS to fix buttons not working in the Block Editor.
- Removed dependency on external JS file, jQuery, and jQuery UI Sortable.
- All button actions use direct `onclick` handlers via `RSUSectionBuilder` global API.

## [1.3.1] - 2026-04-05

### Fixed
- Rewrote section builder as inline vanilla JS to fix buttons not working in the Block Editor.
- Removed dependency on external JS file, jQuery, and jQuery UI Sortable.
- All button actions use direct `onclick` handlers via `RSUSectionBuilder` global API.
- Script executes immediately when the meta box renders, with retry fallback for delayed rendering.

## [1.3.0] - 2026-04-05

### Added
- Platform manager on the settings page to add, edit, and remove vehicle platforms.
- Each platform has configurable label, description, and sort order.
- Platform slugs are locked after creation to prevent breaking existing post data.
- New platforms auto-generate `_rsu_content_{slug}` meta keys.

### Changed
- Platforms are now stored in the database (`rsu_platforms` option) instead of hardcoded in PHP.
- Built-in Gen 1, Gen 2, and R2 platforms are used as fallback if no custom platforms are saved.
- Default Platforms and Default Frontend Tab settings now validate against dynamic platform list.

## [1.2.1] - 2026-04-05

### Fixed
- Section builder fully compatible with the Block Editor (Gutenberg) by delegating all event handlers from `document` instead of a wrapper element that may not exist during async meta box rendering.
- Initialization retries up to 10 times for delayed meta box rendering in the Block Editor.
- Button clicks use `stopPropagation()` to prevent Block Editor event interference.

## [1.2.0] - 2026-04-05

### Added
- Settings page under Settings > RSU Settings with the following options:
  - **Default Platforms**: Pre-selected platforms when creating new update posts.
  - **Default Frontend Tab**: Which platform tab is shown first to visitors.
  - **Section Heading Level**: Choose H2, H3, or H4 for rendered section headings.
  - **Note Block Label**: Customize the label on note/blockquote blocks (e.g. "NOTE", "TIP").
  - **Accent Color**: Color picker for the frontend accent color (tabs, links, bullet markers).
  - **Schema Markup**: Toggle JSON-LD structured data output on/off.
  - **Organization Name**: Configurable author/publisher name in schema markup.
  - **Updates Archive Slug**: Configurable breadcrumb URL for the archive page.

### Changed
- Schema markup now reads organization name and archive slug from settings.
- Default platform tab on frontend now reads from settings instead of hardcoded value.
- Section HTML renderer uses configurable heading level and note label.
- Frontend accent color can be overridden via settings (injected as CSS custom property).

## [1.1.1] - 2026-04-05

### Fixed
- Add Section button not responding to clicks due to event handlers being registered after the initialization loop.
- Added guard and try/catch around jQuery UI Sortable initialization to prevent failures on hidden panels from breaking the UI.
- Changed sortable `connectWith` from jQuery object to CSS selector string for proper jQuery UI compatibility.
- Added defensive fallback in Add Section handler to bootstrap builder data if initialization was skipped.

## [1.1.0] - 2026-04-05

### Added
- Structured section builder replacing the TinyMCE editor for release notes content.
- Three purpose-built block types: Paragraph, Bullet List, and Note/Blockquote.
- Drag-and-drop reordering for sections and blocks via jQuery UI Sortable.
- HTML-to-sections parser for converting existing HTML content into structured format.
- Editor fallback: auto-parses legacy HTML when no sections JSON exists for a post.
- Backfill Sections button on the migration page for one-click bulk conversion.
- Migration tool now generates sections JSON alongside HTML during migration.

### Changed
- Replaced `wp_editor()` (TinyMCE) with custom section builder UI in the Release Notes meta box.
- Admin JS dependency updated to include `jquery-ui-sortable`.

### Removed
- TinyMCE editor dependency for release notes content editing.

## [1.0.0] - 2026-04-04

### Added
- Initial release.
- Custom post meta fields for structured release notes.
- Platform support for Gen 1 R1, Gen 2 R1, and R2.
- Tabbed frontend display with platform switching.
- SEO schema markup for software update posts.
- Migration tool for converting Essential Blocks toggle content.
- Copy-between-platforms functionality in the admin editor.
