<?php
// Destinations (Flask: destinations).
require __DIR__ . '/config.php';

$destinations = [
    ['Maasai Mara', '🦁', 'Maasai Mara',
     "Endless savannah, the Great Migration and the Big Five. Kenya's most iconic safari destination, best with a seasoned local guide."],
    ['Diani Beach', '🏖️', 'Diani',
     'Powder-white sand and turquoise water on the south coast. Diving, kite-surfing and dhow trips at every turn.'],
    ['Lamu Island', '⛵', 'Lamu',
     'A UNESCO-listed Swahili old town with no cars — just dhows, donkeys and centuries of culture. Sunset cruises are a must.'],
    ['Amboseli', '🐘', 'Amboseli',
     "Huge elephant herds beneath the snow-capped dome of Kilimanjaro. A photographer's dream at sunrise."],
    ['Mt. Kenya · Nanyuki', '⛰️', 'Nanyuki',
     "Africa's second-highest peak. Trek ancient moorlands and glaciers with certified mountain guides from Nanyuki."],
    ['Nairobi', '🏙️', 'Nairobi',
     "The world's only capital with a national park. Street food, markets, museums and nightlife — best explored on foot with a local."],
    ['Lake Victoria · Kisumu', '🎣', 'Kisumu',
     "Africa's largest lake and home of the giant Nile perch. Fishing charters, lakeside culture and fiery sunsets."],
    ['Kajiado', '🥁', 'Kajiado',
     'Maasai heartland south of Nairobi. Manyatta visits, beadwork, jumping dances and stories around the fire.'],
];
$cards = [];
foreach ($destinations as [$name, $emoji, $qq, $blurb]) {
    $n = (int)q_val(
        'SELECT COUNT(*) FROM providers WHERE verified = 1 AND location LIKE ?',
        ["%{$qq}%"]);
    $cards[] = ['name' => $name, 'emoji' => $emoji, 'q' => $qq, 'blurb' => $blurb, 'n' => $n];
}
$me = current_user();

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/destinations.php';
require __DIR__ . '/includes/footer.php';
