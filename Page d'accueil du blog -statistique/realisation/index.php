<?php

require_once __DIR__ . '/fonctions.php';

// Collection des idées FORGE
$ideas = [
    [
        'id' => 1,
        'type' => 'product',
        'title' => 'A smarter water bottle',
        'product' => 'Reusable water bottle',
        'category' => 'Technology',
        'description' => 'Add a simple reminder that helps people remember to drink water.',
        'votes' => 8
    ],
    [
        'id' => 2,
        'type' => 'general',
        'title' => 'A student skill-sharing community',
        'product' => '',
        'category' => 'Education',
        'description' => 'Create a place where students can teach each other skills for free.',
        'votes' => 12
    ],
    [
        'id' => 3,
        'type' => 'general',
        'title' => 'Less plastic in local shops',
        'product' => '',
        'category' => 'Environment',
        'description' => 'Encourage reusable packaging and reward customers who bring their own bags.',
        'votes' => 6
    ]
];

// Traitement des données
$totalIdeas = count($ideas);
$totalVotes = get_total_votes($ideas);

// Affichage
require_once __DIR__ . '/index-template.php';
