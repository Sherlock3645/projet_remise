<?php

$resultat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = $_POST['montant'] ?? '';

    if (is_numeric($montant) && $montant >= 0) {
        $resultat = (float) $montant * 0.10;
    }
}
?>

<form method="POST">
    <label>Montant :</label>
    <input type="number" name="montant" min="0" step="any" required>
    <button type="submit">Calculer</button>
</form>

<?php if ($resultat !== null): ?>
    <p>Remise de 10 % : <?= number_format($resultat, 2, ',', ' ') ?> €</p>
<?php endif; ?>
