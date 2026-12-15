<?php

// Cleans the wizard's answers from the address
function read_answers($get)
{
    $answers = [
        'occasion' => (int) ($get['occasion'] ?? 0),
        'price' => (int) ($get['price'] ?? 0),
        'cuisine' => [],
        'amenity' => [],
        'open' => !empty($get['open']),
        'lat' => null,
        'lng' => null,
    ];

    // "any" or a wrong value means no budget was picked
    if ($answers['price'] < 1 || $answers['price'] > 3) {
        $answers['price'] = 0;
    }

    foreach (['cuisine', 'amenity'] as $key) {
        if (isset($get[$key]) && is_array($get[$key])) {
            foreach ($get[$key] as $value) {
                if ((int) $value > 0) {
                    $answers[$key][] = (int) $value;
                }
            }
        }
    }

    $lat = $get['lat'] ?? '';
    $lng = $get['lng'] ?? '';
    if (is_numeric($lat) && is_numeric($lng) && abs($lat) <= 90 && abs($lng) <= 180) {
        $answers['lat'] = (float) $lat;
        $answers['lng'] = (float) $lng;
    }

    return $answers;
}

// GET /help-me-choose: the 4 questions
function help_page($pdo)
{
    view('help_me_choose', [
        'title' => 'ساعدني أختار',
        'occasions' => get_occasions($pdo),
        'cuisines' => get_used_cuisines($pdo),
        'attributes' => get_attributes($pdo),
    ]);
}

// GET /help-me-choose/results: the top 3 with their match and reasons
function help_results_page($pdo)
{
    $answers = read_answers($_GET);

    // Short texts of what the visitor picked, shown above the results
    $picked = [];
    $occasions = array_column(get_occasions($pdo), 'occasion_name', 'occasion_id');
    $cuisines = array_column(get_categories($pdo), 'category_name', 'category_id');
    $attributes = array_column(get_attributes($pdo), 'attribute_name', 'attribute_id');
    $budgets = [1 => 'ميزانية اقتصادية', 2 => 'ميزانية متوسطة', 3 => 'ميزانية مرتفعة'];

    if (isset($occasions[$answers['occasion']])) {
        $picked[] = $occasions[$answers['occasion']];
    }
    if ($answers['price']) {
        $picked[] = $budgets[$answers['price']];
    }
    foreach ($answers['cuisine'] as $id) {
        if (isset($cuisines[$id])) {
            $picked[] = $cuisines[$id];
        }
    }
    foreach ($answers['amenity'] as $id) {
        if (isset($attributes[$id])) {
            $picked[] = $attributes[$id];
        }
    }
    if ($answers['open']) {
        $picked[] = 'مفتوح الآن';
    }
    if ($answers['lat'] !== null) {
        $picked[] = 'قريب مني';
    }

    view('help_results', [
        'title' => 'اقتراحاتنا لك',
        'results' => choose_top($pdo, $answers),
        'answers' => $picked,
    ]);
}

// GET /admin/settings: the admin tunes the help me choose weights
function weights_page($pdo, $error = '')
{
    require_role('admin');

    view('admin_settings', [
        'title' => 'أوزان ساعدني أختار',
        'weights' => get_weights($pdo),
        'error' => $error,
    ]);
}

// POST /admin/settings
function weights_submit($pdo)
{
    require_role('admin');

    $values = [];
    foreach (default_weights() as $key => $default) {
        $value = $_POST[$key] ?? '';
        if (!is_numeric($value) || $value < 0 || $value > 100) {
            weights_page($pdo, 'كل وزن يجب أن يكون رقماً من 0 إلى 100.');
            return;
        }
        $values[$key] = $value;
    }

    if (array_sum($values) == 0) {
        weights_page($pdo, 'وزن واحد على الأقل يجب أن يكون أكبر من 0.');
        return;
    }

    foreach ($values as $key => $value) {
        save_weight($pdo, $key, $value);
    }

    redirect('/admin/settings?saved=1');
}
