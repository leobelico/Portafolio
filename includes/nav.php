<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Leonardo Mendoza</a>
        <div class="d-flex align-items-center">
            <select id="languageSwitcher" class="form-select me-2">
                <option value="es" <?= ($lang == 'es') ? 'selected' : ''; ?>>Español</option>
                <option value="en" <?= ($lang == 'en') ? 'selected' : ''; ?>>English</option>
            </select>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><?= $translations['home']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="about.php"><?= $translations['about']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="projects.php"><?= $translations['projects']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php"><?= $translations['contact']; ?></a></li>
            </ul>
        </div>
    </div>
</nav>
<script src="assets/js/scripts.js"></script> <!-- Contiene el switcher de idioma -->