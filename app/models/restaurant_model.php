<?php

// The filters send prices as 1, 2, 3. The place table stores low, medium, high.
function price_to_number($price_range)
{
    $numbers = ['low' => 1, 'medium' => 2, 'high' => 3];
    return $numbers[$price_range] ?? 0;
}

function number_to_price($number)
{
    $prices = [1 => 'low', 2 => 'medium', 3 => 'high'];
    return $prices[$number] ?? '';
}

// Distance in km between two points (haversine formula, earth radius 6371 km)
function distance_km($lat1, $lng1, $lat2, $lng2)
{
    $d_lat = deg2rad($lat2 - $lat1);
    $d_lng = deg2rad($lng2 - $lng1);
    $a = sin($d_lat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($d_lng / 2) ** 2;
    return 2 * 6371 * asin(min(1, sqrt($a)));
}

// The columns every restaurant card needs
function card_sql()
{
    return "SELECT p.place_id, p.place_name, p.rating, p.review_count, p.price_range,
                   p.latitude, p.longitude, p.area_id, a.area_name,
                   (SELECT file_name FROM photo WHERE photo.place_id = p.place_id AND is_cover = 1 LIMIT 1) AS cover
            FROM place p
            LEFT JOIN area a ON a.area_id = p.area_id";
}

// Adds categories, the ids the live filters need, and open now to each card
function add_card_details($pdo, $restaurants)
{
    $stmt = $pdo->prepare("SELECT c.category_name
                           FROM place_category pc
                           JOIN category c ON c.category_id = pc.category_id
                           WHERE pc.place_id = ?");

    foreach ($restaurants as $i => $r) {
        $id = $r['place_id'];

        $stmt->execute([$id]);
        $restaurants[$i]['categories'] = implode('، ', $stmt->fetchAll(PDO::FETCH_COLUMN));

        $restaurants[$i]['category_ids'] = get_restaurant_category_ids($pdo, $id);
        $restaurants[$i]['occasion_ids'] = get_restaurant_occasion_ids($pdo, $id);
        $restaurants[$i]['attribute_ids'] = get_restaurant_attribute_ids($pdo, $id);

        $hours = get_hours($pdo, $id);
        $restaurants[$i]['is_open'] = is_open_now($hours, date('w'), date('H:i:s'));
    }

    return $restaurants;
}

// Published restaurants that match the filters (see read_filters in restaurant_controller.php).
// Returns the cards of one page, plus total, page and pages.
function search_restaurants($pdo, $filters, $per_page = 0)
{
    $sql = card_sql() . " WHERE p.status = 'published'";
    $params = [];

    if ($filters['q'] != '') {
        // addcslashes: a % or _ typed by the visitor is searched for as itself
        $like = '%' . addcslashes($filters['q'], '%_\\') . '%';
        $sql .= " AND (p.place_name LIKE ? OR EXISTS (SELECT 1 FROM place_category pc
                         JOIN category c ON c.category_id = pc.category_id
                         WHERE pc.place_id = p.place_id AND c.category_name LIKE ?))";
        $params[] = $like;
        $params[] = $like;
    }

    // Cuisines: the restaurant has at least one of the ticked ones
    if ($filters['cuisine']) {
        $marks = implode(', ', array_fill(0, count($filters['cuisine']), '?'));
        $sql .= " AND EXISTS (SELECT 1 FROM place_category pc WHERE pc.place_id = p.place_id AND pc.category_id IN ($marks))";
        $params = array_merge($params, $filters['cuisine']);
    }

    if ($filters['price']) {
        $marks = implode(', ', array_fill(0, count($filters['price']), '?'));
        $sql .= " AND p.price_range IN ($marks)";
        foreach ($filters['price'] as $number) {
            $params[] = number_to_price($number);
        }
    }

    // Occasions and amenities: the restaurant must have all of the ticked ones
    foreach ($filters['occasion'] as $occasion_id) {
        $sql .= " AND EXISTS (SELECT 1 FROM place_occasion po WHERE po.place_id = p.place_id AND po.occasion_id = ?)";
        $params[] = $occasion_id;
    }
    foreach ($filters['amenity'] as $attribute_id) {
        $sql .= " AND EXISTS (SELECT 1 FROM place_attribute pa WHERE pa.place_id = p.place_id AND pa.attribute_id = ?)";
        $params[] = $attribute_id;
    }

    if ($filters['area'] > 0) {
        $sql .= " AND p.area_id = ?";
        $params[] = $filters['area'];
    }

    $orders = [
        'rating' => 'p.rating DESC, p.review_count DESC, p.place_name',
        'price_asc' => "FIELD(p.price_range, 'low', 'medium', 'high'), p.rating DESC",
        'price_desc' => "FIELD(p.price_range, 'low', 'medium', 'high') DESC, p.rating DESC",
        'name' => 'p.place_name',
        'distance' => 'p.rating DESC, p.place_name',
    ];
    $sql .= " ORDER BY " . $orders[$filters['sort']];

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $restaurants = add_card_details($pdo, $stmt->fetchAll());

    // Open now is worked out in PHP from the hours, so it is filtered here
    if ($filters['open']) {
        $restaurants = array_values(array_filter($restaurants, fn($r) => $r['is_open']));
    }

    // Near me: every card gets its distance, and "distance" sorts nearest first
    if ($filters['lat'] !== null) {
        foreach ($restaurants as $i => $r) {
            $restaurants[$i]['distance_km'] = round(distance_km($filters['lat'], $filters['lng'], $r['latitude'], $r['longitude']), 1);
        }
        if ($filters['sort'] == 'distance') {
            usort($restaurants, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);
        }
    }

    $total = count($restaurants);
    $page = 1;
    $pages = 1;
    if ($per_page > 0) {
        $pages = max(1, (int) ceil($total / $per_page));
        $page = min($filters['page'], $pages);
        $restaurants = array_slice($restaurants, ($page - 1) * $per_page, $per_page);
    }

    return ['restaurants' => $restaurants, 'total' => $total, 'page' => $page, 'pages' => $pages];
}

