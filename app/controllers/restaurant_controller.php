<?php

function restaurants_page($pdo)
{
    $restaurants = get_restaurants($pdo);

    view('results', [
        'title' => 'المطاعم',
        'restaurants' => $restaurants,
    ]);
}

function restaurant_page($pdo, $id)
{
    $restaurant = get_restaurant($pdo, $id);

    if (!$restaurant) {
        not_found();
        return;
    }

    if (!isset($_SESSION['viewed'][$id])) {
        log_event($pdo, $id, 'view');
        $_SESSION['viewed'][$id] = true;
    }

    view('restaurant', [
        'title' => $restaurant['place_name'],
        'restaurant' => $restaurant,
    ]);
}
