<?php

function get_total_votes($ideas)
{
    $totalVotes = 0;

    foreach ($ideas as $idea) {
        $totalVotes += $idea['votes'];
    }

    return $totalVotes;
}
