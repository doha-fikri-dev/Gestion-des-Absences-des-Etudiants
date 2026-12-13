
<?php

require_once 'Database.php';

$db = new Database();

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Récupérer les informations
$absence = $db->selectOne(
    "SELECT * FROM absences WHERE id = ?",
    [$id]
);

if (!$absence) {
    header("Location: index.php");
    exit;
}

// Modifier une absence
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sql = "UPDATE absences
            SET nom_etudiant = ?, date_absence = ?, motif = ?, justifiee = ?
            WHERE id = ?";

    $params = [
        $_POST['nom_etudiant'],
        $_POST['date_absence'],
        $_POST['motif'],
        isset($_POST['justifiee']) ? 1 : 0,
        $id
    ];

    $db->executeQuery($sql, $params);

    header("Location: index.php?msg=modifier");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier absence</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6fb;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 450px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h2 {
            color: #1d4e89;
            text-align: center;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            color: white;
        }

        .modifier {
            background: #0d6efd;
        }

        .annuler {
            background: #6c757d;
        }

        .btn:hover {
            opacity: 0.8;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Modifier une absence</h2>

    <form method="POST">

        <label>Nom étudiant :</label>

        <input type="text"
               name="nom_etudiant"
               value="<?= htmlspecialchars($absence['nom_etudiant']) ?>"
               required>

        <br><br>

        <label>Date :</label>

        <input type="date"
               name="date_absence"
               value="<?= $absence['date_absence'] ?>"
               required>

        <br><br>

        <label>Motif :</label>

        <input type="text"
               name="motif"
               value="<?= htmlspecialchars($absence['motif']) ?>"
               required>

        <br><br>

        <label>
            <input type="checkbox"
                   name="justifiee"
                   <?= $absence['justifiee'] ? 'checked' : '' ?>>

            Absence justifiée
        </label>

        <br><br>

        <button type="submit" class="btn modifier">
            Modifier
        </button>

        <a href="index.php" class="btn annuler">
            Annuler
        </a>

    </form>

</div>

</body>
</html>
