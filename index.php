<?php
include "config/db_connect.php";
session_start();

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if (!empty($email) && !empty($mot_de_passe)) {

        $stmt = $conn->prepare("SELECT id, nom, mot_de_passe FROM coach WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $erreur = "Email introuvable.";
        } else {

            $coach = $result->fetch_assoc();

            // ⚠️ Version simple : mot de passe non hashé
            if ($mot_de_passe === $coach["mot_de_passe"]) {

                $_SESSION["coach_id"] = $coach["id"];
                $_SESSION["coach_nom"] = $coach["nom"];

                header("Location: dashboard.php");
                exit;

            } else {
                $erreur = "Mot de passe incorrect.";
            }
        }

    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login - Futsal Coach</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <div class="login-left">
        <div class="overlay">
            <h1>Futsal Coach</h1>
            <p>Gestion intelligente pour coach moderne</p>
        </div>
    </div>

    <div class="login-right">
        <div class="card">

            <h2>Connexion</h2>

            <?php if (!empty($erreur)) { ?>
                <div class="error">
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php } ?>

            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required>

                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" required>

                <button type="submit" class="btn-primary">
                    Se connecter
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>