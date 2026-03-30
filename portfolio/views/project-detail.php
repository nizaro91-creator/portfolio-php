<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($project) ? sanitize($project['title']) : 'Projekt nicht gefunden'; ?> - Apfelonien</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">Apfelonien</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=projects">Projekte</a></li>
                <li><a href="index.php?page=admin">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if ($project): ?>
            <article class="project-detail">
                <h1><?php echo sanitize($project['title']); ?></h1>
                <img src="<?php echo sanitize($project['image_path']); ?>" alt="<?php echo sanitize($project['title']); ?>" style="max-width: 100%; height: auto;">
                <div class="content">
                    <p><?php echo nl2br(sanitize($project['description'])); ?></p>
                </div>
                <a href="index.php?page=projects" class="btn">Zurück zur Übersicht</a>
            </article>
        <?php else: ?>
            <p>Projekt wurde nicht gefunden.</p>
            <a href="index.php?page=projects" class="btn">Zurück zur Übersicht</a>
        <?php endif; ?>
    </main>
</body>
</html>