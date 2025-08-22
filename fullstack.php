<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<main class="container py-5">
    <h1 class="text-center mb-4"><?= $translations['fullstack_title'] ?></h1>
    
    <section class="mb-5">
        <h2><?= ($lang == 'es') ? 'Proyectos Destacados' : 'Featured Projects' ?></h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5><?= ($lang == 'es') ? 'Sistema de Inventarios Inteligente' : 'Smart Inventory System' ?></h5>
                <p>PHP, JavaScript, Bootstrap</p>
                <p><?= ($lang == 'es') ? 'Automatización de reportes y compras' : 'Report automation and barcode purchases' ?></p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>