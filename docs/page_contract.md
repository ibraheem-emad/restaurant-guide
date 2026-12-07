# Page contract (F ↔ B1 / B2)

Every screen is a template in `app/views/`. The backend calls `view('<name>', [...])` with the variables
below. **F does not write SQL; the backend does not change the HTML.** Every template already works with
the data the current controllers send; the optional fields light up extra UI when the backend adds them.

To see every screen with mock data in this exact shape, open `http://localhost/<folder>/preview.php`
(works on localhost only, see `app/mock/mock_data.php`).

Legend: **✅ connected** = backend already sends this · **🟡 to connect** = template ready, route/controller still missing · *optional* = shown only if present.

---

## Shared

| Item | Detail |
|---|---|
| Layout | `header.php` / `footer.php`. URLs starting with `/admin` or `/owner` get the sidebar layout automatically. |
| Assets | `public/assets/css/app.css`, `public/assets/js/app.js`, Bootstrap 5.3 RTL, Chart.js and Readex Pro are all **local** (work offline at the defense). |
| Every view | `$title` (required). |
| Sidebar badge | `$reported_count` *optional* (number of reported reviews). |
| Google map | Add `define('GOOGLE_MAPS_JS_KEY', '...');` to `config/config.php` (Maps **JavaScript** key, restricted to the domain — not the Places key). Without it the map shows a friendly message. |
| Messages | Redirect with `?saved=1`, `?deleted=1`, … and the template shows the green alert. Keys per page below. |
| Errors | `$error` string → red alert. |

### Restaurant card fields (used everywhere a list of restaurants is shown)

```
place_id        int        required
place_name      string     required
categories      string "مشاوي، بيتزا" or array      required
rating          decimal | null    (avg of approved site reviews)
review_count    int        optional
price_range     'low'|'medium'|'high'   OR   price_level 1..3
is_open         bool       required (use is_open_now())
area_name       string     optional
cover           file name in public/uploads, or full URL, or null   optional
distance_km     float      optional (only when lat/lng were sent)
is_favorite     bool       optional (logged-in user only)
latitude, longitude        optional (needed for the map view)
match, reasons[], missing[]  only on help-me-choose results
```

---

## Public pages (B1)

### `/` → `home` 🟡
Today `/` shows `results`. Switch the router to a `home_page()` that sends:
- `cuisines` [{category_id, category_name}]
- `occasions` [{occasion_id, occasion_name}] *optional*
- `top_restaurants` [card] (4 or 8, published, by rating)

### `/restaurants` → `results` ✅ (basic) / 🟡 (filters)
Sends today: `restaurants`. Add:
- `cuisines`, `areas`, `occasions`, `attributes` (lookup lists for the filter panel)
- `total`, `page`, `pages` (paging)
- `api_url` = `url('/api/restaurants')` to turn on live filtering
- card fields `area_name`, `review_count`, `cover`, `latitude`, `longitude`

GET parameters sent by the form: `q`, `cuisine[]`, `price[]` (1..3), `occasion[]`, `amenity[]`, `area`, `open=1`, `sort` (`rating|price_asc|price_desc|name|distance`), `page`, `lat`, `lng`.

**`GET /api/restaurants`** (same parameters) must return:
```json
{ "total": 23, "page": 1, "pages": 3, "restaurants": [ { card fields } ] }
```
Without `api_url` the page filters the list it already has (needs `category_ids`, `occasion_ids`, `attribute_ids`, `area_id` on each card), so it also works before the API exists.

### `/restaurant/{id}` → `restaurant` ✅ (basic) / 🟡 (rest)
Sends today: `restaurant` (place row + categories, attributes, hours, is_open, menu). Add to `$restaurant` when ready:
`area_name, address, description, website, google_maps_url, google_rating, google_rating_count, review_count, occasions [names], photos [{file_name, is_cover}], is_favorite, amenities {group_name: [names]}` (if given, replaces the flat `attributes`), and per menu item `is_available`, `description`.

Extra variables: `reviews` [{review_id, user_id, username, rating, comment, created_at, owner_reply}], `my_review` (same shape or null), `similar` [card] *(could)*.
Query `?dish=منسف` highlights matching menu lines (used by dish search).
Messages: `?reviewed=1`, `?review_deleted=1`, `?reported=1`.

Forms on this page:
| Action | Method / URL | Fields |
|---|---|---|
| Add review | POST `/review/add/{place_id}` | csrf, rating 1-5, comment |
| Edit my review | POST `/review/edit/{review_id}` | csrf, rating, comment |
| Delete my review | POST `/review/delete/{review_id}` | csrf |
| Report a review | POST `/review/report/{review_id}` | csrf, reason |
| Favorite toggle | POST `/favorites/toggle/{place_id}` | csrf → if `Accept: application/json` answer `{"favorite": true}` else redirect back |
| Call / map click | POST `/event/call/{id}`, `/event/map/{id}` ✅ | sent with `navigator.sendBeacon` (+csrf) |

