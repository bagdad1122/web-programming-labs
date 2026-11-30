
<?php

$categories = [
    'Technology',
    'Gaming',
    'Sports',
    'Education',
    'Movies',
];

sort($categories);

$topic = [
    'id' => 1,
    'title' => 'PHP Programming',
    'content' => 'Discussion about PHP development',
    'status' => 'open',
    'createdAt' => '2026-11-30',
];

echo '<h2>Forum Categories</h2>';
echo '<ul>';

foreach ($categories as $category) {
    echo '<li>'.$category.'</li>';
}

echo '</ul>';

echo '<h2>Topic Information</h2>';
echo '<ul>';

foreach ($topic as $key => $value) {
    echo '<li>'.$key.': '.$value.'</li>';
}

echo '</ul>';
