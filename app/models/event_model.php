<?php

function log_event($pdo, $place_id, $event_type)
{
    $stmt = $pdo->prepare("INSERT INTO place_event (place_id, event_type) VALUES (?, ?)");
    $stmt->execute([$place_id, $event_type]);
}