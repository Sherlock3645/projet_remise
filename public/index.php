<?php

require_once __DIR__ . '/../src/Remise.php';

$resultat = null;
$montant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = $_POST['montant'] ?? '';

    if (is_numeric($montant) && $montant >= 0) {
        $remise = new Remise();
        $resultat = $remise->calcul((float) $montant);
    } else {
        $erreur = "Veuillez saisir un nombre positif.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calcul de remise</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-sizing: border-box;
            box-shadow: 0 4px 12px #0002;
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        input, button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .resultat {
            margin-top: 20px;
            color: green;
            font-weight: bold;
        }

        .erreur {
            color: red;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Calcul de remise</h1>

    <form method="POST">
        <label for="montant">Entrez un montant :</label>
        <input
            type="number"
            id="montant"
            name="montant"
            step="any"
            min="0"
            value="<?= htmlspecialchars((string) $montant) ?>"
            required
        >
        <button type="submit">Calculer</button>
    </form>

    <?php if ($resultat !== null): ?>
        <div class="resultat">
            Remise de 10 % :
            <?= number_format($resultat, 2, ',', ' ') ?> €
        </div>
    <?php endif; ?>

    <?php if (isset($erreur)): ?>
        <p class="erreur">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>
</div>
</body>
</html>
