<?php

// Cleans the filters from the address: anything unexpected becomes empty
function read_filters($get)
{
    $filters = [
        'q' => trim($get['q'] ?? ''),
        'cuisine' => [],
        'price' => [],
        'occasion' => [],
        'amenity' => [],
        'area' => (int) ($get['area'] ?? 0),
        'open' => !empty($get['open']),
        'sort' => $get['sort'] ?? 'rating',
        'page' => max(1, (int) ($get['page'] ?? 1)),
        'lat' => null,
        'lng' => null,
    ];

    // cuisine[], price[], occasion[] and amenity[] are lists of numbers
    foreach (['cuisine', 'price', 'occasion', 'amenity'] as $key) {
        if (isset($get[$key]) && is_array($get[$key])) {
            foreach ($get[$key] as $value) {
                if ((int) $value > 0) {
                    $filters[$key][] = (int) $value;
                }
            }
        }
    }

    if (!in_array($filters['sort'], ['rating', 'price_asc', 'price_desc', 'name', 'distance'])) {
        $filters['sort'] = 'rating';
    }

    $lat = $get['lat'] ?? '';
    $lng = $get['lng'] ?? '';
    if (is_numeric($lat) && is_numeric($lng) && abs($lat) <= 90 && abs($lng) <= 180) {
        $filters['lat'] = (float) $lat;
        $filters['lng'] = (float) $lng;
    }

    return $filters;
}

function home_page($pdo)
{
    $top = search_restaurants($pdo, read_filters([]));

    view('home', [
        'title' => 'دليل المطاعم',
        'cuisines' => get_used_cuisines($pdo),
        'occasions' => get_occasions($pdo),
        'top_restaurants' => mark_favorites($pdo, array_slice($top['restaurants'], 0, 8)),
    ]);
}

function restaurants_page($pdo)
{
    $filters = read_filters($_GET);
    $result = search_restaurants($pdo, $filters, 12);

    view('results', [
        'title' => 'المطاعم',
        'restaurants' => mark_favorites($pdo, $result['restaurants']),
        'total' => $result['total'],
        'page' => $result['page'],
        'pages' => $result['pages'],
        'cuisines' => get_used_cuisines($pdo),
        'areas' => get_areas($pdo),
        'occasions' => get_occasions($pdo),
        'attributes' => get_attributes($pdo),
        'api_url' => url('/api/restaurants'),
    ]);
}

// GET /api/restaurants: the same search as JSON, for the live filters.
// It sends every match, so the page can show them without reloading.
function restaurants_api($pdo)
{
    $result = search_restaurants($pdo, read_filters($_GET));
    $result['restaurants'] = mark_favorites($pdo, $result['restaurants']);
    json_response($result);
}

function restaurant_page($pdo, $id)
{
    // The admin can also open drafts and hidden restaurants, to check them
    $is_admin = ($_SESSION['role'] ?? '') == 'admin';
    $restaurant = get_restaurant($pdo, $id, !$is_admin);

    if (!$restaurant) {
        not_found();
        return;
    }

    if (!isset($_SESSION['viewed'][$id])) {
        log_event($pdo, $id, 'view');
        $_SESSION['viewed'][$id] = true;
    }

    $my_review = null;
    if (isset($_SESSION['user_id'])) {
        $restaurant['is_favorite'] = is_favorite($pdo, $_SESSION['user_id'], $id);
        $my_review = get_my_review($pdo, $_SESSION['user_id'], $id);

        // A review the admin removed is not shown, even to its writer
        if (!$my_review || $my_review['status'] != 'approved') {
            $my_review = null;
        }
    }

    $all_reviews = get_place_reviews($pdo, $id);
    $review_pages = max(1, (int) ceil(count($all_reviews) / 10));
    $review_page = min(max(1, (int) ($_GET['reviews_page'] ?? 1)), $review_pages);

    view('restaurant', [
        'title' => $restaurant['place_name'],
        'restaurant' => $restaurant,
        'reviews' => array_slice($all_reviews, ($review_page - 1) * 10, 10),
        'review_page' => $review_page,
        'review_pages' => $review_pages,
        'my_review' => $my_review,
    ]);
}

function search_page($pdo)
{
    $q = trim($_GET['q'] ?? '');
    $result = ['restaurants' => [], 'dishes' => []];

    if ($q != '') {
        $result = search_dishes($pdo, $q);
    }

    view('search', [
        'title' => 'بحث',
        'q' => $q,
        'restaurants' => mark_favorites($pdo, $result['restaurants']),
        'dishes' => $result['dishes'],
    ]);
}
