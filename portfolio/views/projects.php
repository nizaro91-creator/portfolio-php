<!-- views/projects.php - PROJEKTLISTE TEMPLATE -->
<?php require_once 'config.php';
require_once 'models/Project.php';
$projectModel = new Project($db);
$result = $projectModel->getAll();
$projects = $result['success'] ? $result['data'] : [];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projekte - Apfelonien</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="navbar">
            <div class="logo">Apfelonien</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=projects" class="active">Projekte</a></li>
                <li><a href="index.php?page=admin">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- ==================== PROJEKTE ÜBERSICHT ==================== -->
    <main class="projects-page">
        <div class="container">
            <h1>Meine Projekte</h1>
            <p class="intro-text">Hier sind einige Projekte, an denen ich gearbeitet habe.</p>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success">
                    <?php echo sanitize($_SESSION['message']); unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>

            <!-- PROJEKTE GRID -->
            <div class="projects-grid">
                <?php foreach ($projects as $p): ?>
                    <article class="project-card">
                        <div class="project-image">
                            <img src="<?php echo sanitize($p['image_path']); ?>" alt="<?php echo sanitize($p['title']); ?>">
                        </div>
                        <div class="project-content">
                            <h2><?php echo sanitize($p['title']); ?></h2>
                            <p><?php echo sanitize(substr($p['description'], 0, 150)) . '...'; ?></p>
                            <a href="index.php?page=project&id=<?php echo $p['id']; ?>" class="btn btn-primary">Details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (empty($projects)): ?>
                <div class="empty-state">
                    <p>Noch keine Projekte vorhanden.</p>
                    <a href="index.php?page=admin" class="btn btn-primary">Projekt hinzufügen</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Apfelonien. Alle Rechte vorbehalten.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>