<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Activity 11 - Laravel Layout & Components')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding-top: 0;
        }
        
        .activity-header {
            background: linear-gradient(90deg, #1a2980 0%, #26d0ce 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .footer-custom {
            background: #2c3e50;
            color: white;
            margin-top: 3rem;
            padding: 2rem 0;
        }
        
        .component-section {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .activity-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, #fff 30%, #a8edea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .activity-number {
            display: inline-block;
            background: white;
            color: #1a2980;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: bold;
            margin-bottom: 1rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .nav-link {
            font-weight: 500;
            color: #2c3e50 !important;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: #1a2980 !important;
            transform: translateY(-2px);
        }
        
        .logo {
            font-weight: 800;
            color: #1a2980;
            font-size: 1.8rem;
        }
        
        .logo span {
            color: #26d0ce;
        }
        
        .card-custom {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 1.5rem;
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .btn-activity {
            background: linear-gradient(90deg, #1a2980 0%, #26d0ce 100%);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-activity:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(26, 41, 128, 0.3);
            color: white;
        }
        
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 1.5rem;
            border-radius: 8px;
            font-family: 'Consolas', monospace;
            font-size: 0.9rem;
            margin: 1.5rem 0;
            overflow-x: auto;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Header con número de actividad -->
    <div class="activity-header">
        <div class="container">
            <div class="activity-number">ACTIVITY 11</div>
            <h1 class="activity-title">Laravel Layout & Components</h1>
            <p class="lead mb-0">Creación de layout principal y componentes Blade personalizados</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand logo" href="/">
                <i class="fas fa-layer-group me-2"></i>Activity<span>11</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('courses.index') }}">
                            <i class="fas fa-book me-2"></i>Courses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kits.index') }}">
                            <i class="fas fa-robot me-2"></i>Robotics Kits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('components.index') }}">
                            <i class="fas fa-code me-2"></i>Components
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('demo') }}">
                            <i class="fas fa-eye me-2"></i>Demo
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Alertas de sesión -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Error!</strong> Por favor verifica los datos ingresados.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <!-- Contenido dinámico -->
            @yield('content')
            
            <!-- Información de la actividad -->
            @hasSection('activity-info')
                @yield('activity-info')
            @else
                <div class="mt-5 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-info-circle me-2"></i>Acerca de Activity 11</h5>
                            <p class="text-muted">
                                Esta actividad implementa un layout principal reutilizable y componentes Blade personalizados
                                para una aplicación Laravel educativa.
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="text-muted">
                                <i class="fas fa-calendar-alt me-2"></i>
                                {{ date('d F Y') }}
                                <br>
                                <i class="fas fa-user-graduate me-2"></i>
                                Laravel Blade Components Practice
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="mb-3">Activity 11</h5>
                    <p>Implementación de Layout y Componentes en Laravel 10.x</p>
                    <div class="mt-3">
                        <span class="badge bg-light text-dark me-2">Laravel</span>
                        <span class="badge bg-light text-dark me-2">Blade</span>
                        <span class="badge bg-light text-dark me-2">Bootstrap 5</span>
                        <span class="badge bg-light text-dark">Components</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Componentes Creados</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i> CustomCard</li>
                        <li><i class="fas fa-check text-success me-2"></i> PrimaryButton</li>
                        <li><i class="fas fa-check text-success me-2"></i> AlertMessage</li>
                        <li><i class="fas fa-check text-success me-2"></i> StatusBadge</li>
                        <li><i class="fas fa-check text-success me-2"></i> InfoPanel</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Recursos</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://laravel.com/docs" class="text-white text-decoration-none">
                            <i class="fas fa-book me-2"></i>Laravel Documentation
                        </a></li>
                        <li><a href="https://getbootstrap.com/docs" class="text-white text-decoration-none">
                            <i class="fab fa-bootstrap me-2"></i>Bootstrap 5 Docs
                        </a></li>
                        <li><a href="https://fontawesome.com/icons" class="text-white text-decoration-none">
                            <i class="fas fa-icons me-2"></i>Font Awesome Icons
                        </a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p class="mb-0">
                    &copy; {{ date('Y') }} Activity 11 - Laravel Layout & Components Practice
                    <br>
                    <small class="opacity-75">Desarrollado para fines educativos</small>
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Activar tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Smooth scroll para enlaces internos
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if(targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if(targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Efecto hover para cards
            document.querySelectorAll('.card-custom').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
        
        // Función para copiar código
        function copyCode(elementId) {
            const codeElement = document.getElementById(elementId);
            const textArea = document.createElement('textarea');
            textArea.value = codeElement.textContent;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            // Mostrar notificación
            alert('Código copiado al portapapeles!');
        }
    </script>
    
    @stack('scripts')
</body>
</html>