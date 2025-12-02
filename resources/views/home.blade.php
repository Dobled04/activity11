echo @component << 'EOF' > resources\views\home.blade.php
@extends('layouts.app')

@section('title', 'Home - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <x-custom-card 
            title="Bienvenido a Activity 11" 
            icon="fas fa-rocket" 
            color="primary"
            class="border-0 shadow-lg"
        >
            <x-slot name="header">
                <x-status-badge status="new" class="fs-6">ACTIVIDAD ACTUAL</x-status-badge>
            </x-slot>
            
            <p class="lead mb-4">
                Esta aplicación Laravel demuestra la implementación de un <strong>layout principal</strong> 
                y <strong>componentes Blade personalizados</strong> como parte de la actividad práctica número 11.
            </p>
            
            <x-alert-message type="info" class="mb-4">
                <strong>Objetivo:</strong> Crear un layout reutilizable y al menos 3 componentes Blade 
                personalizados para una aplicación de cursos y kits de robótica.
            </x-alert-message>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Requisitos Completados
                    </h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0 bg-transparent">
                            <i class="fas fa-check text-success me-2"></i>
                            Layout principal implementado en <code>resources/views/layouts/app.blade.php</code>
                        </li>
                        <li class="list-group-item border-0 bg-transparent">
                            <i class="fas fa-check text-success me-2"></i>
                            5 componentes Blade personalizados creados
                        </li>
                        <li class="list-group-item border-0 bg-transparent">
                            <i class="fas fa-check text-success me-2"></i>
                            Diseño responsivo con Bootstrap 5
                        </li>
                        <li class="list-group-item border-0 bg-transparent">
                            <i class="fas fa-check text-success me-2"></i>
                            Sistema de rutas organizado
                        </li>
                        <li class="list-group-item border-0 bg-transparent">
                            <i class="fas fa-check text-success me-2"></i>
                            Iconos de Font Awesome integrados
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-cogs text-primary me-2"></i>
                        Componentes Disponibles
                    </h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <x-custom-card title="CustomCard" color="primary" class="h-100">
                                <small>Tarjetas personalizables con múltiples opciones</small>
                            </x-custom-card>
                        </div>
                        <div class="col-6">
                            <x-custom-card title="PrimaryButton" color="success" class="h-100">
                                <small>Botones con gradientes y efectos hover</small>
                            </x-custom-card>
                        </div>
                        <div class="col-6">
                            <x-custom-card title="AlertMessage" color="warning" class="h-100">
                                <small>Sistema de alertas con iconos</small>
                            </x-custom-card>
                        </div>
                        <div class="col-6">
                            <x-custom-card title="StatusBadge" color="info" class="h-100">
                                <small>Badges de estado personalizables</small>
                            </x-custom-card>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-3 mt-4 flex-wrap">
                <x-primary-button icon="fas fa-book" href="{{ route('courses.index') }}">
                    Ver Cursos
                </x-primary-button>
                <x-primary-button icon="fas fa-robot" class="btn-success" href="{{ route('kits.index') }}">
                    Ver Kits de Robótica
                </x-primary-button>
                <x-primary-button icon="fas fa-code" class="btn-info" href="{{ route('components.index') }}">
                    Ver Componentes
                </x-primary-button>
                <x-primary-button icon="fas fa-eye" class="btn-dark" href="{{ route('demo') }}">
                    Ver Demostración
                </x-primary-button>
            </div>
        </x-custom-card>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <x-custom-card title="Cursos Disponibles" icon="fas fa-graduation-cap" color="success">
            <p>Explora nuestra variedad de cursos de programación y robótica.</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <x-status-badge status="active">Laravel Avanzado</x-status-badge>
                <x-status-badge status="new">Vue.js 3</x-status-badge>
                <x-status-badge status="completed">JavaScript ES6+</x-status-badge>
            </div>
            <x-primary-button icon="fas fa-arrow-right" href="{{ route('courses.index') }}" size="sm">
                Explorar Cursos
            </x-primary-button>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Kits de Robótica" icon="fas fa-robot" color="info">
            <p>Kits completos para tus proyectos de robótica educativa.</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <x-status-badge status="active">Kit Arduino</x-status-badge>
                <x-status-badge status="pending">Raspberry Pi 4</x-status-badge>
                <x-status-badge status="active">IoT Development</x-status-badge>
            </div>
            <x-primary-button icon="fas fa-arrow-right" class="btn-success" href="{{ route('kits.index') }}" size="sm">
                Ver Kits
            </x-primary-button>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Tecnologías Usadas" icon="fas fa-laptop-code" color="warning">
            <p>Tecnologías implementadas en esta actividad:</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <x-status-badge status="active" icon="fab fa-laravel">Laravel 10</x-status-badge>
                <x-status-badge status="active" icon="fab fa-bootstrap">Bootstrap 5</x-status-badge>
                <x-status-badge status="active" icon="fas fa-code">Blade</x-status-badge>
            </div>
            <x-primary-button icon="fas fa-code" class="btn-dark" href="{{ route('components.index') }}" size="sm">
                Ver Componentes
            </x-primary-button>
        </x-custom-card>
    </div>
</div>
@endsection

@section('activity-info')
<div class="mt-5 pt-4 border-top">
    <x-info-panel title="Información de la Actividad" icon="fas fa-tasks">
        <div class="row">
            <div class="col-md-6">
                <h6><i class="fas fa-list-check me-2"></i>Características Principales</h6>
                <ul class="small">
                    <li>Layout principal con header, navegación y footer</li>
                    <li>5 componentes Blade reutilizables</li>
                    <li>Sistema de rutas organizado por recursos</li>
                    <li>Diseño responsivo y moderno</li>
                    <li>Integración de Font Awesome icons</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6><i class="fas fa-code-branch me-2"></i>Estructura del Proyecto</h6>
                <div class="code-block small">
                    activity11/<br>
                    ├── resources/views/<br>
                    │   ├── layouts/app.blade.php<br>
                    │   ├── components/<br>
                    │   │   ├── custom-card.blade.php<br>
                    │   │   ├── primary-button.blade.php<br>
                    │   │   ├── alert-message.blade.php<br>
                    │   │   ├── status-badge.blade.php<br>
                    │   │   └── info-panel.blade.php<br>
                    │   ├── courses/<br>
                    │   ├── kits/<br>
                    │   └── components/index.blade.php
                </div>
            </div>
        </div>
    </x-info-panel>
</div>
@endsection
EOF