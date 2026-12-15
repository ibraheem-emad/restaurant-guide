<?php

// Rating 1 to 5 and a comment of up to 1000 letters. Returns true when both are fine.
function review_form_ok($rating, $comment)
{
    return $rating >= 1 && $rating <= 5 && mb_strlen($comment) <= 1000;
}

// POST /review/add/{place_id}
function add_review_submit($pdo, $place_id)
{
    require_role('user');

    $restaurant = get_restaurant($pdo, $place_id);
    if (!$restaurant) {
        not_found();
        return;
    }

    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    // One review per user per restaurant (UNIQUE in the database too).
    // This also stops a user from writing again a review the admin removed.
    if (!review_form_ok($rating, $comment) || get_my_review($pdo, $_SESSION['user_id'], $place_id)) {
        redirect('/restaurant/' . $place_id . '#reviews');
    }

    add_review($pdo, $_SESSION['user_id'], $place_id, $rating, $comment);
    redirect('/restaurant/' . $place_id . '?reviewed=1#reviews');
}

// POST /review/edit/{review_id}
function edit_review_submit($pdo, $review_id)
{
    require_role('user');

    // Only the writer can edit, and only while the admin has not removed it
    $review = get_review($pdo, $review_id);
    if (!$review || $review['user_id'] != $_SESSION['user_id'] || $review['status'] != 'approved') {
        not_found();
        return;
    }

    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if (!review_form_ok($rating, $comment)) {
        redirect('/restaurant/' . $review['place_id'] . '#reviews');
    }

    edit_review($pdo, $review_id, $rating, $comment);
    update_place_rating($pdo, $review['place_id']);
    redirect('/restaurant/' . $review['place_id'] . '?reviewed=1#reviews');
}

// POST /review/delete/{review_id}
function delete_review_submit($pdo, $review_id)
{
    require_role('user');

    $review = get_review($pdo, $review_id);
    if (!$review || $review['user_id'] != $_SESSION['user_id'] || $review['status'] != 'approved') {
        not_found();
        return;
    }

    delete_review($pdo, $review_id);
    update_place_rating($pdo, $review['place_id']);
    redirect('/restaurant/' . $review['place_id'] . '?review_deleted=1#reviews');
}

// POST /review/report/{review_id}: any logged-in user can report someone else's review once
function report_review_submit($pdo, $review_id)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    $review = get_review($pdo, $review_id);
    if (!$review || $review['status'] != 'approved') {
        not_found();
        return;
    }

    $reason = $_POST['reason'] ?? '';
    $back = '/restaurant/' . $review['place_id'];

    if ($review['user_id'] == $_SESSION['user_id'] || !in_array($reason, report_reasons())) {
        redirect($back . '#reviews');
    }

    if (!has_reported($pdo, $_SESSION['user_id'], $review_id)) {
        add_report($pdo, $_SESSION['user_id'], $review_id, $reason);
    }

    redirect($back . '?reported=1#reviews');
}

// GET /admin/reports: the moderation queue
function reports_page($pdo)
{
    require_role('admin');

    view('admin_reports', [
        'title' => 'التقييمات المُبلّغ عنها',
        'reports' => get_report_queue($pdo),
    ]);
}

// POST /admin/report-keep/{review_id}
function keep_report_submit($pdo, $review_id)
{
    require_role('admin');

    close_reports($pdo, $review_id);
    redirect('/admin/reports?kept=1');
}

// POST /admin/report-remove/{review_id}
function remove_report_submit($pdo, $review_id)
{
    require_role('admin');

    $review = get_review($pdo, $review_id);
    if ($review) {
        remove_review($pdo, $review_id, $review['place_id']);
    }

    redirect('/admin/reports?removed=1');
}

// POST /owner/reply/{review_id}: only the owner linked to the restaurant can reply
function owner_reply_submit($pdo, $review_id)
{
    require_role('owner');

    $review = get_review($pdo, $review_id);
    if (!$review || $review['status'] != 'approved' || !is_place_owner($pdo, $_SESSION['user_id'], $review['place_id'])) {
        not_found();
        return;
    }

    $reply = trim($_POST['owner_reply'] ?? '');
    if (mb_strlen($reply) < 2 || mb_strlen($reply) > 500) {
        redirect('/owner');
    }

    save_owner_reply($pdo, $review_id, $reply);
    redirect('/owner?replied=1');
}