### `/search?q=` → `search` 🟡
`q`, `dishes` [{place_id, place_name, meal_name, price, area_name?, rating?, is_open?}] (cheapest first), `restaurants` [card] (name matches).

### `/help-me-choose` → `help_me_choose` 🟡
`occasions`, `cuisines`, `attributes`. Submits **GET** `/help-me-choose/results` with `occasion`, `price` (1|2|3|any), `cuisine[]`, `amenity[]`, `open=1`, `lat`, `lng`.

### `/help-me-choose/results` → `help_results` 🟡
`results` = top 3 cards + `match` (0-100), `reasons` ["ضمن ميزانيتك", "مدخل لكراسي متحركة", "مفتوح الآن"], `missing` *optional* ["أغلى من ميزانيتك"]; `answers` *optional* [short texts of what the user picked].

### `/login`, `/register` ✅
`error`. Login also shows `?registered=1`.

### `/profile` → `profile` 🟡
`user` {username, email}, `my_reviews` [{review_id, place_id, place_name, rating, comment, created_at, status?}], `error_name`, `error_password`.
Forms: POST `/profile/name` (username) · POST `/profile/password` (current_password, new_password). Messages `?name_saved=1`, `?password_saved=1`.

### `/favorites` → `favorites` 🟡
`restaurants` [card].

---

## Owner (B1 reply, B2 stats)

### `/owner` → `owner_home` ✅ (views) / 🟡 (clicks, reviews)
`restaurants` [{place_id, place_name, rating?, review_count?, events [{week_start, week_end, views, calls?, maps?}] newest first, reviews [{review_id, username, rating, comment, created_at, owner_reply}] *optional*}].
Adding `calls` and `maps` to `get_weekly_events()` turns on the two extra chart lines.
Reply: POST `/owner/reply/{review_id}` with `owner_reply` → redirect `/owner?replied=1`.

---

## Admin (B2)

| URL | View | Status | Variables |
|---|---|---|---|
| `/admin` | admin_home | ✅ | totals {restaurants, users, reviews, reported, new_reviews_week?}, weeks, top_restaurants, latest_reviews |
| `/admin/restaurants?status=&q=` | admin_restaurants | ✅ (`q` 🟡) | status, restaurants [{place_id, place_name, price_range, status, area_name?, google_place_id?}] |
| `/admin/add-restaurant` | admin_add_restaurant | ✅ | error, areas, categories, attributes, occasions. **After import also:** restaurant (pre-filled), google_fields [names], checked_*, hours |
| `/admin/edit-restaurant/{id}` | admin_edit_restaurant | ✅ | as today, + google_fields *optional*. Shows "تحديث من Google" (POST `/admin/refresh/{id}`) when `google_place_id` is set; message `?refreshed=1` |
| `/admin/menu/{id}` | admin_menu | ✅ | error, restaurant, meals [{meal_id, meal_name, price, category_name, is_available?, sort_order?}], categories. 🟡 Bulk paste POST `/admin/menu-bulk/{id}` field `bulk_lines` (one line: `price, item, section`), redirect `?bulk=1`. 🟡 Reorder POST `/admin/meal-up/{id}` / `/admin/meal-down/{id}` (buttons appear when `sort_order` is sent) |
| `/admin/edit-meal/{id}` | admin_edit_meal | ✅ | meal (+ `is_available` *optional* → switch, sends 0/1), categories |
| `/admin/photos/{id}` | admin_photos | ✅ | photos [{photo_id, file_name, is_cover, source?}] |
| `/admin/users?q=&role=` | admin_users | ✅ | users, restaurants (search/filter is done in the view) |
| `/admin/categories` etc. | admin_categories / attributes / areas / occasions | ✅ | the list. When rows include `google_type` (cuisine) or `google_field` (amenity), a second input with that name appears in the edit and add forms |
| `/admin/import` | admin_import | 🟡 | `search_api` = `url('/admin/import/search')` → JSON `{matches:[{google_place_id, name, address, already_imported, place_id?}]}`. Without it: normal GET `?q=` and send `q`, `matches`. Import = POST `/admin/import` (google_place_id) → render `admin_add_restaurant` pre-filled |
| `/admin/bulk-import?q=` | admin_bulk_import | 🟡 | q, matches (+ google_rating). POST `/admin/bulk-import` with `google_place_ids[]` → redirect `/admin/restaurants?status=draft&imported=1` |
| `/admin/reports` | admin_reports | 🟡 | reports [{review_id, place_id, place_name, author, rating, comment, created_at, report_count, reasons[]}]. POST `/admin/report-keep/{review_id}` (`?kept=1`), `/admin/report-remove/{review_id}` (`?removed=1`) |

Confirm dialogs use `data-confirm="..."` on the form (no inline `onsubmit`).
