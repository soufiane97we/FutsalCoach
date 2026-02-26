<?php
session_start();
include "config/db_connect.php";

if (!isset($_SESSION["coach_id"])) {
    header("Location: index.php");
    exit;
}

$coach_id = $_SESSION["coach_id"];

$stmt = $conn->prepare("SELECT id, nom_complet, numero, poste FROM joueur WHERE coach_id = ? ORDER BY numero ASC");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$joueurs = $stmt->get_result();

if (!$joueurs) {
    die("Erreur lors de la récupération des joueurs.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - FutsalCoach</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h2>Futsal Coach</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="tableau_tactique.php">Tableau tactique</a>
        <a href="joueur_ajouter.php">Ajouter joueur</a>
        <a href="logout.php">Déconnexion</a>
    </div>

    <div class="main-content">

        <div class="card">
            <h2>Bienvenue, <?php echo htmlspecialchars($_SESSION["coach_nom"]); ?> 👋</h2>
        </div>

        <div class="card">
            <h3>Mes joueurs</h3>

            <?php if ($joueurs->num_rows === 0) { ?>
                <p>Aucun joueur trouvé.</p>
            <?php } else { ?>

                <?php while ($j = $joueurs->fetch_assoc()) { ?>
                
                    <div class="card player-card">
                        <strong>
                            #<?php echo (int)$j["numero"]; ?>
                            — <?php echo htmlspecialchars($j["nom_complet"]); ?>
                        </strong>
                        <br>
                        Poste : <?php echo htmlspecialchars($j["poste"]); ?>
                        <br><br>

                        <a class="btn-primary"
                           href="notes_joueur.php?joueur_id=<?php echo (int)$j['id']; ?>">
                           Voir notes
                        </a>
                    </div>

                <?php } ?>

            <?php } ?>
        </div>

    </div>

</div>

</body>
</html>