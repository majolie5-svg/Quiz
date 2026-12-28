<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prenom = trim($_POST['prenom'] ?? '');

    if ($prenom !== '' && mb_strlen($prenom, 'UTF-8') <= 30) {

        $_SESSION['prenom'] = $prenom;

        unset(
            $_SESSION['niveau'],
            $_SESSION['questions'],
            $_SESSION['numero'],
            $_SESSION['score'],
            $_SESSION['debut_question'],
            $_SESSION['partie_terminee'],
            $_SESSION['resultat_enregistre']
        );

        header('Location: niveau.php');
        exit;

    } else {
        $erreur = "Veuillez saisir un prénom valide.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quiz Aventure - Accueil</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container accueil">

    <div class="logo">🎮</div>

    <h1>BIEN VENUE DANS L'AVANTURE</h1>

    <p class="description">
        Teste tes connaissances et deviens le champion !
    </p>

    <?php if (isset($erreur)): ?>
        <p class="erreur">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label for="prenom">Comment pouvons nous vous appeler ?</label>

        <input
            type="text"
            id="prenom"
            name="prenom"
            maxlength="30"
            placeholder="Votre prénom..."
            required
        >

        <button type="submit">
            COMMENCER L'AVENTURE 🚀
        </button>

    </form>

    <a href="classement.php" class="lien">
        🏆 Voir le classement
    </a>

</div>

</body>
</html>
