<?php

function is_favorite($pdo, $user_id, $place_id)
{
    $stmt = $pdo->prepare("SELECT place_id FROM favorite WHERE user_id = ? AND place_id = ?");
    $stmt->execute([$user_id, $place_id]);
    return $stmt->fetch() != false;
}

function add_favorite($pdo, $user_id, $place_id)
{
    $stmt = $pdo->prepare("INSERT IGNORE INTO favorite (user_id, place_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $place_id]);
}

function remove_favorite($pdo, $user_id, $place_id)
{
    $stmt = $pdo->prepare("DELETE FROM favorite WHERE user_id = ? AND place_id = ?");
    $stmt->execute([$user_id, $place_id]);
}

// My saved restaurants as cards, newest first. Hidden and draft ones are left out.
function get_favorites($pdo, $user_id)
{
    $stmt = $pdo->prepare(card_sql() . " JOIN favorite f ON f.place_id = p.place_id
                                         WHERE f.user_id = ? AND p.status = 'published'
                                         ORDER BY f.created_at DESC");
    $stmt->execute([$user_id]);
    $restaurants = add_card_details($pdo, $stmt->fetchAll());

    foreach ($restaurants as $i => $r) {
        $restaurants[$i]['is_favorite'] = true;
    }

    return $restaurants;
}

// Fills the heart on every card the logged-in user has saved
function mark_favorites($pdo, $restaurants)
{
    if (!isset($_SESSION['user_id'])) {
        return $restaurants;
    }

    $stmt = $pdo->prepare("SELECT place_id FROM favorite WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $saved = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($restaurants as $i => $r) {
        $restaurants[$i]['is_favorite'] = in_array($r['place_id'], $saved);
    }

    return $restaurants;
}
