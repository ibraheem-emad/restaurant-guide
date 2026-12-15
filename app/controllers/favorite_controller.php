<?php

// GET /favorites
function favorites_page($pdo)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    view('favorites', [
        'title' => 'المفضلة',
        'restaurants' => get_favorites($pdo, $_SESSION['user_id']),
    ]);
}

// POST /favorites/toggle/{place_id}: saves the restaurant, or removes it if it was saved.
// The heart button sends it with JavaScript and asks for JSON; without JavaScript we go back to the page.
function toggle_favorite_submit($pdo, $place_id)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    if (!get_restaurant($pdo, $place_id)) {
        not_found();
        return;
    }

    if (is_favorite($pdo, $_SESSION['user_id'], $place_id)) {
        remove_favorite($pdo, $_SESSION['user_id'], $place_id);
        $saved = false;
    } else {
        add_favorite($pdo, $_SESSION['user_id'], $place_id);
        $saved = true;
    }

    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        json_response(['favorite' => $saved]);
    }

    redirect('/restaurant/' . $place_id);
}
