<?php

function event_submit($pdo, $id, $event_type)
{
    $restaurant = get_restaurant_for_edit($pdo, $id);

    if ($restaurant) {
        log_event($pdo, $id, $event_type);
    }
}