@extends('layouts.app')

@section('title', 'Cursos - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-graduation-cap me-2"></i>
            Cursos Disponibles
        </h1>
        <p class="lead">Explora nuestra oferta de cursos de programación y robótica.</p>
    </div>
</div>

<x-alert-message type="info" class="mb-4" dismissible="true">
    <strong>¡Nuevos cursos!</strong> Matrícula abierta para el próximo semestre.
</x-alert-message>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="h4">Lista de Cursos</h3>
            <x-primary-button icon="fas fa-plus" href="{{ route('courses.create') }}">
                Nuevo Curso
            </x-primary-button>
        </div>
    </div>
</div>

<div class="row">
    @foreach($courses as $course)
    <div class="col-md-4 mb-4">
        <x-custom-card 
            title="{{ $course['name'] }}" 
            subtitle="{{ $course['duration'] }} | {{ $course['level'] }}"
            icon="fas fa-book"
            color="primary"
        >
            <p class="card-text">Descripción detallada del curso {{ $course['name'] }}.</p>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <x-status-badge status="active" />
                <div>
                    <x-primary-button 
                        icon="fas fa-eye" 
                        size="sm" 
                        outline="true"
                        href="{{ route('courses.show', $course['id']) }}"
                    >
                        Ver Detalles
                    </x-primary-button>
                </div>
            </div>
        </x-custom-card>
    </div>
    @endforeach
</div>

<div class="row mt-5">
    <div class="col-12">
        <x-info-panel title="Información de los Cursos" icon="fas fa-info-circle">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold">Características Incluidas</h6>
                    <ul>
                        <li>Acceso 24/7 a la plataforma</li>
                        <li>Material descargable</li>
                        <li>Proyectos prácticos</li>
                        <li>Certificado al finalizar</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">Requisitos</h6>
                    <ul>
                        <li>Conocimientos básicos de programación</li>
                        <li>Computadora con internet</li>
                        <li>Dedicación mínima de 5 horas semanales</li>
                    </ul>
                </div>
            </div>
        </x-info-panel>
    </div>
</div>
@endsection