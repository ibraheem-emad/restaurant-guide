<?php

function get_weekly_events($pdo, $place_id)
{
    $stmt = $pdo->prepare("SELECT DATE(created_at - INTERVAL WEEKDAY(created_at) DAY) AS week_start,
                                  DATE(created_at - INTERVAL WEEKDAY(created_at) DAY) + INTERVAL 6 DAY AS week_end,
                                  COUNT(*) AS views
                           FROM place_event
                           WHERE place_id = ? AND event_type = 'view' AND created_at >= CURDATE() - INTERVAL 8 WEEK
                           GROUP BY week_start, week_end
                           ORDER BY week_start DESC");
    $stmt->execute([$place_id]);
    return $stmt->fetchAll();
}

function get_owner_restaurants($pdo, $user_id)
{
    $stmt = $pdo->prepare("SELECT place_id, place_name, rating, review_count FROM place WHERE owner_id = ? ORDER BY place_name");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function get_site_totals($pdo)
{
    return $pdo->query("SELECT
                            (SELECT COUNT(*) FROM place WHERE status = 'published') AS restaurants,
                            (SELECT COUNT(*) FROM app_user) AS users,
                            (SELECT COUNT(*) FROM review WHERE status = 'approved') AS reviews,
                            (SELECT COUNT(DISTINCT rr.review_id) FROM review_report rr
                             JOIN review r ON r.review_id = rr.review_id
                             WHERE rr.resolved_at IS NULL AND r.status = 'approved') AS reported")->fetch();
}

function get_site_weekly_events($pdo)
{
    return $pdo->query("SELECT DATE(created_at - INTERVAL WEEKDAY(created_at) DAY) AS week_start,
                               DATE(created_at - INTERVAL WEEKDAY(created_at) DAY) + INTERVAL 6 DAY AS week_end,
                               COUNT(*) AS views
                        FROM place_event
                        WHERE event_type = 'view' AND created_at >= CURDATE() - INTERVAL 8 WEEK
                        GROUP BY week_start, week_end
                        ORDER BY week_start DESC")->fetchAll();
}

function get_top_restaurants($pdo)
{
    return $pdo->query("SELECT p.place_id, p.place_name, COUNT(*) AS views
                        FROM place_event e
                        JOIN place p ON p.place_id = e.place_id
                        WHERE e.event_type = 'view' AND e.created_at >= CURDATE() - INTERVAL 7 DAY
                        GROUP BY p.place_id, p.place_name
                        ORDER BY views DESC
                        LIMIT 5")->fetchAll();
}

function get_latest_reviews($pdo)
{
    return $pdo->query("SELECT r.rating, r.comment, u.username, p.place_name
                        FROM review r
                        JOIN app_user u ON u.user_id = r.user_id
                        JOIN place p ON p.place_id = r.place_id
                        WHERE r.status = 'approved'
                        ORDER BY r.created_at DESC
                        LIMIT 5")->fetchAll();
}