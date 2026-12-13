
<?php

require_once 'Database.php';

$id = $_GET['id'] ?? null;

if ($id) {

    $db = new Database();

    $db->executeQuery(
        "DELETE FROM absences WHERE id = ?",
        [$id]
    );

    header("Location: index.php?msg=suppression");
    exit;
}

header("Location: index.php");
exit;

?>
