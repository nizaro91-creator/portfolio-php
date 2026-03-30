<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neues Projekt erstellen - Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <main class="container admin-form">
        <h1>Neues Projekt anlegen</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="index.php?page=create" method="POST">
            <div class="form-group">
                <label for="title">Projekttitel</label>
                <input type="text" id="title" name="title" required placeholder="z.B. Mein Portfolio">
            </div>

            <div class="form-group">
                <label for="image_path">Bild-Pfad</label>
                <input type="text" id="image_path" name="image_path" required placeholder="assets/images/project1.jpg">
            </div>

            <div class="form-group">
                <label for="description">Beschreibung</label>
                <textarea id="description" name="description" rows="5" required placeholder="Beschreibe dein Projekt..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Projekt speichern</button>
                <a href="index.php?page=admin" class="btn btn-secondary">Abbrechen</a>
            </div>
        </form>
    </main>
</body>
</html>