
<?php
require_once __DIR__ . '/db.php';

// --- LOGIQUE PHP (Identique à votre code original) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $stmt = $pdo->prepare('INSERT INTO tasks (title, description) VALUES (:t, :d)');
    $stmt->execute([':t' => $_POST['title'], ':d' => $_POST['description'] ?? '']);
    header('Location: index.php');
    exit;
}
if (isset($_GET['done'])) {
    $stmt = $pdo->prepare('UPDATE tasks SET is_done=1 WHERE id=:id');
    $stmt->execute([':id' => (int)$_GET['done']]);
    header('Location: index.php');
    exit;
}

// Récupération des tâches
$tasks = $pdo->query('SELECT * FROM tasks ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Tâches - Style Feed</title>
    <!-- On utilise une police système propre (style Facebook) -->
    <style>
        :root {
            --fb-bg: #f0f2f5;
            --fb-blue: #1877f2;
            --fb-blue-hover: #166fe5;
            --fb-white: #ffffff;
            --fb-text: #050505;
            --fb-gray: #65676b;
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--fb-bg);
            margin: 0;
            color: var(--fb-text);
        }

        /* Header simple type barre de navigation */
        .navbar {
            background: var(--fb-white);
            box-shadow: var(--shadow);
            padding: 0 16px;
            height: 56px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar h1 {
            color: var(--fb-blue);
            font-size: 24px;
            margin: 0;
        }

        /* Conteneur principal centré (comme le feed) */
        .container {
            max-width: 590px; /* Largeur standard d'un feed */
            margin: 20px auto;
            padding: 0 10px;
        }

        /* Style des "Cartes" (Formulaire et Tâches) */
        .card {
            background: var(--fb-white);
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 16px;
            overflow: hidden;
        }

        /* FORMULAIRE D'AJOUT */
        .create-post {
            padding: 16px;
        }
        .create-post h3 { margin-top: 0; color: var(--fb-gray); font-size: 16px; }
        
        input, textarea {
            width: 100%;
            border: none;
            background: #f0f2f5;
            padding: 12px;
            border-radius: 20px;
            margin-bottom: 10px;
            font-size: 15px;
            box-sizing: border-box; /* Important pour le padding */
            outline: none;
        }
        input:focus, textarea:focus { background: #e4e6eb; }
        textarea { resize: none; height: 60px; font-family: inherit; }

        .btn-post {
            background-color: var(--fb-blue);
            color: white;
            border: none;
            padding: 8px 0;
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            transition: 0.2s;
        }
        .btn-post:hover { background-color: var(--fb-blue-hover); }

        /* LISTE DES TÂCHES */
        .task-header {
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .user-info strong { display: block; font-size: 15px; }
        .user-info span { color: var(--fb-gray); font-size: 13px; }

        .task-body {
            padding: 4px 16px 16px 16px;
            font-size: 15px;
        }

        .task-footer {
            border-top: 1px solid #ced0d4;
            padding: 8px;
            display: flex;
            justify-content: center;
        }

        /* Bouton Terminer */
        .btn-action {
            background: transparent;
            border: none;
            color: var(--fb-gray);
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            text-align: center;
            text-decoration: none; /* Pour le lien a href */
            display: block;
        }
        .btn-action:hover { background-color: #f2f2f2; }
        .btn-action.done-text { color: #31a24c; /* Vert Facebook */ cursor: default; }
        .btn-action.done-text:hover { background: transparent; }

        /* Etat terminé visuel */
        .is-done { opacity: 0.7; }
        .is-done .task-body { text-decoration: line-through; color: var(--fb-gray); }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1>Gestionnaire de tâches</h1>
    </nav>

    <div class="container">

        <!-- CARTE 1 : LE FORMULAIRE -->
        <div class="card create-post">
            <form method="post">
                <input name="title" required placeholder="Titre de la tâche..." autocomplete="off">
                <textarea name="description" placeholder="Détails de la tâche (optionnel)"></textarea>
                <button class="btn-post">Publier</button>
            </form>
        </div>

        <!-- CARTE 2 à N : LES TÂCHES -->
        <?php foreach($tasks as $t): ?>
            <div class="card task <?= $t['is_done'] ? 'is-done' : '' ?>">
                
                <div class="task-header">
                    <div class="user-info">
                        <!-- Titre de la tâche en gras comme un nom d'utilisateur -->
                        <strong><?= htmlspecialchars($t['title']) ?></strong>
                        <!-- Date (fictive ici) ou statut -->
                        <span><?= $t['created_at'] ?? 'À l\'instant' ?></span>
                    </div>
                </div>

                <div class="task-body">
                    <?= nl2br(htmlspecialchars($t['description'] ?? '')) ?>
                </div>

                <div class="task-footer">
                    <?php if(!$t['is_done']): ?>
                        <a href="?done=<?=$t['id']?>" class="btn-action">
                            ✔ Terminer
                        </a>
                    <?php else: ?>
                        <div class="btn-action done-text">
                            Terminée
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

</body>
</html>
