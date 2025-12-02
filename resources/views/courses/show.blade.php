@extends('layouts.app')

@section('title', $course['name'] . ' - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5 fw-bold text-primary">
                    <i class="fas fa-book me-2"></i>
                    {{ $course['name'] }}
                </h1>
                <p class="lead">{{ $course['description'] }}</p>
            </div>
            <x-status-badge status="active" class="fs-6">DISPONIBLE</x-status-badge>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <x-custom-card title="Detalles del Curso" icon="fas fa-info-circle" color="primary">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">Información General</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <strong>Duración:</strong> {{ $course['duration'] }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-user text-primary me-2"></i>
                            <strong>Instructor:</strong> {{ $course['instructor'] }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <strong>Fecha inicio:</strong> 15 Nov 2024
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Contenido del Curso</h5>
                    <ul>
                        <li>Módulo 1: Introducción</li>
                        <li>Módulo 2: Fundamentos</li>
                        <li>Módulo 3: Proyectos Prácticos</li>
                        <li>Módulo 4: Evaluación Final</li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-4">
                <h5 class="fw-bold">Descripción Completa</h5>
                <p>Este curso está diseñado para proporcionar una comprensión completa del tema. A lo largo del curso, los estudiantes participarán en ejercicios prácticos y proyectos que les permitirán aplicar lo aprendido en situaciones reales.</p>
            </div>
            
            <div class="d-flex gap-3 mt-4">
                <x-primary-button icon="fas fa-edit">
                    Editar Curso
                </x-primary-button>
                <x-primary-button icon="fas fa-users" class="btn-success">
                    Inscribir Estudiantes
                </x-primary-button>
                <x-primary-button icon="fas fa-arrow-left" outline="true" 
                                  href="{{ route('courses.index') }}">
                    Volver a Cursos
                </x-primary-button>
            </div>
        </x-custom-card>
    </div>
    
    <div class="col-md-4">
        <x-custom-card title="Acciones Rápidas" icon="fas fa-bolt" color="warning">
            <div class="d-grid gap-2">
                <x-primary-button icon="fas fa-download" outline="true">
                    Descargar Material
                </x-primary-button>
                <x-primary-button icon="fas fa-chart-line" outline="true">
                    Ver Estadísticas
                </x-primary-button>
                <x-primary-button icon="fas fa-share-alt" outline="true">
                    Compartir Curso
                </x-primary-button>
            </div>
        </x-custom-card>
        
        <x-custom-card title="Estadísticas" icon="fas fa-chart-bar" color="success" class="mt-4">
            <div class="text-center">
                <h2 class="display-4 fw-bold">85%</h2>
                <p class="text-muted">Tasa de finalización</p>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 85%"></div>
                </div>
            </div>
        </x-custom-card>
    </div>
</div>
@endsection