<?php

/*
 * Help me choose: the visitor answers 4 questions, and every published restaurant gets a match %.
 *
 * The match is a weighted average of up to 5 parts, each between 0 and 1:
 *   needs     share of the asked occasion, cuisine and amenities that the restaurant has
 *   budget    1 if the price is within the budget, 0.4 if one level above, 0 if more
 *   rating    the site rating, pulled towards 3.5 when there are few reviews,
 *             so 1 review of 5 stars does not beat 80 reviews of 4.8
 *   open      1 if open now
 *   distance  1 at 0 km down to 0 at 10 km (only when the visitor shares the location)
 * A part that was not asked is left out and the others count more,
 * so a perfect match can still reach 100%. The weights live in the setting table.
 */

function default_weights()
{
    return ['weight_needs' => 35, 'weight_budget' => 25, 'weight_rating' => 20, 'weight_open' => 10, 'weight_distance' => 10];
}

// The 5 weights from the setting table, or the default when a row is missing
function get_weights($pdo)
{
    $saved = $pdo->query("SELECT setting_key, setting_value FROM setting")->fetchAll(PDO::FETCH_KEY_PAIR);

    $weights = [];
    foreach (default_weights() as $key => $default) {
        $weights[$key] = isset($saved[$key]) ? (float) $saved[$key] : $default;
    }

    return $weights;
}

function save_weight($pdo, $key, $value)
{
    $stmt = $pdo->prepare("INSERT INTO setting (setting_key, setting_value) VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute([$key, $value]);
}

// Scores one restaurant card against the answers. It uses no database, so tests/choose_test.php can test it.
// $names holds the occasion, cuisine and amenity names, to write the reasons.
function score_restaurant($r, $answers, $weights, $names)
{
    $parts = [];
    $reasons = [];
    $missing = [];

    // Needs: the occasion counts as 1 item, the cuisines as 1 item (any of them), each amenity as 1 item
    $asked = 0;
    $got = 0;

    if ($answers['occasion']) {
        $asked++;
        $name = 'مناسب لـ ' . ($names['occasions'][$answers['occasion']] ?? '');
        if (in_array($answers['occasion'], $r['occasion_ids'])) {
            $got++;
            $reasons[] = $name;
        } else {
            $missing[] = 'غير مناسب لـ ' . ($names['occasions'][$answers['occasion']] ?? '');
        }
    }

    if ($answers['cuisine']) {
        $asked++;
        $found = array_intersect($answers['cuisine'], $r['category_ids']);
        if ($found) {
            $got++;
            $reasons[] = $names['cuisines'][reset($found)] ?? '';
        } else {
            $missing[] = 'لا يقدّم ' . ($names['cuisines'][$answers['cuisine'][0]] ?? '');
        }
    }

    foreach ($answers['amenity'] as $attribute_id) {
        $asked++;
        if (in_array($attribute_id, $r['attribute_ids'])) {
            $got++;
            $reasons[] = $names['attributes'][$attribute_id] ?? '';
        } else {
            $missing[] = 'بدون ' . ($names['attributes'][$attribute_id] ?? '');
        }
    }

    if ($asked > 0) {
        $parts[] = [$weights['weight_needs'], $got / $asked];
    }

    // Budget
    if ($answers['price']) {
        $over = price_to_number($r['price_range']) - $answers['price'];
        if ($over <= 0) {
            $parts[] = [$weights['weight_budget'], 1];
            array_unshift($reasons, 'ضمن ميزانيتك');
        } else {
            $parts[] = [$weights['weight_budget'], $over == 1 ? 0.4 : 0];
            $missing[] = 'أغلى من ميزانيتك';
        }
    }

    // Rating: (average * reviews + 3.5 * 3) / (reviews + 3), out of 5
    $count = (int) $r['review_count'];
    $average = (float) $r['rating'];
    $smooth = ($average * $count + 3.5 * 3) / ($count + 3);
    $parts[] = [$weights['weight_rating'], $smooth / 5];
    if ($count > 0 && $average >= 4) {
        $reasons[] = 'تقييم ' . number_format($average, 1);
    }

    // Open now
    $parts[] = [$weights['weight_open'], $r['is_open'] ? 1 : 0];
    if ($r['is_open']) {
        $reasons[] = 'مفتوح الآن';
    } elseif ($answers['open']) {
        $missing[] = 'مغلق الآن';
    }

    // Distance, only when the visitor shared the location
    if ($answers['lat'] !== null) {
        $km = distance_km($answers['lat'], $answers['lng'], $r['latitude'], $r['longitude']);
        $parts[] = [$weights['weight_distance'], max(0, 1 - $km / 10)];
        $reasons[] = 'على بعد ' . number_format($km, 1) . ' كم';
    }

    $total_weight = 0;
    $total_score = 0;
    foreach ($parts as $part) {
        $total_weight += $part[0];
        $total_score += $part[0] * $part[1];
    }
    $score = $total_weight > 0 ? $total_score / $total_weight : 0;

    return ['score' => $score, 'match' => (int) round($score * 100), 'reasons' => $reasons, 'missing' => $missing];
}

// The best 3 published restaurants for these answers, as cards with match, reasons and missing
function choose_top($pdo, $answers, $limit = 3)
{
    $weights = get_weights($pdo);
    $names = [
        'occasions' => array_column(get_occasions($pdo), 'occasion_name', 'occasion_id'),
        'cuisines' => array_column(get_categories($pdo), 'category_name', 'category_id'),
        'attributes' => array_column(get_attributes($pdo), 'attribute_name', 'attribute_id'),
    ];

    $all = search_restaurants($pdo, read_filters([]));
    $results = [];
    foreach ($all['restaurants'] as $r) {
        $results[] = array_merge($r, score_restaurant($r, $answers, $weights, $names));
    }

    // Best score first. Same score: higher rating first, then the older restaurant.
    usort($results, function ($a, $b) {
        if (round($a['score'], 6) != round($b['score'], 6)) {
            return $b['score'] <=> $a['score'];
        }
        if ((float) $a['rating'] != (float) $b['rating']) {
            return (float) $b['rating'] <=> (float) $a['rating'];
        }
        return $a['place_id'] <=> $b['place_id'];
    });

    return array_slice($results, 0, $limit);
}
