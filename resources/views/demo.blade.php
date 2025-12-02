@ex@extends('layouts.app')

@section('title', 'Demo - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-play-circle me-2"></i>
            Demostración Completa
        </h1>
        <p class="lead">Interfaz que muestra todos los componentes trabajando juntos.</p>
    </div>
</div>

<!-- Sección con múltiples componentes -->
<div class="row mb-5">
    <div class="col-12">
        <x-custom-card title="Dashboard de Activity 11" icon="fas fa-tachometer-alt" color="primary">
            <x-slot name="header">
                <x-status-badge status="active" icon="fas fa-check"> EN LÍNEA</x-status-badge>
            </x-slot>
            
            <p>Este dashboard muestra cómo todos los componentes creados pueden trabajar juntos en una interfaz cohesiva.</p>
            
            <x-alert-message type="info" class="mb-4">
                <strong>Nota:</strong> Todos los componentes son responsivos y se adaptan a diferentes tamaños de pantalla.
            </x-alert-message>
            
            <div class="row mt-4">
                <div class="col-md-3">
                    <x-info-panel title="Cursos" icon="fas fa-book">
                        <h2 class="display-6 fw-bold text-center">12</h2>
                        <p class="text-center text-muted">Disponibles</p>
                    </x-info-panel>
                </div>
                <div class="col-md-3">
                    <x-info-panel title="Kits" icon="fas fa-robot">
                        <h2 class="display-6 fw-bold text-center">8</h2>
                        <p class="text-center text-muted">En inventario</p>
                    </x-info-panel>
                </div>
                <div class="col-md-3">
                    <x-info-panel title="Usuarios" icon="fas fa-users">
                        <h2 class="display-6 fw-bold text-center">156</h2>
                        <p class="text-center text-muted">Registrados</p>
                    </x-info-panel>
                </div>
                <div class="col-md-3">
                    <x-info-panel title="Actividad" icon="fas fa-chart-line">
                        <h2 class="display-6 fw-bold text-center">94%</h2>
                        <p class="text-center text-muted">Completada</p>
                    </x-info-panel>
                </div>
            </div>
        </x-custom-card>
    </div>
</div>

<!-- Ejemplos de formulario -->
<div class="row mb-5">
    <div class="col-md-6">
        <x-custom-card title="Formulario de Ejemplo" icon="fas fa-edit" color="success">
            <form>
                <div class="mb-3">
                    <label for="demoName" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="demoName" placeholder="Ingresa tu nombre">
                </div>
                
                <div class="mb-3">
                    <label for="demoEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="demoEmail" placeholder="nombre@ejemplo.com">
                </div>
                
                <div class="mb-3">
                    <label for="demoCourse" class="form-label">Curso de Interés</label>
                    <select class="form-select" id="demoCourse">
                        <option selected>Selecciona un curso</option>
                        <option value="1">Laravel Avanzado</option>
                        <option value="2">Vue.js 3</option>
                        <option value="3">Robótica Básica</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="demoMessage" class="form-label">Mensaje</label>
                    <textarea class="form-control" id="demoMessage" rows="3" placeholder="Escribe tu mensaje..."></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <x-primary-button type="reset" outline="true">
                        <i class="fas fa-undo me-2"></i>Limpiar
                    </x-primary-button>
                    
                    <x-primary-button type="submit" icon="fas fa-paper-plane">
                        Enviar Mensaje
                    </x-primary-button>
                </div>
            </form>
        </x-custom-card>
    </div>
    
    <div class="col-md-6">
        <x-custom-card title="Lista de Tareas" icon="fas fa-tasks" color="warning">
            <div class="list-group">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <x-status-badge status="completed" class="me-2" />
                        <span>Crear layout principal</span>
                    </div>
                    <small class="text-muted">Hoy</small>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <x-status-badge status="active" class="me-2" />
                        <span>Desarrollar componentes Blade</span>
                    </div>
                    <small class="text-muted">En progreso</small>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <x-status-badge status="pending" class="me-2" />
                        <span>Crear vistas para cursos</span>
                    </div>
                    <small class="text-muted">Mañana</small>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <x-status-badge status="pending" class="me-2" />
                        <span>Crear vistas para kits</span>
                    </div>
                    <small class="text-muted">Esta semana</small>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <x-status-badge status="new" class="me-2" />
                        <span>Subir a GitHub</span>
                    </div>
                    <small class="text-muted">Próximo paso</small>
                </div>
            </div>
            
            <div class="mt-4">
                <x-alert-message type="success">
                    <strong>¡Progreso excelente!</strong> Has completado 2 de 5 tareas principales.
                </x-alert-message>
            </div>
            
            <div class="d-grid gap-2 mt-3">
                <x-primary-button icon="fas fa-plus">Nueva Tarea</x-primary-button>
                <x-primary-button icon="fas fa-sync" outline="true">Actualizar Lista</x-primary-button>
            </div>
        </x-custom-card>
    </div>
</div>

<!-- Sección de acciones rápidas -->
<div class="row">
    <div class="col-12">
        <x-custom-card title="Acciones Rápidas" icon="fas fa-bolt" color="danger">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <x-primary-button icon="fas fa-plus-circle" class="btn-lg btn-success w-100 py-3">
                        Nuevo Curso
                    </x-primary-button>
                </div>
                <div class="col-md-3 mb-3">
                    <x-primary-button icon="fas fa-robot" class="btn-lg btn-info w-100 py-3">
                        Agregar Kit
                    </x-primary-button>
                </div>
                <div class="col-md-3 mb-3">
                    <x-primary-button icon="fas fa-download" class="btn-lg btn-warning w-100 py-3">
                        Exportar Datos
                    </x-primary-button>
                </div>
                <div class="col-md-3 mb-3">
                    <x-primary-button icon="fas fa-cog" class="btn-lg btn-dark w-100 py-3">
                        Configuración
                    </x-primary-button>
                </div>
            </div>
        </x-custom-card>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <x-info-panel title="Conclusión de Activity 11" icon="fas fa-flag-checkered">
            <p>Esta demostración muestra que se han cumplido todos los requisitos de la actividad:</p>
            
            <div class="row">
                <div class="col-md-6">
                    <ul>
                        <li>✅ Layout principal creado y funcional</li>
                        <li>✅ 5 componentes Blade personalizados</li>
                        <li>✅ Vistas para cursos y kits de robótica</li>
                        <li>✅ Diseño responsivo y moderno</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul>
                        <li>✅ Sistema de rutas organizado</li>
                        <li>✅ Controladores para cada sección</li>
                        <li>✅ Integración de Bootstrap 5</li>
                        <li>✅ Uso de íconos Font Awesome</li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <x-primary-button icon="fas fa-code" href="{{ route('components.index') }}" class="me-3">
                    Ver Componentes
                </x-primary-button>
                <x-primary-button icon="fas fa-home" href="{{ route('home') }}">
                    Volver al Inicio
                </x-primary-button>
            </div>
        </x-info-panel>
    </div>
</div>
@endsection