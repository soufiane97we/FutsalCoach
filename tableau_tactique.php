<?php
include "config/db_connect.php";
session_start();

if (!isset($_SESSION["coach_id"])) {
    header("Location: index.php");
    exit;
}

$coach_id = $_SESSION["coach_id"];

$stmt = $conn->prepare("
    SELECT id, nom_complet, numero 
    FROM joueur 
    WHERE coach_id = ? 
    ORDER BY numero ASC
");

$stmt->bind_param("i", $coach_id);
$stmt->execute();
$joueurs = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau Tactique</title>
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

    <!-- CONTENU -->
    <div class="main-content">

        <div class="card">
            <h2>Tableau Tactique</h2>
        </div>

        <div class="terrain">

        <?php
        $top = 50;
        $left = 50;

        while ($j = $joueurs->fetch_assoc()) {
        ?>
            <div class="joueur"
                 style="top: <?php echo $top; ?>px; left: <?php echo $left; ?>px;">
                <?php echo (int)$j["numero"]; ?>
            </div>
        <?php
            $top += 80;
            $left += 120;
        }
        ?>

        </div>

        <br>
        <a href="dashboard.php" class="btn btn-primary">
            ⬅ Retour dashboard
        </a>

    </div>

</div>

<script>
const joueurs = document.querySelectorAll(".joueur");
const terrain = document.querySelector(".terrain");

joueurs.forEach(joueur => {

    let shiftX = 0;
    let shiftY = 0;

    function moveAt(clientX, clientY) {
        const rect = terrain.getBoundingClientRect();

        let x = clientX - rect.left - shiftX;
        let y = clientY - rect.top - shiftY;

        x = Math.max(0, Math.min(x, terrain.clientWidth - joueur.offsetWidth));
        y = Math.max(0, Math.min(y, terrain.clientHeight - joueur.offsetHeight));

        joueur.style.left = x + "px";
        joueur.style.top = y + "px";
    }

    joueur.addEventListener("mousedown", function(e) {
        shiftX = e.clientX - joueur.getBoundingClientRect().left;
        shiftY = e.clientY - joueur.getBoundingClientRect().top;

        function onMouseMove(e) {
            moveAt(e.clientX, e.clientY);
        }

        document.addEventListener("mousemove", onMouseMove);
        document.addEventListener("mouseup", function() {
            document.removeEventListener("mousemove", onMouseMove);
        }, { once: true });
    });

});
</script>

</body>
</html>
