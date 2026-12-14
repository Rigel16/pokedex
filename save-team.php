<?php
// Step 7: POST save-team.php (the "Enregistrer l'équipe" form) -> saves the team, then redirects.
// Levels: ★ easy, ★★ medium.

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$team = getTeam();

if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

// TODO ★★ Save the team with prepared queries: one INSERT into team, then one INSERT into team_member
//         per Pokémon. Then redirect to my-teams.php?saved=<the new team id>.
//         Instructions: step 7 page, section « Enregistrer ».

