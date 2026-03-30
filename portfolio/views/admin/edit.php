<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Projekt bearbeiten - Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <main class="container admin-form">
        <h1>Projekt bearbeiten</h1>

        <?php if ($project): ?>
            <form action="index.php?page=edit&id=<?php echo $project['id']; ?>" method="POST">
                <div class="form-group">
                    <label for="title">Projekttitel</label>
                    <input type="text" id="title" name="title" 
                           value="<?php echo sanitize($project['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="image_path">Bild-Pfad</label>
                    <input type="text" id="image_path" name="image_path" 
                           value="<?php echo sanitize($project['image_path']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Beschreibung</label>
                    <textarea id="description" name="description" rows="5" required><?php echo sanitize($project['description']); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Änderungen speichern</button>
                    <a href="index.php?page=admin" class="btn btn-secondary">Abbrechen</a>
                </div>
            </form>
        <?php else: ?>
            <p>Projekt nicht gefunden.</p>
            <a href="index.php?page=admin" class="btn">Zurück zum Dashboard</a>
        <?php endif; ?>
    </main>
</body>
</html>