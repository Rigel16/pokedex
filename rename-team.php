<?php
// POST rename-team.php (the "Renommer" button of my-teams.php) -> renames a team, then redirects.

require __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my-teams.php');
    exit;
}

$id = (int) filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');

if ($name === '' || mb_strlen($name) > 40) {
    header('Location: my-teams.php?error=rename');
    exit;
}

$statement = getDb()->prepare('UPDATE team SET name = :name WHERE id = :id');
$statement->execute(['name' => $name, 'id' => $id]);

header('Location: my-teams.php?renamed=1');
exit;
