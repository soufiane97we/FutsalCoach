<?php
include "config/db_connect.php";
session_start();

if (!isset($_SESSION["coach_id"])) {
    header("Location: index.php");
    exit;
}

$erreur = "";
$succes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_complet = trim($_POST["nom_complet"] ?? "");
    $numero = (int)($_POST["numero"] ?? 0);
    $poste = trim($_POST["poste"] ?? "");

    if ($nom_complet === "" || $numero <= 0 || $poste === "") {
        $erreur = "Veuillez remplir tous les champs correctement.";
    } else {
        $coach_id = $_SESSION["coach_id"];

        $stmt = $conn->prepare("INSERT INTO joueur (nom_complet, numero, poste, coach_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sisi", $nom_complet, $numero, $poste, $coach_id);

        if ($stmt->execute()) {
            $succes = "Joueur ajouté avec succès ✅";
        } else {
            $erreur = "Erreur lors de l'ajout du joueur.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un joueur - FutsalCoach</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Futsal Coach</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="tableau_tactique.php">Tableau tactique</a>
        <a href="joueur_ajouter.php">Ajouter joueur</a>
        <a href="logout.php">Déconnexion</a>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">

        <div class="card">
            <h2>Ajouter un joueur</h2>

            <?php if (!empty($erreur)) { ?>
                <p class="error"><?php echo htmlspecialchars($erreur); ?></p>
            <?php } ?>

            <?php if (!empty($succes)) { ?>
                <p style="color:#1F8A70; font-weight:bold;">
                    <?php echo htmlspecialchars($succes); ?>
                </p>
            <?php } ?>

            <form method="POST">

                <label>Nom complet</label>
                <input type="text" name="nom_complet" required>

                <label>Numéro</label>
                <input type="number" name="numero" min="1" required>

                <label>Poste</label>
                <select name="poste" required>
                    <option value="">-- Choisir --</option>
                    <option value="Gardien">Gardien</option>
                    <option value="Fixe">Fixe</option>
                    <option value="Ailier">Ailier</option>
                    <option value="Pivot">Pivot</option>
                </select>

                <br><br>

                <button type="submit" class="btn btn-primary">
                    Ajouter
                </button>

            </form>
        </div>

    </div>

</div>

</body>
</html>
