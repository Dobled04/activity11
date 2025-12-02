@extends('layouts.app')

@section('title', 'Componentes - Activity 11')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-puzzle-piece me-2"></i>
            Componentes Blade
        </h1>
        <p class="lead">Demo de los 5 componentes Blade personalizados creados para Activity 11.</p>
    </div>
</div>

<x-alert-message type="info" class="mb-4" dismissible="true">
    Estos componentes son reutilizables en todas las vistas de la aplicación.
</x-alert-message>

<!-- Componente 1: CustomCard -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="h3 mb-4 border-bottom pb-2">
            <i class="fas fa-id-card text-primary me-2"></i>
            1. Componente <code>&lt;x-custom-card&gt;</code>
        </h2>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Ejemplo en Uso:</h4>
                <x-custom-card 
                    title="Tarjeta de Ejemplo" 
                    subtitle="Subtítulo de la tarjeta"
                    icon="fas fa-star"
                    color="primary"
                >
                    <p>Esta es una demostración del componente <strong>CustomCard</strong>. Puede incluir cualquier contenido en el slot principal.</p>
                    
                    <x-slot name="header">
                        <x-status-badge status="new" />
                    </x-slot>
                    
                    <x-slot name="footer">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Creado el 15/11/2024</span>
                            <x-primary-button size="sm">Acción</x-primary-button>
                        </div>
                    </x-slot>
                </x-custom-card>
            </div>
            
            <div class="col-md-6">
                <h4>Código Blade:</h4>
                <div class="code-block">
<pre><code>&lt;x-custom-card 
    title="Tarjeta de Ejemplo" 
    subtitle="Subtítulo de la tarjeta"
    icon="fas fa-star"
    color="primary"
&gt;
    &lt;p&gt;Contenido de la tarjeta...&lt;/p&gt;
    
    &lt;x-slot name="header"&gt;
        &lt;x-status-badge status="new" /&gt;
    &lt;/x-slot&gt;
    
    &lt;x-slot name="footer"&gt;
        &lt;div class="d-flex justify-content-between"&gt;
            &lt;span class="text-muted small"&gt;Creado el 15/11/2024&lt;/span&gt;
            &lt;x-primary-button size="sm"&gt;Acción&lt;/x-primary-button&gt;
        &lt;/div&gt;
    &lt;/x-slot&gt;
&lt;/x-custom-card&gt;</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Componente 2: PrimaryButton -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="h3 mb-4 border-bottom pb-2">
            <i class="fas fa-button text-success me-2"></i>
            2. Componente <code>&lt;x-primary-button&gt;</code>
        </h2>
        
        <h4>Ejemplos:</h4>
        <div class="d-flex flex-wrap gap-3 mb-4">
            <x-primary-button>Botón Básico</x-primary-button>
            <x-primary-button icon="fas fa-save">Con Icono</x-primary-button>
            <x-primary-button size="lg">Grande</x-primary-button>
            <x-primary-button size="sm">Pequeño</x-primary-button>
            <x-primary-button outline="true">Outline</x-primary-button>
            <x-primary-button icon="fas fa-download" class="btn-success">Success</x-primary-button>
            <x-primary-button icon="fas fa-exclamation-triangle" class="btn-danger">Peligro</x-primary-button>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Código Blade:</h4>
                <div class="code-block">
<pre><code>&lt;x-primary-button&gt;Botón Básico&lt;/x-primary-button&gt;

&lt;x-primary-button icon="fas fa-save"&gt;Con Icono&lt;/x-primary-button&gt;

&lt;x-primary-button size="lg"&gt;Grande&lt;/x-primary-button&gt;

&lt;x-primary-button outline="true"&gt;Outline&lt;/x-primary-button&gt;</code></pre>
                </div>
            </div>
            <div class="col-md-6">
                <h4>Propiedades:</h4>
                <ul>
                    <li><code>icon</code>: Icono de Font Awesome</li>
                    <li><code>size</code>: sm, md (default), lg</li>
                    <li><code>outline</code>: true/false</li>
                    <li><code>type</code>: button (default), submit, reset</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Componente 3: AlertMessage -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="h3 mb-4 border-bottom pb-2">
            <i class="fas fa-exclamation-circle text-warning me-2"></i>
            3. Componente <code>&lt;x-alert-message&gt;</code>
        </h2>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <x-alert-message type="success" class="mb-3">
                    Éxito: Operación completada correctamente.
                </x-alert-message>
                <x-alert-message type="danger" class="mb-3">
                    Error: Ha ocurrido un problema.
                </x-alert-message>
            </div>
            <div class="col-md-6">
                <x-alert-message type="warning" class="mb-3">
                    Advertencia: Verifica los datos ingresados.
                </x-alert-message>
                <x-alert-message type="info" class="mb-3">
                    Información: Nuevas características disponibles.
                </x-alert-message>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Código Blade:</h4>
                <div class="code-block">
<pre><code>&lt;x-alert-message type="success"&gt;
    Éxito: Operación completada correctamente.
&lt;/x-alert-message&gt;

&lt;x-alert-message type="danger"&gt;
    Error: Ha ocurrido un problema.
