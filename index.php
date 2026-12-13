
<?php

require_once 'Database.php';

$db = new Database();

$recherche = $_GET['recherche'] ?? '';

if ($recherche != '') {

    $absences = $db->selectAll(
        "SELECT * FROM absences
         WHERE nom_etudiant LIKE ?
         ORDER BY date_absence DESC",
        ["%$recherche%"]
    );

} else {

    $absences = $db->selectAll(
        "SELECT * FROM absences ORDER BY date_absence DESC"
    );

}

// Nombre total
$total = $db->count(
    "SELECT COUNT(*) FROM absences"
);

// Absences non justifiées
$nonJustifiees = $db->count(
    "SELECT COUNT(*) FROM absences WHERE justifiee = 0"
);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <title>Gestion des Absences</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6fb;
            margin: 40px;
        }

        h2 {
            color: #1d4e89;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #1d4e89;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .btn {
            padding: 9px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            display: inline-block;
        }

        button {
            background: #1d4e89;
        }

        .add {
            background: #198754;
        }

        .edit {
            background: #0d6efd;
        }

        .delete {
            background: #dc3545;
        }

        .message {
            color: green;
            background: #d1e7dd;
            padding: 12px;
            border-radius: 5px;
        }

        .stats {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }

    </style>

</head>

<body>

    <h2>Liste des Absences</h2>

    <?php if (isset($_GET['msg'])): ?>

    <?php if ($_GET['msg'] == 'ajout'): ?>
        <p class="message">Absence ajoutée avec succès !</p>

    <?php elseif ($_GET['msg'] == 'modifier'): ?>
        <p class="message">Absence modifiée avec succès !</p>

    <?php elseif ($_GET['msg'] == 'suppression'): ?>
        <p class="message">Absence supprimée avec succès !</p>
    <?php endif; ?>

    <script>
        setTimeout(function() {
            let message = document.querySelector('.message');

            if (message) {
                message.style.display = 'none';
            }

            window.history.replaceState({}, document.title, 'index.php');
        }, 3000);
    </script>

<?php endif; ?>


    <form method="GET">

        <input type="text"
               name="recherche"
               placeholder="Chercher un étudiant"
               value="<?= htmlspecialchars($recherche) ?>">

        <button type="submit">Rechercher</button>

        <a href="index.php" class="btn delete">Réinitialiser</a>

    </form>

    <div class="stats">

        <p>
            Nombre total des absences :
            <strong><?= $total ?></strong>
        </p>

        <p>
            Nombre des absences non justifiées :
            <strong><?= $nonJustifiees ?></strong>
        </p>

    </div>


    <a href="ajouter.php" class="btn add">
        + Ajouter une absence
    </a>


    <table>

        <tr>
            <th>ID</th>
            <th>Etudiant</th>
            <th>Date</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>


        <?php foreach ($absences as $abs): ?>

        <tr>

            <td><?= $abs['id'] ?></td>

            <td><?= htmlspecialchars($abs['nom_etudiant']) ?></td>

            <td><?= htmlspecialchars($abs['date_absence']) ?></td>

            <td><?= htmlspecialchars($abs['motif']) ?></td>

            <td>
                <?= $abs['justifiee'] ? 'Justifiée' : 'Non justifiée' ?>
            </td>

            <td>

                <a href="modifier.php?id=<?= $abs['id'] ?>"
                   class="btn edit">
                    Modifier
                </a>

                <a href="supprimer.php?id=<?= $abs['id'] ?>"
                   class="btn delete"
                   onclick="return confirm('Voulez-vous supprimer cette absence ?')">
                    Supprimer
                </a>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>

