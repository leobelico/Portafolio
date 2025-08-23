<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leonardo Mendoza - Ingeniero en Sistemas Inteligentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
   <style>
        :root {
            --matrix-green: #00ff41;
            --dark-bg: #0d0208;
            --darker-bg: #000000;
            --terminal-text: #cccccc;
        }
        
        body {
            background-color: var(--darker-bg);
            color: var(--terminal-text);
            font-family: 'Courier New', monospace;
            line-height: 1.6;
            overflow-x: hidden;
            padding-top: 60px;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(0, 255, 65, 0.03) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(0, 255, 65, 0.03) 0%, transparent 20%);
        }
        
        /* Navbar estilo hacker */
        .navbar {
            background-color: var(--dark-bg) !important;
            border-bottom: 1px solid var(--matrix-green);
            box-shadow: 0 2px 10px rgba(0, 255, 65, 0.1);
        }
        
        .navbar-brand, .nav-link {
            color: var(--matrix-green) !important;
            font-weight: bold;
        }
        
        .nav-link {
            position: relative;
            margin: 0 10px;
        }
        
        .nav-link:hover {
            text-shadow: 0 0 5px var(--matrix-green);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--matrix-green);
            transition: width 0.3s;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Hero Section - Ajustes para el botón */
        .hero {
            background: linear-gradient(to bottom, var(--dark-bg), var(--darker-bg));
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(transparent 95%, rgba(0, 255, 65, 0.05) 95%),
                linear-gradient(90deg, transparent 95%, rgba(0, 255, 65, 0.05) 95%);
            background-size: 20px 20px;
            z-index: 0;
            opacity: 0.3;
        }
        
        /* Asegurar que el contenido esté por encima del pseudo-elemento */
        .hero .container {
            position: relative;
            z-index: 2;
        }
        
        .profile-img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 3px solid var(--matrix-green);
            box-shadow: 0 0 15px var(--matrix-green);
            margin-bottom: 20px;
        }
        
        .glitch {
            text-shadow: 0.05em 0 0 var(--matrix-green), -0.03em -0.04em 0 #ff00c1;
            animation: glitch 500ms infinite;
            color: white;
        }
        
        @keyframes glitch {
            0% { text-shadow: 0.05em 0 0 var(--matrix-green), -0.03em -0.04em 0 #ff00c1; }
            25% { text-shadow: -0.05em -0.025em 0 var(--matrix-green), 0.025em 0.035em 0 #ff00c1; }
            50% { text-shadow: 0.05em 0.035em 0 var(--matrix-green), 0.03em 0 0 #ff00c1; }
            100% { text-shadow: -0.05em 0 0 var(--matrix-green), -0.025em -0.04em 0 #ff00c1; }
        }
        
        /* Secciones generales */
        .section {
            padding: 60px 0;
            border-bottom: 1px dashed rgba(0, 255, 65, 0.3);
        }
        
        .section-title {
            color: var(--matrix-green);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: bold;
        }
        
        .section-title::after {
            content: '>_';
            position: absolute;
            right: 0;
            bottom: 10px;
            color: var(--matrix-green);
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            50% { opacity: 0; }
        }
        
        /* Cards de proyectos */
        .project-card {
            background-color: rgba(13, 2, 8, 0.7);
            border: 1px solid var(--matrix-green);
            box-shadow: 0 0 10px rgba(0, 255, 65, 0.1);
            transition: all 0.3s;
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
            height: 100%;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 255, 65, 0.3);
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(0, 255, 65, 0.1),
                transparent
            );
            transition: 0.5s;
        }
        
        .project-card:hover::before {
            left: 100%;
        }
        
        .project-card .card-body {
            position: relative;
            z-index: 1;
        }
        
        /* Badges de habilidades */
        .skill-badge {
            background-color: transparent;
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            padding: 6px 12px;
            border-radius: 4px;
            margin: 4px;
            display: inline-block;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        
        .skill-badge:hover {
            background-color: rgba(0, 255, 65, 0.2);
            transform: scale(1.05);
        }
        
        /* Timeline de experiencia */
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 2px;
            background: var(--matrix-green);
        }
        
        .timeline-item {
            margin-bottom: 30px;
            position: relative;
        }
        
        .timeline-item::before {
            content: '>';
            position: absolute;
            left: -36px;
            top: 0;
            width: 15px;
            height: 15px;
            color: var(--matrix-green);
            font-weight: bold;
        }
        
        /* Certificaciones */
        .cert-card {
            background-color: rgba(13, 2, 8, 0.7);
            border-left: 4px solid var(--matrix-green);
            transition: all 0.3s;
            margin-bottom: 15px;
        }
        
        .cert-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 255, 65, 0.2);
        }
        
        /* Contacto */
        .contact-form .form-control {
            background-color: rgba(13, 2, 8, 0.7);
            border: 1px solid var(--matrix-green);
            color: var(--terminal-text);
            border-radius: 0;
        }
        
        .contact-form .form-control:focus {
            box-shadow: 0 0 10px rgba(0, 255, 65, 0.3);
            border-color: var(--matrix-green);
            background-color: rgba(13, 2, 8, 0.9);
        }
        
        .btn-matrix {
            background-color: transparent;
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            border-radius: 0;
            transition: all 0.3s;
            position: relative; /* Añadido para asegurar que z-index funcione */
            z-index: 5; /* Añadido para estar por encima del pseudo-elemento */
        }
        
        .btn-matrix:hover {
            background-color: var(--matrix-green);
            color: var(--dark-bg);
            box-shadow: 0 0 15px rgba(0, 255, 65, 0.5);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-bg);
            border-top: 1px solid var(--matrix-green);
            padding: 30px 0;
            text-align: center;
        }
        
        .social-links a {
            color: var(--matrix-green);
            font-size: 1.5rem;
            margin: 0 10px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            text-shadow: 0 0 10px var(--matrix-green);
            transform: translateY(-3px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1rem;
            }
            
            .hero {
                padding: 60px 0;
            }
            
            .display-4 {
                font-size: 2rem;
            }
            
            .section {
                padding: 40px 0;
            }
        }
        
        /* Efecto de terminal typing */
        .terminal-typing {
            overflow: hidden;
            border-right: 2px solid var(--matrix-green);
            white-space: nowrap;
            margin: 0 auto;
            letter-spacing: 2px;
            animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: var(--matrix-green) }
        }
    </style>
