<?php
session_start();
include "config/db_connect.php";

/* =========================
   PROTECTION SESSION
========================= */
if (!isset($_SESSION["coach_id"])) {
    header("Location: index.php");
    exit;
}

/* =========================
   VERIFICATION joueur_id
========================= */
if (!isset($_GET["joueur_id"]) || !is_numeric($_GET["joueur_id"])) {
    header("Location: dashboard.php");
    exit;
}

$joueur_id = (int) $_GET["joueur_id"];
$coach_id  = $_SESSION["coach_id"];

/* =========================
   RECUPERER JOUEUR
========================= */
$stmt = $conn->prepare("
    SELECT id, nom_complet, numero, poste
    FROM joueur
    WHERE id = ? AND coach_id = ?
");
$stmt->bind_param("ii", $joueur_id, $coach_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit;
}

$joueur = $result->fetch_assoc();

/* =========================
   SUPPRIMER NOTE
========================= */
if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $note_id = (int) $_GET["delete"];

    $stmt = $conn->prepare("
        DELETE FROM notes
        WHERE id = ? AND joueur_id = ?
    ");
    $stmt->bind_param("ii", $note_id, $joueur_id);
    $stmt->execute();

    header("Location: notes_joueur.php?joueur_id=" . $joueur_id);
    exit;
}

/* =========================
   AJOUTER NOTE
========================= */
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $contenu = trim($_POST["contenu"] ?? "");

    if ($contenu === "") {
        $erreur = "La note ne peut pas être vide.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO notes (joueur_id, contenu, date)
            VALUES (?, ?, NOW())
        ");
        $stmt->bind_param("is", $joueur_id, $contenu);

        if ($stmt->execute()) {
            header("Location: notes_joueur.php?joueur_id=" . $joueur_id);
            exit;
        } else {
            $erreur = "Erreur lors de l'ajout.";
        }
    }
}

/* =========================
   RECUPERER NOTES
========================= */
$stmt = $conn->prepare("
    SELECT id, contenu, date
    FROM notes
    WHERE joueur_id = ?
    ORDER BY date DESC
");
$stmt->bind_param("i", $joueur_id);
$stmt->execute();
$notes = $stmt->get_result();

if (!$notes) {
    die("Erreur lors de la récupération des notes.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notes joueur - FutsalCoach</title>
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

        <!-- JOUEUR -->
        <div class="card">
            <h2><?php echo htmlspecialchars($joueur["nom_complet"]); ?></h2>
            <p>
                Numéro : <?php echo (int)$joueur["numero"]; ?><br>
                Poste : <?php echo htmlspecialchars($joueur["poste"]); ?>
            </p>
        </div>

        <!-- AJOUT NOTE -->
        <div class="card">
            <h3>Ajouter une note</h3>

            <?php if (!empty($erreur)) { ?>
                <p class="error"><?php echo htmlspecialchars($erreur); ?></p>
            <?php } ?>

            <form method="POST">
                <textarea name="contenu"
                          rows="4"
                          placeholder="Écrire une observation..."
                          required></textarea>

                <button type="submit" class="btn-primary">
                    Enregistrer
                </button>
            </form>
        </div>

        <!-- LISTE NOTES -->
        <div class="card">
            <h3>Notes existantes</h3>

            <?php if ($notes->num_rows === 0) { ?>
                <p>Aucune note pour ce joueur.</p>
            <?php } else { ?>

                <?php while ($n = $notes->fetch_assoc()) { ?>

                    <div class="note-item">
                        <strong><?php echo htmlspecialchars($n["date"]); ?></strong><br>
                        <?php echo nl2br(htmlspecialchars($n["contenu"])); ?>

                        <br><br>

                        <a href="notes_joueur.php?joueur_id=<?php echo $joueur_id; ?>&delete=<?php echo (int)$n["id"]; ?>"
                           class="delete-link"
                           onclick="return confirm('Supprimer cette note ?')">
                            Supprimer
                        </a>
                    </div>

                    <hr>

                <?php } ?>

            <?php } ?>
        </div>

        <a href="dashboard.php" class="btn-primary">⬅ Retour</a>

    </div>
</div>

</body>
</html>