&lt;/x-alert-message&gt;

&lt;x-alert-message type="warning"&gt;
    Advertencia: Verifica los datos ingresados.
&lt;/x-alert-message&gt;</code></pre>
                </div>
            </div>
            <div class="col-md-6">
                <h4>Propiedades:</h4>
                <ul>
                    <li><code>type</code>: success, danger, warning, info</li>
                    <li><code>dismissible</code>: true (default), false</li>
                    <li><code>icon</code>: Icono personalizado (opcional)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Componente 4: StatusBadge -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="h3 mb-4 border-bottom pb-2">
            <i class="fas fa-tag text-info me-2"></i>
            4. Componente <code>&lt;x-status-badge&gt;</code>
        </h2>
        
        <h4>Ejemplos:</h4>
        <div class="d-flex flex-wrap gap-3 mb-4">
            <x-status-badge status="active">Activo</x-status-badge>
            <x-status-badge status="inactive">Inactivo</x-status-badge>
            <x-status-badge status="pending">Pendiente</x-status-badge>
            <x-status-badge status="completed">Completado</x-status-badge>
            <x-status-badge status="cancelled">Cancelado</x-status-badge>
            <x-status-badge status="new">Nuevo</x-status-badge>
            <x-status-badge status="active" icon="fas fa-check">Con Icono</x-status-badge>
            <x-status-badge status="active" :pill="false">Sin Pill</x-status-badge>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Código Blade:</h4>
                <div class="code-block">
<pre><code>&lt;x-status-badge status="active"&gt;Activo&lt;/x-status-badge&gt;

&lt;x-status-badge status="pending"&gt;Pendiente&lt;/x-status-badge&gt;

&lt;x-status-badge status="completed" icon="fas fa-check"&gt;Completado&lt;/x-status-badge&gt;

&lt;x-status-badge status="active" :pill="false"&gt;Sin Pill&lt;/x-status-badge&gt;</code></pre>
                </div>
            </div>
            <div class="col-md-6">
                <h4>Propiedades:</h4>
                <ul>
                    <li><code>status</code>: active, inactive, pending, completed, cancelled, new</li>
                    <li><code>pill</code>: true (default), false</li>
                    <li><code>icon</code>: Icono personalizado (opcional)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Componente 5: InfoPanel -->
<div class="row">
    <div class="col-12">
        <h2 class="h3 mb-4 border-bottom pb-2">
            <i class="fas fa-info-square text-dark me-2"></i>
            5. Componente <code>&lt;x-info-panel&gt;</code>
        </h2>
        
        <div class="row">
            <div class="col-md-6">
                <x-info-panel title="Panel Informativo" icon="fas fa-lightbulb">
                    <p>Este componente es útil para agrupar información relacionada en una sección destacada.</p>
                    <p>Puede incluir cualquier contenido en el slot principal.</p>
                    
                    <x-slot name="footer">
                        <div class="text-end">
                            <x-primary-button size="sm" outline="true">Aprender Más</x-primary-button>
                        </div>
                    </x-slot>
                </x-info-panel>
            </div>
            
            <div class="col-md-6">
                <h4>Código Blade:</h4>
                <div class="code-block">
<pre><code>&lt;x-info-panel title="Panel Informativo" icon="fas fa-lightbulb"&gt;
    &lt;p&gt;Este componente es útil para agrupar información...&lt;/p&gt;
    
    &lt;x-slot name="footer"&gt;
        &lt;div class="text-end"&gt;
            &lt;x-primary-button size="sm" outline="true"&gt;
                Aprender Más
            &lt;/x-primary-button&gt;
        &lt;/div&gt;
    &lt;/x-slot&gt;
&lt;/x-info-panel&gt;</code></pre>
                </div>
                
                <h4 class="mt-4">Propiedades:</h4>
                <ul>
                    <li><code>title</code>: Título del panel (opcional)</li>
                    <li><code>icon</code>: Icono de Font Awesome (opcional)</li>
                    <li><code>color</code>: Color del icono (opcional)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <x-custom-card title="Resumen de la Actividad" icon="fas fa-clipboard-check" color="success">
            <p>Se han creado exitosamente <strong>5 componentes Blade personalizados</strong> que cumplen con los requisitos de la actividad:</p>
            
            <ol>
                <li><strong>CustomCard</strong>: Tarjetas personalizables con múltiples slots</li>
                <li><strong>PrimaryButton</strong>: Botones con variantes y iconos</li>
                <li><strong>AlertMessage</strong>: Sistema de alertas con tipos y dismiss</li>
                <li><strong>StatusBadge</strong>: Badges de estado con iconos y colores</li>
                <li><strong>InfoPanel</strong>: Paneles informativos destacados</li>
            </ol>
            
            <p>Todos los componentes utilizan el mismo layout principal (<code>resources/views/layouts/app.blade.php</code>) y son completamente reutilizables en todas las vistas.</p>
            
            <div class="text-center mt-4">
                <x-primary-button icon="fas fa-home" href="{{ route('home') }}">
                    Volver al Inicio
                </x-primary-button>
            </div>
        </x-custom-card>
    </div>
</div>
@endsection