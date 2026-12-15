<?php

// The reasons in the report dialog on the restaurant page
function report_reasons()
{
    return ['إساءة أو كلام غير لائق', 'إعلان أو رسائل مزعجة', 'لا علاقة له بالمطعم', 'معلومات كاذبة'];
}

// Approved reviews of a restaurant, newest first
function get_place_reviews($pdo, $place_id)
{
    $stmt = $pdo->prepare("SELECT r.review_id, r.user_id, u.username, r.rating, r.comment, r.owner_reply, r.created_at
                           FROM review r
                           JOIN app_user u ON u.user_id = r.user_id
                           WHERE r.place_id = ? AND r.status = 'approved'
                           ORDER BY r.created_at DESC, r.review_id DESC");
    $stmt->execute([$place_id]);
    return $stmt->fetchAll();
}

// My review of a restaurant (approved or removed), or false
function get_my_review($pdo, $user_id, $place_id)
{
    $stmt = $pdo->prepare("SELECT r.review_id, r.user_id, u.username, r.rating, r.comment, r.owner_reply, r.status, r.created_at
                           FROM review r
                           JOIN app_user u ON u.user_id = r.user_id
                           WHERE r.user_id = ? AND r.place_id = ?");
    $stmt->execute([$user_id, $place_id]);
    return $stmt->fetch();
}

function get_review($pdo, $review_id)
{
    $stmt = $pdo->prepare("SELECT * FROM review WHERE review_id = ?");
    $stmt->execute([$review_id]);
    return $stmt->fetch();
}

// All my reviews with the restaurant name, for the profile page
function get_user_reviews($pdo, $user_id)
{
    $stmt = $pdo->prepare("SELECT r.review_id, r.place_id, p.place_name, r.rating, r.comment, r.status, r.created_at
                           FROM review r
                           JOIN place p ON p.place_id = r.place_id
                           WHERE r.user_id = ?
                           ORDER BY r.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function add_review($pdo, $user_id, $place_id, $rating, $comment)
{
    $stmt = $pdo->prepare("INSERT INTO review (user_id, place_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $place_id, $rating, $comment]);
    update_place_rating($pdo, $place_id);
}

function edit_review($pdo, $review_id, $rating, $comment)
{
    $stmt = $pdo->prepare("UPDATE review SET rating = ?, comment = ?, updated_at = NOW() WHERE review_id = ?");
    $stmt->execute([$rating, $comment, $review_id]);
}

function delete_review($pdo, $review_id)
{
    $stmt = $pdo->prepare("DELETE FROM review WHERE review_id = ?");
    $stmt->execute([$review_id]);
}

// The restaurant's rating is the average of its approved reviews (NULL when there are none).
// Call it after every change to a review.
function update_place_rating($pdo, $place_id)
{
    $stmt = $pdo->prepare("UPDATE place SET
                               rating = (SELECT ROUND(AVG(rating), 1) FROM review WHERE place_id = ? AND status = 'approved'),
                               review_count = (SELECT COUNT(*) FROM review WHERE place_id = ? AND status = 'approved')
                           WHERE place_id = ?");
    $stmt->execute([$place_id, $place_id, $place_id]);
}

function has_reported($pdo, $user_id, $review_id)
{
    $stmt = $pdo->prepare("SELECT report_id FROM review_report WHERE user_id = ? AND review_id = ?");
    $stmt->execute([$user_id, $review_id]);
    return $stmt->fetch() != false;
}

function add_report($pdo, $user_id, $review_id, $reason)
{
    $stmt = $pdo->prepare("INSERT INTO review_report (review_id, user_id, reason) VALUES (?, ?, ?)");
    $stmt->execute([$review_id, $user_id, $reason]);
}

// The moderation queue: approved reviews with open reports, most reported first
function get_report_queue($pdo)
{
    $reports = $pdo->query("SELECT r.review_id, r.place_id, p.place_name, u.username AS author, r.rating, r.comment, r.created_at,
                                   COUNT(rr.report_id) AS report_count, MAX(rr.created_at) AS last_reported_at
                            FROM review r
                            JOIN review_report rr ON rr.review_id = r.review_id AND rr.resolved_at IS NULL
                            JOIN place p ON p.place_id = r.place_id
                            JOIN app_user u ON u.user_id = r.user_id
                            WHERE r.status = 'approved'
                            GROUP BY r.review_id, r.place_id, p.place_name, u.username, r.rating, r.comment, r.created_at
                            ORDER BY report_count DESC, last_reported_at DESC")->fetchAll();

    $stmt = $pdo->prepare("SELECT DISTINCT reason FROM review_report WHERE review_id = ? AND resolved_at IS NULL");
    foreach ($reports as $i => $report) {
        $stmt->execute([$report['review_id']]);
        $reports[$i]['reasons'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    return $reports;
}

// Keep: the review stays, its open reports are closed
function close_reports($pdo, $review_id)
{
    $stmt = $pdo->prepare("UPDATE review_report SET resolved_at = NOW() WHERE review_id = ? AND resolved_at IS NULL");
    $stmt->execute([$review_id]);
}

// Remove: the review is hidden (not deleted, so the user cannot post it again), and the rating is recalculated
function remove_review($pdo, $review_id, $place_id)
{
    $stmt = $pdo->prepare("UPDATE review SET status = 'removed' WHERE review_id = ?");
    $stmt->execute([$review_id]);
    close_reports($pdo, $review_id);
    update_place_rating($pdo, $place_id);
}

// Is this user the owner the admin linked to this restaurant?
function is_place_owner($pdo, $user_id, $place_id)
{
    $stmt = $pdo->prepare("SELECT place_id FROM place WHERE place_id = ? AND owner_id = ?");
    $stmt->execute([$place_id, $user_id]);
    return $stmt->fetch() != false;
}

function save_owner_reply($pdo, $review_id, $reply)
{
    $stmt = $pdo->prepare("UPDATE review SET owner_reply = ? WHERE review_id = ?");
    $stmt->execute([$reply, $review_id]);
}
