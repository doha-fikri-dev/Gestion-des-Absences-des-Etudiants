
<?php

require_once 'Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $db = new Database();

    $sql = "INSERT INTO absences
    (nom_etudiant, date_absence, motif, justifiee)
    VALUES (?, ?, ?, ?)";

    $params = [
        $_POST['nom_etudiant'],
        $_POST['date_absence'],
        $_POST['motif'],
        isset($_POST['justifiee']) ? 1 : 0
    ];

    $db->executeQuery($sql, $params);

    header("Location: index.php?msg=ajout");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter une absence</title>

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

        .enregistrer {
            background: #198754;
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

    <h2>Nouvelle absence</h2>

    <form method="POST">

        <label>Nom étudiant :</label>

        <input type="text"
               name="nom_etudiant"
               required>

        <br><br>

        <label>Date :</label>

        <input type="date"
               name="date_absence"
               required>

        <br><br>

        <label>Motif :</label>

        <input type="text"
               name="motif"
               required>

        <br><br>

        <label>
            <input type="checkbox" name="justifiee">
            Absence justifiée
        </label>

        <br><br>

        <button type="submit" class="btn enregistrer">
            Enregistrer
        </button>

        <a href="index.php" class="btn annuler">
            Annuler
        </a>

    </form>

</div>

</body>
</html>