// Cuisines that at least one published restaurant has (the category table also holds menu sections)
function get_used_cuisines($pdo)
{
    return $pdo->query("SELECT DISTINCT c.category_id, c.category_name
                        FROM category c
                        JOIN place_category pc ON pc.category_id = c.category_id
                        JOIN place p ON p.place_id = pc.place_id
                        WHERE p.status = 'published'
                        ORDER BY c.category_name")->fetchAll();
}

// Dish search: restaurants whose name matches, and menu items that match, cheapest first
function search_dishes($pdo, $q)
{
    $like = '%' . addcslashes($q, '%_\\') . '%';

    $stmt = $pdo->prepare(card_sql() . " WHERE p.status = 'published' AND p.place_name LIKE ? ORDER BY p.rating DESC, p.place_name");
    $stmt->execute([$like]);
    $restaurants = add_card_details($pdo, $stmt->fetchAll());

    $stmt = $pdo->prepare("SELECT p.place_id, p.place_name, a.area_name, p.rating, m.meal_name, m.price
                           FROM meal m
                           JOIN place p ON p.place_id = m.place_id
                           LEFT JOIN area a ON a.area_id = p.area_id
                           WHERE p.status = 'published' AND m.meal_name LIKE ?
                           ORDER BY m.price, m.meal_name
                           LIMIT 100");
    $stmt->execute([$like]);
    $dishes = $stmt->fetchAll();

    foreach ($dishes as $i => $dish) {
        $hours = get_hours($pdo, $dish['place_id']);
        $dishes[$i]['is_open'] = is_open_now($hours, date('w'), date('H:i:s'));
    }

    return ['restaurants' => $restaurants, 'dishes' => $dishes];
}

// One restaurant with everything its page shows. Visitors only see published ones.
function get_restaurant($pdo, $id, $published_only = true)
{
    $sql = "SELECT p.*, a.area_name FROM place p LEFT JOIN area a ON a.area_id = p.area_id WHERE p.place_id = ?";
    if ($published_only) {
        $sql .= " AND p.status = 'published'";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $restaurant = $stmt->fetch();

    if (!$restaurant) {
        return null;
    }

    $stmt = $pdo->prepare("SELECT c.category_name
                           FROM place_category pc
                           JOIN category c ON c.category_id = pc.category_id
                           WHERE pc.place_id = ?");
    $stmt->execute([$id]);
    $restaurant['categories'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $pdo->prepare("SELECT a.attribute_name
                           FROM place_attribute pa
                           JOIN attribute a ON a.attribute_id = pa.attribute_id
                           WHERE pa.place_id = ?");
    $stmt->execute([$id]);
    $restaurant['attributes'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $pdo->prepare("SELECT o.occasion_name
                           FROM place_occasion po
                           JOIN occasion o ON o.occasion_id = po.occasion_id
                           WHERE po.place_id = ?");
    $stmt->execute([$id]);
    $restaurant['occasions'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $restaurant['hours'] = get_hours($pdo, $id);
    $restaurant['is_open'] = is_open_now($restaurant['hours'], date('w'), date('H:i:s'));
    $restaurant['menu'] = get_menu($pdo, $id);
    $restaurant['photos'] = get_photos($pdo, $id);

    return $restaurant;
}

function get_hours($pdo, $place_id)
{
    $stmt = $pdo->prepare("SELECT * FROM place_hours WHERE place_id = ?");
    $stmt->execute([$place_id]);

    $hours = [];
    foreach ($stmt->fetchAll() as $row) {
        $hours[$row['day_of_week']] = $row;
    }

    return $hours;
}

function get_menu($pdo, $place_id)
{
    $stmt = $pdo->prepare("SELECT c.category_name, m.meal_name, m.price, m.is_available
                           FROM meal m
                           LEFT JOIN meal_category mc ON mc.meal_id = m.meal_id
                           LEFT JOIN category c ON c.category_id = mc.category_id
                           WHERE m.place_id = ?
                           ORDER BY c.category_name, m.sort_order");
    $stmt->execute([$place_id]);

    $menu = [];
    foreach ($stmt->fetchAll() as $row) {
        $section = $row['category_name'] ?? 'أخرى';
        $menu[$section][] = $row;
    }

    return $menu;
}
