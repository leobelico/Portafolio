<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<main class="container py-5">
    <h1 class="text-center mb-4"><?= $translations['cybersecurity_title'] ?></h1>
    
    <section class="mb-5">
        <h2><?= ($lang == 'es') ? 'Resumen Profesional' : 'Professional Summary' ?></h2>
        <p><?= $translations['cybersecurity_summary'] ?></p>
    </section>
    
    <section class="row mb-5">
        <div class="col-md-6">
            <h3><?= ($lang == 'es') ? 'Experiencia' : 'Experience' ?></h3>
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Centro de Telecomunicaciones y Publicidad de México</h5>
                    <p><em>IT Security Engineer</em></p>
                    <ul>
                        <li><?= ($lang == 'es') ? 'Configuración de failover y QoS en 5+ sucursales' : 'Failover and QoS setup in 5+ branches' ?></li>
                        <li><?= ($lang == 'es') ? 'Auditorías automatizadas con SIEM' : 'Automated audits with SIEM' ?></li>
                    </ul>
                </div>
            </div>
            <!-- Más experiencias -->
        </div>
        
        <div class="col-md-6">
            <h3><?= $translations['skills'] ?></h3>
            <ul class="list-group">
                <li class="list-group-item">Pentesting: Nmap, Metasploit</li>
                <li class="list-group-item">Redes: QoS, VLANs</li>
                <li class="list-group-item">Cloud: AWS, Google Cloud</li>
            </ul>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>