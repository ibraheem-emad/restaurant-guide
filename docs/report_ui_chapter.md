# Chapter: User Interface Design (draft — F: naim)

> Draft for the final report. Screenshots are in `docs/screenshots/` (desktop 1366 px and phone 390 px).
> Replace the "prototype vs final" figures with the NearWise prototype images, and fill in the user-test
> numbers in section 7 after the test sessions (week 8).

## 1. Goals

The interface has one job: help a visitor reach the right restaurant in as few steps as possible, in Arabic,
on a phone. Four design goals follow from the scope:

1. **Arabic first.** Right-to-left layout everywhere, an Arabic typeface (Readex Pro) and Arabic copy written
   in a friendly, local tone ("وين ناكل اليوم؟").
2. **Mobile first.** Most visitors search on a phone, often while already out. Every page was designed at
   390 px first and then widened.
3. **Decide, don't just list.** Besides browsing, the site offers three shortcuts to a decision: dish search,
   "Help me choose" and "Pick for me".
4. **Three roles, three spaces.** Visitors and users get the public site; owners and the admin get a separate
   panel layout with a sidebar, so management screens never mix with the public look.

## 2. Visual system

| Element | Choice | Reason |
|---|---|---|
| Typeface | Readex Pro 400–700, served locally | Clear Arabic letterforms at small sizes; works offline during the defense |
| Primary colour | Terracotta `#c2410c` | Warm, food-related, AA contrast with white text |
| Accent | Teal `#0f766e` | "Open now", success and match % — distinct from the primary action colour |
| Neutrals | Warm off-white background `#faf7f3`, ink `#1f2328`, muted `#5b6470` | Muted text keeps 5.9:1 contrast (WCAG AA) |
| Components | Cards, pill chips, rounded panels (14 px) | Consistent with the prototype; chips work as both filters and tags |
| Framework | Bootstrap 5.3 RTL + one custom stylesheet (`app.css`) | Grid, offcanvas and modals for free; all colours live in CSS variables so the palette can change in one place |

The price level is shown as ₪ ₪ ₪ with the unused symbols greyed out, the rating as a gold star with the
number of reviews, and opening status as a green or grey pill on the card photo.

## 3. Information architecture

```
Public:   Home → Restaurants (filters / map) → Restaurant page
          Home → Search (dish or name) → Restaurant page (dish highlighted)
          Home → Help me choose (4 questions) → Top 3 → Restaurant page
User:     + Favorites, Profile (my reviews), write / edit / report reviews
Owner:    Panel → Statistics + reply to reviews (read-only otherwise)
Admin:    Panel → Dashboard · Restaurants · Import from Google · Bulk import · Add manually
                 · Reported reviews · Users · Lookup lists (cuisines, areas, occasions, amenities)
```

## 4. Key screens

**Home.** A hero with one search box that accepts both restaurant names and dishes, and three quick
actions: Help me choose, Pick for me (random) and Near me. Below it: cuisine chips, occasion tiles and the
top-rated restaurants.

**Results.** Filters (open now, budget, cuisine, occasion, area, amenities) sit in a sticky side panel on
desktop and in an off-canvas drawer on the phone. Results update live without reloading the page; the URL
updates too, so a filtered list can be shared. The selected filters appear as removable chips above the
results. A toggle switches between the card grid and a Google map with one marker per result. Empty,
loading (skeleton cards) and error states are designed explicitly.

**Restaurant page.** Photo gallery (swipeable on the phone), name with open/closed status, rating, price and
area, then the two main actions — Call and Directions. On the phone these two buttons stay fixed at the
bottom of the screen. The menu is grouped by section with dotted leaders between item and price; unavailable
items are dimmed. Site reviews and the Google rating are shown side by side but kept separate. Hours
highlight today's row, amenities are grouped (accessibility, seating, services).

**Help me choose.** One question per step with a progress bar and a back button. Single-choice steps advance
automatically after a tap. Results show the top 3 with a match percentage and plain reasons
("ضمن ميزانيتك", "مدخل لكراسي متحركة"), and honest mismatches ("أغلى من ميزانيتك").

**Admin import.** The admin types a name and city or pastes a Google Maps link, picks the right match from up
to five cards (already-imported places are marked and link to their editor), and lands in a pre-filled
editor. Fields that came from Google carry a small blue "من Google" badge that disappears once the admin
edits the field, so it is always clear what still needs checking.

**Menu manager.** Items grouped by section, with a single-item form and a bulk-paste box. The paste box shows
a live preview table and marks lines without a price before anything is sent.

**Owner and admin dashboards.** Stat tiles and weekly line/bar charts (Chart.js), with the same numbers
available as a table for screen readers and for anyone who prefers figures.

## 5. Front-end architecture

- **Templates only.** Each page is a PHP view in `app/views/` that receives plain arrays; it never runs SQL.
  Shared pieces live in `app/views/partials/` (card, icons, restaurant form, lookup list).
- **Page contract.** `docs/page_contract.md` fixes each page's URL and data fields. Screens were built against
  mock data of exactly that shape (`app/mock/mock_data.php`, viewable at `public/preview.php`), so the front
  end never waited for the back end.
- **Progressive enhancement.** All forms work without JavaScript. `app.js` (no build step, ~600 lines) adds
  live filtering, the wizard, favourites without reload, the map, charts and small helpers.
- **Offline-safe assets.** Bootstrap, Chart.js and the font are stored in the repo, not loaded from a CDN.

## 6. Accessibility

- `lang="ar" dir="rtl"`, a "skip to content" link, and landmark elements (`nav`, `main`, `aside`, `footer`).
- Every input has a visible or visually-hidden label; groups of chips are `fieldset`/`legend`.
- Visible focus outline (3 px terracotta) on every interactive element; icon-only buttons have `aria-label`.
- Colour is never the only signal: prices have text equivalents, open/closed is written out.
- Live regions announce result counts, wizard progress and toasts.
- Charts have a text alternative (data table) and `role="img"` labels.
- `prefers-reduced-motion` turns animations off.

## 7. Usability testing (week 8 — to fill in)

Method: 5+ participants, task-based, think-aloud, on their own phones. Task sheet: `docs/user_test_script.md`.

| # | Task | Success (n/5) | Avg. time | Main problem observed |
|---|---|---|---|---|
| 1 | Find a family restaurant within a medium budget that is open now | | | |
| 2 | Find where to eat mansaf and its cheapest price | | | |
| 3 | Use Help me choose and open the first suggestion | | | |
| 4 | Save a restaurant to favourites and find it again | | | |
| 5 | Write a review | | | |

Top 3 problems found and the fix applied: _(fill in)_.

## 8. Prototype vs final

_(Insert side-by-side figures: prototype home / results / restaurant page vs final screenshots.)_
Main changes: live filters instead of a "search" button, filters moved into a drawer on the phone, fixed
Call/Directions bar on the phone, Google rating shown separately from site reviews, and a separate panel
layout for owner and admin.
