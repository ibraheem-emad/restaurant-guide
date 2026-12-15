<?php

function owner_page($pdo)
{
    require_role('owner');

    $restaurants = get_owner_restaurants($pdo, $_SESSION['user_id']);

    foreach ($restaurants as $i => $restaurant) {
        $restaurants[$i]['events'] = get_weekly_events($pdo, $restaurant['place_id']);
        $restaurants[$i]['reviews'] = get_place_reviews($pdo, $restaurant['place_id']);
    }

    view('owner_home', [
        'title' => 'لوحة صاحب المطعم',
        'restaurants' => $restaurants,
    ]);
}