</head>
<body>
   <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand glitch" href="#">Leonardo_Mendoza</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#proyectos">Proyectos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#experiencia">Experiencia</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#habilidades">Habilidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#certificaciones">Certificaciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

      <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="container">
            <img src="https://placehold.co/300x300/0d0208/00ff41?text=LM" alt="Leonardo Mendoza" class="profile-img">
            <h1 class="display-4 glitch mb-3">Leonardo Mendoza</h1>
            <div class="terminal-typing">
                <h2 class="mb-4">Ingeniero en Sistemas Inteligentes</h2>
            </div>
            <p class="lead mb-4">Especialista en desarrollo backend, ciberseguridad y soluciones IT integrales</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                <!-- Botón de descarga de CV corregido -->
                <a href="/cv/CV-LeonardoMendoza.pdf" id="downloadCv" class="btn btn-matrix" download="CV-LeonardoMendoza.pdf">Descargar CV</a>
            </div>
        </div>
    </section>
    <!-- Proyectos Destacados -->
    <section id="proyectos" class="section">
        <div class="container">
            <h2 class="section-title">Proyectos Destacados</h2>
            <div class="row">
                <!-- Proyecto 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Estacionamiento UASLP</h5>
                            <p class="card-text">Sistema en producción para control de accesos vehiculares con backend seguro y cifrado de datos.</p>
                            <div class="mb-3">
                                <span class="skill-badge">PHP</span>
                                <span class="skill-badge">JavaScript</span>
                                <span class="skill-badge">Seguridad</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">En producción</span>
                                <a href="https://parkinguaslp.site/loginPague.php" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                               <!-- Proyecto 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Página de Noticias Global Media - Global Media</h5>
                            <p class="card-text">Página web para la difusion de noticias, streams de radio, para San Luis Potosí, Vallarta, Zacatecas y León</p>
                            <div class="mb-3">
                                <span class="skill-badge">Ruby</span>
                                <span class="skill-badge">JavaScript</span>
                                <span class="skill-badge">PostgreSQL</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Reparado</span>
                                <a href="https://www.globalmedia.mx" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                               <!-- Proyecto 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Koaltcyber</h5>
                            <p class="card-text">Página web para la venta de paginas web, soporte y mantenimiento.</p>
                            <div class="mb-3">
                                <span class="skill-badge">React</span>
                                <span class="skill-badge">Node.js</span>
                                <span class="skill-badge">Seguridad</span>
                                 <span class="skill-badge">TypeScript</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">En producción</span>
                                <a href="https://koatlcyber.com" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                               <!-- Proyecto 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Encuestas - Global Media</h5>
                            <p class="card-text">Sistema de encuestas en línea para recopilar opiniones de clientes</p>
                            <div class="mb-3">
                                <span class="skill-badge">PHP</span>
                                <span class="skill-badge">MySQL</span>
                                <span class="skill-badge">Twilio</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">En producción</span>
                                <a href="https://encuestasatisfaccion.site/encuesta.php" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Proyecto 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Recomendación - Torrex Capital</h5>
                            <p class="card-text">Sistema de recomendación de lotes baldíos basado en múltiples parámetros con flujo de ventas automatizado.</p>
                            <div class="mb-3">
                                <span class="skill-badge">Python</span>
                                <span class="skill-badge">Algoritmos</span>
                                <span class="skill-badge">Automatización</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Completado</span>
                                <a href="#" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Proyecto 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Dashboard Publicitario - Grandes Redes</h5>
                            <p class="card-text">Dashboard de estadísticas para clientes y análisis de publicidad con gestión de pantalla gigante.</p>
                            <div class="mb-3">
                                <span class="skill-badge">JavaScript</span>
                                <span class="skill-badge">Data Visualization</span>
                                <span class="skill-badge">UI/UX</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Completado</span>
                                <a href="#" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Proyecto 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Tickets - Global Media</h5>
                            <p class="card-text">Sistema de tickets que mejoró en 60% los tiempos de respuesta en soporte técnico.</p>
                            <div class="mb-3">
                                <span class="skill-badge">PHP</span>
                                <span class="skill-badge">MySQL</span>
                                <span class="skill-badge">Twilio API</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">En producción</span>
                                <a href="https://ticketsglobal.site/" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Proyecto 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Inventarios - Sociedad Potosina</h5>
                            <p class="card-text">Sistema de manejo de inventarios para 3 bares y 1 almacén con control de entrada/salida y foliado.</p>
                            <div class="mb-3">
                                <span class="skill-badge">PHP</span>
                                <span class="skill-badge">Inventory Management</span>
                                <span class="skill-badge">Reportes</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Completado</span>
                                <a href="https://lalonja.org/login.php" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Proyecto 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <div class="card-body">
                            <h5 class="card-title">Sistema de Turnos - Fiscalía General</h5>
                            <p class="card-text">Sistema de gestión de turnos con medidas de seguridad mediante encriptación y hashes.</p>
                            <div class="mb-3">
                                <span class="skill-badge">Seguridad</span>
                                <span class="skill-badge">Encriptación</span>
                                <span class="skill-badge">PHP</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Completado</span>
                                <a href="#" class="btn btn-sm btn-matrix">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experiencia Laboral -->
    <section id="experiencia" class="section bg-dark">
        <div class="container">
            <h2 class="section-title">Experiencia Laboral</h2>
            <div class="timeline">
                <!-- Experiencia 1 -->
                <div class="timeline-item">
                    <h4>Ingeniero de TI / Ingeniero de Sistemas</h4>
                    <h5>Centro de Telecomunicaciones y Publicidad de México SA de CV</h5>
                    <p class="text-muted">Fecha de inicio - Fecha de fin</p>
                    <ul>
                        <li>Gestión del ERP de 3 empresas diferentes</li>
                        <li>Centralización de servidores para comunicación entre ubicaciones</li>
                        <li>Desarrollo del sistema de Tickets en PHP (mejora del 60% en tiempos de respuesta)</li>
                        <li>Optimización de página de noticias (Ruby on Rails) con caching</li>
                        <li>Creación de scripts en Python para detección de audio y monitoreo de streams</li>
                    </ul>
                </div>
                
                <!-- Experiencia 2 -->
                <div class="timeline-item">
                    <h4>Desarrollador de Sistemas</h4>
                    <h5>Sociedad Potosina S.C.</h5>
                    <p class="text-muted">Fecha de inicio - Fecha de fin</p>
                    <ul>
                        <li>Desarrollo de sistema de manejo de inventarios para 3 bares y 1 almacén</li>
                        <li>Control de entrada y salida de botellas con sistema de foliado</li>
                        <li>Automatización de cortes semanales con generación de reportes</li>
                        <li>Mejora significativa de procesos de inventario y gestión</li>
                    </ul>
                </div>
                
                <!-- Experiencia 3 -->
                <div class="timeline-item">
                    <h4>Especialista en TI / Programador</h4>
                    <h5>Fiscalía General del Estado de San Luis Potosí</h5>
                    <p class="text-muted">Fecha de inicio - Fecha de fin</p>
                    <ul>
                        <li>Configuración y administración de redes</li>
                        <li>Desarrollo de sistema de turnos</li>
                        <li>Implementación de medidas de seguridad con encriptación y hashes</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Habilidades -->
    <section id="habilidades" class="section">
        <div class="container">
            <h2 class="section-title">Habilidades Técnicas</h2>
            <div class="row">
                <div class="col-md-6">
                    <h4>Desarrollo Backend</h4>
                    <div class="mb-3">
                        <span class="skill-badge">PHP</span>
                        <span class="skill-badge">Python</span>
                        <span class="skill-badge">Ruby on Rails</span>
                        <span class="skill-badge">JavaScript</span>
                        <span class="skill-badge">MySQL</span>
                        <span class="skill-badge">PostgreSQL</span>
                        <span class="skill-badge">Node.js</span>
                        <span class="skill-badge">TypeScript</span>
                        <span class="skill-badge">APIs REST</span>
                    </div>
                    
                    <h4>Infraestructura & DevOps</h4>
                    <div class="mb-3">
                        <span class="skill-badge">Administración de Servidores</span>
                        <span class="skill-badge">Redes</span>
                        <span class="skill-badge">CONTPAQi</span>
                        <span class="skill-badge">ERP</span>
                        <span class="skill-badge">Gestión de Sistemas</span>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h4>Ciberseguridad</h4>
                    <div class="mb-3">
                        <span class="skill-badge">Pentesting</span>
                        <span class="skill-badge">Encriptación</span>
                        <span class="skill-badge">Hardening</span>
                        <span class="skill-badge">Nmap</span>
                        <span class="skill-badge">Metasploit</span>
                        <span class="skill-badge">Burp Suite</span>
                    </div>
                    
                    <h4>Otras Tecnologías</h4>
                    <div class="mb-3">
                        <span class="skill-badge">Twilio API</span>
                        <span class="skill-badge">Inteligencia Artificial</span>
                        <span class="skill-badge">Análisis de Audio</span>
                        <span class="skill-badge">Git</span>
                        <span class="skill-badge">AWS</span>
                        <span class="skill-badge">Google Cloud</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificaciones -->
    <section id="certificaciones" class="section bg-dark">
        <div class="container">
            <h2 class="section-title">Certificaciones</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="cert-card p-3">
                        <h5 class="card-title">eJPTv2 (eLearnSecurity Junior Penetration Tester)</h5>
                        <p class="card-text">INE</p>
                        <span class="badge bg-primary">Pentesting</span>
                        <a href="https://certs.ine.com/f10c6f38-8784-4b33-a72d-6032d570f150#acc.Ub8OVrnR" class="btn btn-sm btn-matrix">Ver detalles</a>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="cert-card p-3">
                        <h5 class="card-title">Google Cybersecurity Professional Certificate</h5>
                        <p class="card-text">Coursera</p>
                        <span class="badge bg-primary">Ciberseguridad</span>
                        <a href="https://coursera.org/share/13d41133661404db4c89bcfb3415cc44" class="btn btn-sm btn-matrix">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="section">
        <div class="container">
            <h2 class="section-title">Contacto</h2>
            <div class="row">
                <div class="col-md-6">
                    <p>¿Interesado en trabajar juntos? ¡Contáctame!</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> ldj821@gmail.com</li>
                        <li class="mb-2"><i class="bi bi-phone me-2"></i> +52 444 347 9221</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> San Luis Potosí, México</li>
                    </ul>
                    <div class="social-links mt-4">
                        <a href="https://www.linkedin.com/in/leonardo-de-jes%C3%BAs-mendoza-p%C3%A9rez-55545a2b5/"><i class="bi bi-linkedin"></i></a>
                        <a href="https://github.com/leobelico"><i class="bi bi-github"></i></a>
                        
                    </div>
                </div>
                <div class="col-md-6">
                    <form class="contact-form">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Nombre" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Mensaje" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-matrix">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p class="mb-0">© 2025 Leonardo Mendoza. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animación suave al desplazarse
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Efecto hover en tarjetas
        document.querySelectorAll('.project-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
                card.style.boxShadow = '0 5px 15px rgba(0, 255, 65, 0.3)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.boxShadow = '0 0 10px rgba(0, 255, 65, 0.1)';
            });
        });

        // Efecto de escritura terminal
        function setupTerminalTyping() {
            const elements = document.querySelectorAll('.terminal-typing');
            elements.forEach(el => {
                const text = el.textContent;
                el.textContent = '';
                let i = 0;
                const timer = setInterval(() => {
                    if (i < text.length) {
                        el.textContent += text.charAt(i);
                        i++;
                    } else {
                        clearInterval(timer);
                    }
                }, 100);
            });
        }
  document.getElementById('downloadCv').addEventListener('click', function(e) {
            // Si el enlace no funciona, podemos mostrar un mensaje
            setTimeout(function() {
                if (!document.querySelector('#cvAlert')) {
                    const alert = document.createElement('div');
                    alert.id = 'cvAlert';
                    alert.className = 'alert alert-warning mt-3';
                    alert.innerHTML = 'Si la descarga no inicia, <a href="#contacto">contáctame</a> para enviarte mi CV directamente.';
                    document.querySelector('.hero .container').appendChild(alert);
                    
                    // Ocultar después de 5 segundos
                    setTimeout(() => {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 1000);
                    }, 5000);
                }
            }, 2000);
        });

        // Iniciar cuando el documento esté listo
        document.addEventListener('DOMContentLoaded', function() {
            setupTerminalTyping();
        });
    </script>
</body>
</html>