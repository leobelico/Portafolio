<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<main class="container py-5">
    <h1 class="text-center mb-4"><?= $translations['contact'] ?></h1>
    
    <div class="row">
        <div class="col-md-6 mx-auto">
            <form>
                <div class="mb-3">
                    <label class="form-label"><?= ($lang == 'es') ? 'Nombre' : 'Name' ?></label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">
                    <?= ($lang == 'es') ? 'Enviar mensaje' : 'Send message' ?>
                </button>
            </form>
            
            <div class="mt-5">
                <h4><?= ($lang == 'es') ? 'Contacto directo' : 'Direct contact' ?></h4>
                <p>Email: ldj821@gmail.com</p>
                <p>Tel: +52 444 347 9221</p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>