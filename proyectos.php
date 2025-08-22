<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<main class="container py-5">
    <h1 class="text-center mb-5"><?= $translations['projects']; ?></h1>
    <div class="row">
        <!-- Proyecto 1 -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h3><?= ($lang == 'es') ? 'Sistema de Estacionamiento' : 'Parking System'; ?></h3>
                    <p><strong><?= ($lang == 'es') ? 'Tecnologías' : 'Technologies'; ?>:</strong> PHP, JS</p>
                    <a href="#" class="btn btn-primary"><?= $translations['view_more']; ?></a>
                </div>
            </div>
        </div>
        <!-- Más proyectos -->
    </div>
</main>

<?php include 'includes/footer.php'; ?>