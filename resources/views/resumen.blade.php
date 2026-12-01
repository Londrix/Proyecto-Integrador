@extends('layouts.app')

@section('title', 'Resumen del Proyecto | Azzienda')

@section('styles')
{{-- CDN de FontAwesome para el reporte de métricas --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<!-- CONTENEDOR PRINCIPAL: Formato Dashboard unificado de Azzienda -->
<div class="flex min-h-screen bg-white" style="width: 100vw; overflow-x: hidden;">

    <!-- ==========================================
        SIDEBAR (Barra Lateral Fija Compartida)
        ========================================== -->
    <aside class="flex flex-col justify-between p-6" 
           style="width: 260px; background-color: var(--color-dark); min-height: 100vh; flex-shrink: 0;">
        <div>
            <!-- Logo Corporativo -->
            <h2 class="uppercase tracking-wider mb-8" style="color: var(--color-info); font-size: 1.8rem; font-family: var(--font-titles);">
                Azzienda
            </h2>

            <!-- Menú de Navegación -->
            <ul class="flex flex-col gap-4" style="list-style: none; padding: 0;">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold no-underline rounded-lg flex items-center gap-3 w-full" 
                       style="color: var(--color-white); padding: 14px 18px; background-color: rgba(255,255,255,0.05); transition: background 0.2s;">
                        <i class="fa-solid fa-house" style="color: var(--color-accent);"></i> Inicio
                    </a>
                </li>
            </ul>
        </div>

        <!-- Perfil de Usuario en Barra Lateral -->
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="{{ route('perfil.show') }}" class="text-sm font-bold no-underline flex items-center gap-3" 
               style="color: var(--color-accent); font-family: var(--font-body);">
                <i class="fa-solid fa-circle-user" style="font-size: 1.3rem;"></i> Perfil
            </a>
        </div>
    </aside>

    <!-- ==========================================
        MAIN CONTENT (Área del Reporte Ejecutivo)
        ========================================== -->
    <main class="flex flex-col w-full" style="background-color: var(--color-white);">

        <!-- TOP BAR: Barra Superior Constante -->
        <div class="flex items-center justify-between p-6 w-full" 
             style="border-bottom: 1px solid rgba(39, 30, 34, 0.08); background-color: var(--color-white);">
            <div class="flex items-center gap-3">
                <h2 style="font-size: 1.5rem; margin: 0; font-family: var(--font-titles);">Azzienda</h2>
                <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider" 
                      style="background-color: var(--color-dark); color: var(--color-white); font-family: var(--font-titles);">
                    🗓️ Jornada: Día {{ $diaSimulacion ?? 1 }}
                </span>
            </div>
            
            <a href="{{ route('logout') }}" class="text-sm font-bold no-underline rounded-lg" 
               style="color: var(--color-dark); padding: 10px 20px; border: 1.5px solid var(--color-dark);"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <!-- CONTENEDOR CENTRAL DEL REPORTE -->
        <div class="p-8 w-full mx-auto flex flex-col gap-8" style="max-width: 1050px; margin: 0 auto; padding-top: 40px; padding-bottom: 60px;">

            @if(session('success'))
                <div class="rounded-xl p-4 font-bold text-sm" style="background-color: #d1e7dd; color: #0f5132; border: 1.5px solid #badbcc;">
                    ✔ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl p-4 font-bold text-sm" style="background-color: #fce8e6; color: #a81c1c; border: 1.5px solid #f5c2c2;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- HEADER DEL REPORTE -->
            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; border-bottom: 2px solid rgba(39, 30, 34, 0.05); padding-bottom: 25px;">
                <div>
                    <h3 style="margin: 0 0 8px 0; font-size: 2rem; font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px;">
                        Resumen del proyecto
                    </h3>
                    <p class="text-base" style="margin: 0; color: var(--color-dark); opacity: 0.6; font-family: var(--font-body);">
                        Ficha consolidada de viabilidad, costos y evolución diaria de la simulación.
                    </p>
                </div>
                <div class="text-right flex flex-col items-end">
                    <span class="text-xs uppercase font-bold tracking-wider opacity-60">Jornada Activa</span>
                    <span class="text-3xl font-bold" style="color: var(--color-accent); font-family: var(--font-titles);">
                        DÍA {{ $diaSimulacion ?? 1 }}
                    </span>
                </div>
            </div>

            <!-- SECCIÓN 1: DATOS DE LA EMPRESA (Fichas dinámicas) -->
            <div class="bg-crema rounded-2xl p-8 shadow-sm flex flex-col gap-6" style="border: 1px solid rgba(39, 30, 34, 0.04);">
                <h4 style="font-size: 1.15rem; color: var(--color-dark); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-building" style="color: var(--color-accent);"></i> Estructura Corporativa
                </h4>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
                    <div class="bg-white rounded-xl p-4" style="border: 1px solid rgba(39, 30, 34, 0.06); box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                        <small class="text-muted block uppercase font-bold tracking-wider mb-1" style="font-size: 0.7rem; opacity: 0.5; font-family: var(--font-titles);">Empresa</small>
                        <span class="font-bold text-base" style="color: var(--color-dark);">{{ $empresa->nombre ?? 'No especificado' }}</span>
                    </div>
                    <div class="bg-white rounded-xl p-4" style="border: 1px solid rgba(39, 30, 34, 0.06); box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                        <small class="text-muted block uppercase font-bold tracking-wider mb-1" style="font-size: 0.7rem; opacity: 0.5; font-family: var(--font-titles);">Giro Comercial</small>
                        <span class="font-bold text-base" style="color: var(--color-dark);">{{ $empresa->giro ?? 'No especificado' }}</span>
                    </div>
                    <div class="bg-white rounded-xl p-4" style="border: 1px solid rgba(39, 30, 34, 0.06); box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                        <small class="text-muted block uppercase font-bold tracking-wider mb-1" style="font-size: 0.7rem; opacity: 0.5; font-family: var(--font-titles);">Tipo de Oferta</small>
                        <span class="font-bold text-sm text-center px-3 py-1 rounded block w-full mt-1 uppercase" style="background-color: rgba(245, 173, 117, 0.12); color: var(--color-accent); font-weight: 700;">
                            {{ $oferta->tipo_oferta ?? 'No especificado' }}
                        </span>
                    </div>
                    <div class="bg-white rounded-xl p-4" style="border: 1px solid rgba(39, 30, 34, 0.06); box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                        <small class="text-muted block uppercase font-bold tracking-wider mb-1" style="font-size: 0.7rem; opacity: 0.5; font-family: var(--font-titles);">Modelo / Nombre de Oferta</small>
                        <span class="font-bold text-base" style="color: var(--color-dark);">{{ $oferta->nombre ?? 'No especificado' }}</span>
                    </div>
                </div>

                @if(!empty($oferta->descripcion) && $oferta->descripcion !== '—')
                    <div class="bg-white rounded-xl p-4" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                        <small class="text-muted block uppercase font-bold tracking-wider mb-1" style="font-size: 0.7rem; opacity: 0.5; font-family: var(--font-titles);">Descripción</small>
                        <p style="margin: 0; color: var(--color-dark); font-size: 0.95rem;">{{ $oferta->descripcion }}</p>
                    </div>
                @endif
            </div>

            <!-- SECCIÓN 2: LOGÍSTICA DE MATERIALES -->
            <div class="rounded-2xl p-8" style="background-color: var(--color-white); border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                <div class="flex items-center justify-between mb-6" style="padding-bottom: 12px; border-bottom: 2px solid var(--color-bg-app);">
                    <h4 style="font-size: 1.15rem; color: var(--color-dark); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                        <i class="fa-solid fa-boxes-stacked mr-2" style="color: #4ac6d4;"></i> Desglose de Insumos y Activos (Día {{ $diaSimulacion ?? 1 }})
                    </h4>
                    @if(isset($materialesHeredados) && $materialesHeredados->count() > 0)
                        <span class="text-xs px-2.5 py-1 rounded font-bold uppercase" style="background-color: #d1e7dd; color: #0f5132;">
                            {{ $materialesHeredados->count() }} elementos transferidos a $0
                        </span>
                    @endif
                </div>

                <div class="flex flex-col gap-8" style="margin-top: 20px;">
                    
                    <!-- CATEGORÍA 1: INSUMOS DIRECTOS -->
                    <div class="flex flex-col gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded" style="background-color: rgba(74, 198, 212, 0.08); color: #14bdcc; font-family: var(--font-titles); width: max-content;">Insumos directos</span>
                        <div style="overflow-x: auto; border: 1px solid rgba(39, 30, 34, 0.06); border-radius: 12px;">
                            @if(isset($directos) && $directos->count())
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                                    <thead>
                                        <tr style="background-color: var(--color-bg-app); opacity: 0.8; font-family: var(--font-titles); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px;">
                                            <th style="padding: 12px 16px; text-align: left;">Detalle del Material</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 140px;">Origen</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 150px;">Cantidad</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 120px;">Unidad</th>
                                            <th style="padding: 12px 16px; text-align: right; width: 180px;">Costo Inversión</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($directos as $m)
                                            <tr style="border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                                                <td style="padding: 16px; color: var(--color-dark); font-weight: 500;">{{ $m->nombre }}</td>
                                                <td style="padding: 16px; text-align: center;">
                                                    @if($m->es_heredado)
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #d1e7dd; color: #0f5132;">Heredado ($0)</span>
                                                    @else
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #e2e3e5; color: #383d41;">Compra Nueva</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px; text-align: center; color: var(--color-dark); opacity: 0.7;">{{ $m->cantidad }}</td>
                                                <td style="padding: 16px; text-align: center; color: var(--color-dark); opacity: 0.7;">{{ $m->unidad_medida }}</td>
                                                <td class="font-bold" style="padding: 16px; text-align: right; color: var(--color-dark); font-family: var(--font-titles); font-size: 1.05rem;">
                                                    ${{ number_format($m->costo_total, 2) }} MXN
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="p-4 text-sm italic text-muted" style="margin: 0;">Sin insumos directos registrados para este día.</p>
                            @endif
                        </div>
                    </div>

                    <!-- CATEGORÍA 2: INSUMOS INDIRECTOS -->
                    <div class="flex flex-col gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded align-self-start" style="background-color: rgba(39, 30, 34, 0.04); color: var(--color-dark); opacity: 0.8; font-family: var(--font-titles); width: max-content;">Insumos indirectos</span>
                        <div style="overflow-x: auto; border: 1px solid rgba(39, 30, 34, 0.06); border-radius: 12px;">
                            @if(isset($indirectos) && $indirectos->count())
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                                    <thead>
                                        <tr style="background-color: var(--color-bg-app); opacity: 0.8; font-family: var(--font-titles); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px;">
                                            <th style="padding: 12px 16px; text-align: left;">Detalle del Insumo</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 140px;">Origen</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 150px;">Cantidad</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 120px;">Unidad</th>
                                            <th style="padding: 12px 16px; text-align: right; width: 180px;">Costo Inversión</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($indirectos as $m)
                                            <tr style="border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                                                <td style="padding: 16px; color: var(--color-dark); font-weight: 500;">{{ $m->nombre }}</td>
                                                <td style="padding: 16px; text-align: center;">
                                                    @if($m->es_heredado)
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #d1e7dd; color: #0f5132;">Heredado ($0)</span>
                                                    @else
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #e2e3e5; color: #383d41;">Compra Nueva</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px; text-align: center; color: var(--color-dark); opacity: 0.7;">{{ $m->cantidad }}</td>
                                                <td style="padding: 16px; text-align: center; color: var(--color-dark); opacity: 0.7;">{{ $m->unidad_medida }}</td>
                                                <td class="font-bold" style="padding: 16px; text-align: right; color: var(--color-dark); font-family: var(--font-titles); font-size: 1.05rem;">
                                                    ${{ number_format($m->costo_total, 2) }} MXN
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="p-4 text-sm italic text-muted" style="margin: 0;">Sin insumos indirectos registrados para este día.</p>
                            @endif
                        </div>
                    </div>

                    <!-- CATEGORÍA 3: UTENSILIOS Y HERRAMIENTAS -->
                    <div class="flex flex-col gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded align-self-start" style="background-color: rgba(39, 30, 34, 0.04); color: var(--color-dark); opacity: 0.8; font-family: var(--font-titles); width: max-content;">Utensilios / Herramientas Activas</span>
                        <div style="overflow-x: auto; border: 1px solid rgba(39, 30, 34, 0.06); border-radius: 12px;">
                            @if(isset($utensilios) && $utensilios->count())
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                                    <thead>
                                        <tr style="background-color: var(--color-bg-app); opacity: 0.8; font-family: var(--font-titles); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px;">
                                            <th style="padding: 12px 16px; text-align: left;">Equipo / Herramienta</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 140px;">Condición</th>
                                            <th style="padding: 12px 16px; text-align: center; width: 150px;">Vida Útil Restante</th>
                                            <th style="padding: 12px 16px; text-align: right; width: 180px;">Costo en Jornada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($utensilios as $m)
                                            <tr style="border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                                                <td style="padding: 16px; color: var(--color-dark); font-weight: 500;">{{ $m->nombre }}</td>
                                                <td style="padding: 16px; text-align: center;">
                                                    @if($m->es_heredado)
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #d1e7dd; color: #0f5132;">Activo Disponible ($0)</span>
                                                    @else
                                                        <span class="text-xs px-2 py-0.5 rounded font-bold" style="background-color: #e2e3e5; color: #383d41;">Adquirido Hoy</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 16px; text-align: center; color: var(--color-dark); opacity: 0.8;">
                                                    {{ $m->vida_util_restante !== null ? $m->vida_util_restante . ' ciclos' : '100 ciclos' }}
                                                </td>
                                                <td class="font-bold" style="padding: 16px; text-align: right; color: var(--color-dark); font-family: var(--font-titles); font-size: 1.05rem;">
                                                    ${{ number_format($m->costo_total, 2) }} MXN
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="p-4 text-sm italic text-muted" style="margin: 0;">Sin utensilios o herramientas indexadas.</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            <!-- SECCIÓN 3: RESULTADOS Y TARIFAS CLAVE DE LA JORNADA -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5" style="margin-top: 5px;">
                
                <!-- KPI 1: Costo Unitario -->
                <div class="relative overflow-hidden rounded-2xl p-5 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 6px solid #18d2e3; box-shadow: 0 4px 16px rgba(0,0,0,0.02); padding-top: 20px; padding-bottom: 20px;">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-dark); opacity: 0.5; font-family: var(--font-titles);">
                                {{ ($oferta->tipo_oferta ?? 'Producto') === 'Servicio' ? 'Costo Operativo Unitario' : 'Costo Unitario Real' }}
                            </span>
                            <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Inversión por unidad</h5>
                        </div>
                        <span style="font-size: 1.85rem; color: #14bdcc; font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                            ${{ number_format($oferta->costo_total ?? 0, 2) }}
                        </span>
                    </div>
                    @if(($cantidadLote ?? 1) > 1)
                        <small class="text-muted block mt-2" style="font-size: 0.75rem;">Lote: {{ $cantidadLote }} unidades</small>
                    @endif
                    <i class="fa-solid fa-calculator absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                </div>

                <!-- KPI 2: Precio al Público -->
                <div class="relative overflow-hidden rounded-2xl p-5 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 6px solid var(--color-success); box-shadow: 0 4px 16px rgba(0,0,0,0.02); padding-top: 20px; padding-bottom: 20px;">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-success); font-family: var(--font-titles);">Precio al Público</span>
                            <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Tarifa Sugerida</h5>
                        </div>
                        <span style="font-size: 1.85rem; color: var(--color-success); font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                            ${{ number_format($oferta->precio_venta ?? 0, 2) }}
                        </span>
                    </div>
                    <i class="fa-solid fa-hand-holding-dollar absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                </div>

                <!-- KPI 3: Margen de Ganancia -->
                <div class="relative overflow-hidden rounded-2xl p-5 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); border-left: 6px solid var(--color-accent); box-shadow: 0 4px 16px rgba(0,0,0,0.02); padding-top: 20px; padding-bottom: 20px;">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wide block mb-1" style="color: var(--color-dark); opacity: 0.5; font-family: var(--font-titles);">Rendimiento</span>
                            <h5 class="font-bold text-sm" style="margin: 0; color: var(--color-dark); font-family: var(--font-body);">Margen Ganancia</h5>
                        </div>
                        <span style="font-size: 1.85rem; color: var(--color-accent); font-weight: 800; font-family: var(--font-titles); line-height: 1;">
                            {{ number_format($oferta->margen_ganancia ?? 0, 2) }}%
                        </span>
                    </div>
                    <i class="fa-solid fa-chart-line absolute" style="right: -10px; bottom: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--color-dark);"></i>
                </div>

            </div>

            <!-- SECCIÓN 4: CIERRE Y BALANCE DE JORNADA (Arreglo financiero para el Día N+1) -->
            <div class="rounded-2xl p-8" style="background-color: #fafbf9; border: 1.5px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6" style="padding-bottom: 12px; border-bottom: 2px solid var(--color-bg-app);">
                    <div>
                        <h4 style="font-size: 1.15rem; color: var(--color-dark); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                            <i class="fa-solid fa-scale-balanced mr-2" style="color: var(--color-accent);"></i> Balance Financiero y Caja del Día {{ $diaSimulacion ?? 1 }}
                        </h4>
                        <small class="text-muted" style="font-size: 0.8rem;">
                            Cálculo de flujo de efectivo y nuevo presupuesto de reinversión para la siguiente jornada.
                        </small>
                    </div>

                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase" style="background-color: #d1e7dd; color: #0f5132;">
                        Proyección de Cierre
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
                    <div class="p-5 bg-white rounded-xl flex flex-col justify-between" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                        <span class="text-xs uppercase font-bold tracking-wider" style="opacity: 0.45; font-family: var(--font-titles);">Capital Inicio Hoy</span>
                        <span class="font-bold text-xl" style="color: var(--color-dark); font-family: var(--font-titles); margin-top: 10px;">
                            ${{ number_format($capitalInicial ?? 0, 2) }}
                        </span>
                    </div>

                    <div class="p-5 bg-white rounded-xl flex flex-col justify-between" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                        <span class="text-xs uppercase font-bold tracking-wider" style="opacity: 0.45; font-family: var(--font-titles);">Compras Insumos Hoy</span>
                        <span class="font-bold text-xl" style="color: #a81c1c; font-family: var(--font-titles); margin-top: 10px;">
                            -${{ number_format($totalInversionMateriales ?? 0, 2) }}
                        </span>
                    </div>

                    <div class="p-5 bg-white rounded-xl flex flex-col justify-between" style="border: 1px solid rgba(39, 30, 34, 0.06);">
                        <span class="text-xs uppercase font-bold tracking-wider" style="opacity: 0.45; font-family: var(--font-titles);">Capital Sobrante en Caja</span>
                        <span class="font-bold text-xl" style="color: #0d828f; font-family: var(--font-titles); margin-top: 10px;">
                            ${{ number_format($capitalSobrante ?? 0, 2) }}
                        </span>
                    </div>

                    <div class="p-5 bg-white rounded-xl flex flex-col justify-between" style="border: 1.5px solid var(--color-accent); background-color: rgba(245, 173, 117, 0.08);">
                        <span class="text-xs uppercase font-bold tracking-wider" style="color: var(--color-accent); font-family: var(--font-titles);">Utilidad Neta de Hoy</span>
                        <span class="font-bold text-xl" style="color: #a85215; font-family: var(--font-titles); margin-top: 10px;">
                            +${{ number_format($utilidadNetaEstimada ?? 0, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Recuadro Destacado: Nuevo Presupuesto para el Día Siguiente -->
                <div class="mt-6 p-5 rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4" 
                     style="background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                    <div>
                        <h5 class="text-sm font-bold uppercase tracking-wider mb-1" style="color: var(--color-accent); font-family: var(--font-titles); margin: 0 0 4px 0;">
                            Nuevo Presupuesto para el Día {{ ($diaSimulacion ?? 1) + 1 }} (Caja Libre + Ganancias):
                        </h5>
                        <p class="text-xs" style="margin: 0; opacity: 0.8; font-family: var(--font-body);">
                            Dinero en mano listo para reinvertir en las compras de la siguiente jornada.
                        </p>
                    </div>

                    <div class="text-right">
                        <span class="text-3xl font-bold" style="color: #4ac6d4; font-family: var(--font-titles);">
                            ${{ number_format($capitalProyectadoSiguienteDia ?? 0, 2) }} <small style="font-size: 1rem; color: var(--color-white);">MXN</small>
                        </span>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 5: HISTORIAL MULTI-DÍA (Evolución de Jornadas Anteriores) -->
            @if(isset($historialDias) && $historialDias->count() > 0)
                <div class="rounded-2xl p-8 bg-white" style="border: 1px solid rgba(39, 30, 34, 0.08); box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                    <div class="flex items-center justify-between mb-4 pb-3" style="border-bottom: 2px solid var(--color-bg-app);">
                        <h4 style="font-size: 1.15rem; color: var(--color-dark); font-family: var(--font-titles); text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                            <i class="fa-solid fa-timeline mr-2" style="color: #4ac6d4;"></i> Historial Acumulado de Jornadas
                        </h4>
                        <div class="text-sm font-bold" style="color: var(--color-accent);">
                            Ganancia Acumulada: ${{ number_format($totalGananciaAcumulada, 2) }} MXN
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                            <thead>
                                <tr style="background-color: var(--color-bg-app); opacity: 0.8; font-family: var(--font-titles); text-transform: uppercase; font-size: 0.75rem;">
                                    <th style="padding: 10px 14px; text-align: left;">Jornada</th>
                                    <th style="padding: 10px 14px; text-align: right;">Capital Inicial</th>
                                    <th style="padding: 10px 14px; text-align: right;">Inversión Compras</th>
                                    <th style="padding: 10px 14px; text-align: center;">Unidades</th>
                                    <th style="padding: 10px 14px; text-align: right;">Ingresos Ventas</th>
                                    <th style="padding: 10px 14px; text-align: right;">Utilidad Neta</th>
                                    <th style="padding: 10px 14px; text-align: right;">Capital Cierre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($historialDias as $hd)
                                    <tr style="border-bottom: 1px solid rgba(39, 30, 34, 0.04);">
                                        <td style="padding: 12px 14px; font-weight: 700; color: var(--color-dark); font-family: var(--font-titles);">Día {{ $hd->numero_dia }}</td>
                                        <td style="padding: 12px 14px; text-align: right;">${{ number_format($hd->capital_inicial, 2) }}</td>
                                        <td style="padding: 12px 14px; text-align: right; color: #a81c1c;">${{ number_format($hd->inversion_materiales, 2) }}</td>
                                        <td style="padding: 12px 14px; text-align: center;">{{ $hd->unidades_vendidas }}</td>
                                        <td style="padding: 12px 14px; text-align: right; font-weight: 600;">${{ number_format($hd->ingresos_ventas, 2) }}</td>
                                        <td style="padding: 12px 14px; text-align: right; font-weight: 700; color: {{ $hd->utilidad_neta >= 0 ? '#0f5132' : '#a81c1c' }};">
                                            {{ $hd->utilidad_neta >= 0 ? '+' : '' }}${{ number_format($hd->utilidad_neta, 2) }}
                                        </td>
                                        <td style="padding: 12px 14px; text-align: right; font-weight: 700; color: #0d828f;">
                                            ${{ number_format($hd->capital_acumulado, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- CONTROL DE ACCIONES INFERIOR -->
            <div style="display: flex; flex-direction: column; sm:flex-direction: row; align-items: center; justify-content: space-between; gap: 15px; width: 100%; background-color: var(--color-bg-app); padding: 24px; border-radius: 16px; margin-top: 15px;">
                
                <!-- Regresar al panel -->
                <a href="{{ route('dashboard') }}" class="text-sm font-bold no-underline rounded-lg text-center btn-custom" 
                   style="color: var(--color-dark); padding: 12px 24px; border: 1.5px solid var(--color-dark); background-color: transparent; min-width: 110px;">
                    Inicio
                </a>
                
                <!-- Botonera derecha -->
                <div class="flex items-center gap-4">
                    <!-- PDF -->
                    <a href="{{ route('resumen.pdf') }}" class="text-sm font-bold no-underline rounded-lg text-center flex items-center gap-2 btn-custom" 
                       style="color: var(--color-dark); padding: 12px 20px; border: 1.5px solid var(--color-dark); background-color: var(--color-white);">
                        <i class="fa-solid fa-file-pdf" style="color: #a81c1c;"></i> Guardar PDF
                    </a>

                    <!-- Avanzar Simulación a la Siguiente Jornada -->
                    <form action="{{ route('simulacion.siguiente-dia') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="text-sm font-bold rounded-lg btn-custom uppercase tracking-wider flex items-center gap-2" 
                                style="background-color: var(--color-accent); color: var(--color-white); padding: 14px 28px; border: none; font-family: var(--font-titles); font-size: 1.1rem; cursor: pointer; box-shadow: 0 4px 12px rgba(245, 173, 117, 0.35);">
                            Pasar al Día {{ ($diaSimulacion ?? 1) + 1 }} ➡
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </main>

</div>
@endsection
