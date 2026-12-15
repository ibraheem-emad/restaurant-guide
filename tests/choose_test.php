<?php

// Tests the help me choose score with fixed data (no database), so the results never change.
// Run: C:\xampp\php\php.exe tests\choose_test.php

require __DIR__ . '/../app/models/restaurant_model.php';
require __DIR__ . '/../app/models/choose_model.php';

$weights = default_weights();
$names = [
    'occasions' => [1 => 'عائلة', 2 => 'أصدقاء', 4 => 'مناسبة خاصة'],
    'cuisines' => [1 => 'مشاوي', 2 => 'بيتزا', 3 => 'حلويات'],
    'attributes' => [1 => 'واي فاي', 2 => 'جلسات خارجية', 3 => 'مواقف سيارات', 4 => 'مدخل لكراسي متحركة'],
];

// The 3 restaurants of docs/sql_seeding.txt
$restaurants = [
    ['place_id' => 1, 'place_name' => 'مشاوي الريف', 'price_range' => 'medium', 'rating' => 4.5, 'review_count' => 2,
     'category_ids' => [1], 'occasion_ids' => [1, 2], 'attribute_ids' => [2, 3], 'is_open' => true,
     'latitude' => 31.9038, 'longitude' => 35.2034],
    ['place_id' => 2, 'place_name' => 'بيتزا البلد', 'price_range' => 'low', 'rating' => 3.0, 'review_count' => 1,
     'category_ids' => [2], 'occasion_ids' => [2], 'attribute_ids' => [1, 4], 'is_open' => true,
     'latitude' => 31.5326, 'longitude' => 35.0998],
    ['place_id' => 3, 'place_name' => 'حلويات الشرق', 'price_range' => 'low', 'rating' => 4.0, 'review_count' => 1,
     'category_ids' => [3], 'occasion_ids' => [1, 4], 'attribute_ids' => [1], 'is_open' => false,
     'latitude' => 32.2211, 'longitude' => 35.2544],
];

// Scores every restaurant and returns them best first
function rank($restaurants, $answers, $weights, $names)
{
    $results = [];
    foreach ($restaurants as $r) {
        $results[] = array_merge($r, score_restaurant($r, $answers, $weights, $names));
    }
    usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
    return $results;
}

// Empty answers, then each case changes what it needs
function answers($changes)
{
    $empty = ['occasion' => 0, 'price' => 0, 'cuisine' => [], 'amenity' => [], 'open' => false, 'lat' => null, 'lng' => null];
    return array_merge($empty, $changes);
}

$r1 = rank($restaurants, answers(['occasion' => 1, 'price' => 2, 'cuisine' => [1], 'amenity' => [3]]), $weights, $names);
$r2 = rank($restaurants, answers(['occasion' => 2, 'price' => 1, 'amenity' => [4]]), $weights, $names);
$r3 = rank($restaurants, answers(['price' => 1]), $weights, $names);
$r4 = rank($restaurants, answers([]), $weights, $names);
$r5 = rank($restaurants, answers(['cuisine' => [3], 'lat' => 32.2211, 'lng' => 35.2544]), $weights, $names);

$tests = [
    ['1. Family, medium budget, grill, parking: مشاوي الريف wins', $r1[0]['place_id'] == 1 && $r1[0]['match'] >= 90, true],
    ['1. The winner misses nothing',                                 $r1[0]['missing'], []],
    ['2. Friends, cheap, wheelchair access: بيتزا البلد wins',      $r2[0]['place_id'] == 2, true],
    ['2. The closed sweets shop comes last',                         $r2[2]['place_id'] == 3, true],
    ['3. Cheap budget: the medium-priced grill says it is over',     in_array('أغلى من ميزانيتك', $r3[array_search(1, array_column($r3, 'place_id'))]['missing']), true],
    ['4. Nothing asked: best rated and open first (1, 2, 3)',        array_column($r4, 'place_id'), [1, 2, 3]],
    ['4. No match goes over 100%',                                   max(array_column($r4, 'match')) <= 100, true],
    ['5. Sweets, near Nablus: حلويات الشرق wins even when closed',   $r5[0]['place_id'] == 3, true],
    ['5. Its reasons show the distance',                             in_array('على بعد 0.0 كم', $r5[0]['reasons']), true],
];

foreach ($tests as $test) {
    $result = $test[1] === $test[2] ? 'PASS' : 'FAIL';
    echo $result . '  ' . $test[0] . "\n";
}
