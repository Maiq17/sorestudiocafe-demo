<?php

return [
    'navigation' => [
        'home' => 'Home',
        'story' => 'Our Story',
        'menu' => 'Menu',
        'gallery' => 'Gallery',
        'visit' => 'Visit Us',
    ],
    'menu' => [
        'coffee' => [
            'label' => 'Coffee',
            'items' => [
                ['signature-latte', 'SORE Signature Latte', 'A double espresso, silky milk and a soft caramel finish.', 13],
                ['spanish-latte', 'Iced Spanish Latte', 'Espresso over cold milk, ice and a little condensed milk.', 14],
                ['americano', 'Classic Americano', 'A long black coffee with a clean, gently toasted finish.', 10],
            ],
        ],
        'non-coffee' => [
            'label' => 'Non-Coffee',
            'items' => [
                ['strawberry-matcha', 'Strawberry Matcha', 'Earthy matcha, fresh milk and a layer of strawberry purée.', 15],
                ['iced-chocolate', 'Iced Chocolate', 'Dark cocoa and chilled milk, poured over ice.', 13],
                ['honey-lemon-tea', 'Honey Lemon Tea', 'Bright lemon, fragrant tea and a touch of honey.', 11],
            ],
        ],
        'food-dessert' => [
            'label' => 'Food & Dessert',
            'items' => [
                ['butter-croissant', 'Butter Croissant', 'Golden, flaky layers with a soft, buttery centre.', 9],
                ['burnt-cheesecake', 'Burnt Cheesecake', 'A caramelised top and a creamy, barely set middle.', 15],
                ['chicken-pesto', 'Chicken Pesto Sandwich', 'Chicken, basil pesto and crisp greens on toasted bread.', 18],
            ],
        ],
    ],
    'features' => [
        ['cup', 'Good coffee', 'Thoughtfully brewed, always worth the sip.'],
        ['croissant', 'Comfort food', 'Little bites and familiar favourites.'],
        ['sun', 'Good company', 'Come as you are. Stay a little longer.'],
    ],
    'gallery' => [
        ['interior', 'A corner of the café', 'Daylight falling across the café interior'],
        ['preparation', 'Behind the bar', 'A barista preparing coffee at the counter'],
        ['art', 'The finishing touch', 'A close-up of freshly poured latte art'],
        ['pastries', 'Fresh from the oven', 'Golden pastries ready for the morning'],
        ['food', 'Time for a bite', 'A freshly plated café lunch'],
        ['atmosphere', 'An afternoon at SORE', 'A relaxed afternoon in the café'],
    ],
];
