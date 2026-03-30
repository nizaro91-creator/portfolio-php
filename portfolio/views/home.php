<!-- views/home.php - HOMEPAGE TEMPLATE -->
<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html lang="de">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - [Apfelonien]</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/logo.png">
</head>
<body>
    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="navbar">
            <div class="logo">Apfelonien</div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="index.php?page=projects">Projekte</a></li>
                <li><a href="index.php?page=admin">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero">
        <div class="hero-content">
            <h1>Willkommen in Apfelonien</h1>
            <p class="subtitle">Alles zum Thema Äpfel</p>
            <a href="index.php?page=projects" class="btn btn-primary">Meine Projekte ansehen</a>
        </div>
        <div class="hero-image">
            <!-- Optional: Foto einfügen -->
            <img src="assets/images/logo.png" alt="Profilbild" class="profile-img">
        </div>
    </section>

    <!-- ==================== ÜBER MICH ==================== -->
    <section class="about">
        <div class="container">
            <h2>Über uns</h2>
            <p>
                Ich bin ein leidenschaftlicher Web-Entwickler mit Erfahrung in PHP, JavaScript und modernem Web-Design.
                Ich liebe es, kreative und funktionale Websites zu bauen, die Benutzer begeistern.
            </p>
            
            <div class="skills">
                <h3>Meine Fähigkeiten</h3>
                <ul>
                    <li>PHP & MySQL</li>
                    <li>HTML5 & CSS3</li>
                    <li>JavaScript</li>
                    <li>Responsive Design</li>
                    <li>MVC-Pattern</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURED PROJECTS ==================== -->
    <section class="featured">
        <div class="container">
            <h2>Ausgewählte Projekte</h2>
            <a href="index.php?page=projects" class="btn btn-secondary">Alle Projekte anzeigen</a>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Apfelonien. Alle Rechte vorbehalten.</p>
            <div class="social-links">
                <a href="#">GitHub</a>
                <a href="#">LinkedIn</a>
                <a href="#">Email</a>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>

