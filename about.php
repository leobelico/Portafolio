<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<main class="container py-5">
    <h1 class="text-center mb-4"><?= $translations['about']; ?></h1>
    <div class="row">
        <div class="col-md-6">
            <h2><?= ($lang == 'es') ? 'Biografía' : 'Biography'; ?></h2>
            <p><?= ($lang == 'es') ? 'Ingeniero en Sistemas con experiencia en...' : 'Systems Engineer with experience in...'; ?></p>
        </div>
        <div class="col-md-6">
            <h2><?= $translations['skills']; ?></h2>
            <!-- Lista de habilidades -->
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>