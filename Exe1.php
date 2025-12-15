<?php
// Initialisation des variables
$nombre1 = '';
$nombre2 = '';
$operation = '';
$resultat = '';
$erreur = '';
$operation_texte = '';
$symbole = '';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les valeurs
    $nombre1 = $_POST['nombre1'] ?? '';
    $nombre2 = $_POST['nombre2'] ?? '';
    $operation = $_POST['operation'] ?? '';
    
    // Valider les entrées
    if ($nombre1 === '' || $nombre2 === '' || $operation === '') {
        $erreur = 'Tous les champs sont obligatoires !';
    } elseif (!is_numeric($nombre1) || !is_numeric($nombre2)) {
        $erreur = 'Veuillez entrer des nombres valides !';
    } else {
        // Conversion en nombres
        $nombre1 = floatval($nombre1);
        $nombre2 = floatval($nombre2);
        
        // Effectuer l'opération
        switch ($operation) {
            case 'addition':
                $resultat = $nombre1 + $nombre2;
                $symbole = '+';
                $operation_texte = 'Addition';
                break;
                
            case 'soustraction':
                $resultat = $nombre1 - $nombre2;
                $symbole = '-';
                $operation_texte = 'Soustraction';
                break;
                
            case 'multiplication':
                $resultat = $nombre1 * $nombre2;
                $symbole = '×';
                $operation_texte = 'Multiplication';
                break;
                
            case 'division':
                if ($nombre2 != 0) {
                    $resultat = $nombre1 / $nombre2;
                    $symbole = '÷';
                    $operation_texte = 'Division';
                } else {
                    $erreur = 'Division par zéro impossible !';
                }
                break;
                
            default:
                $erreur = 'Opération non valide !';
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice PHP</title>
</head>
<body>

<h1>Calculatrice PHP</h1>

<form method="post">
    <div>
        <label for="nombre1">Premier nombre :</label>
        <input type="number" step="any" id="nombre1" name="nombre1" value="<?php echo htmlspecialchars($nombre1); ?>" required>
    </div>
    
    <br>
    
    <div>
        <label for="operation">Opération :</label>
        <select id="operation" name="operation" required>
            <option value="">-- Choisir une opération --</option>
            <option value="addition" <?php echo ($operation === 'addition') ? 'selected' : ''; ?>>Addition (+)</option>
            <option value="soustraction" <?php echo ($operation === 'soustraction') ? 'selected' : ''; ?>>Soustraction (-)</option>
            <option value="multiplication" <?php echo ($operation === 'multiplication') ? 'selected' : ''; ?>>Multiplication (×)</option>
            <option value="division" <?php echo ($operation === 'division') ? 'selected' : ''; ?>>Division (÷)</option>
        </select>
    </div>
    
    <br>
    
    <div>
        <label for="nombre2">Deuxième nombre :</label>
        <input type="number" step="any" id="nombre2" name="nombre2" value="<?php echo htmlspecialchars($nombre2); ?>" required>
    </div>
    
    <br>
    
    <button type="submit">Calculer</button>
</form>

<?php if ($erreur): ?>
    <div>
        <strong>Erreur :</strong> <?php echo htmlspecialchars($erreur); ?>
    </div>
<?php elseif ($resultat !== ''): ?>
    <div>
        <div><?php echo htmlspecialchars($nombre1) . ' ' . $symbole . ' ' . htmlspecialchars($nombre2) . ' ='; ?></div>
        <div><strong><?php echo htmlspecialchars($resultat); ?></strong></div>
        <div>Opération : <?php echo htmlspecialchars($operation_texte); ?></div>
    </div>
<?php endif; ?>

</body>
</html>