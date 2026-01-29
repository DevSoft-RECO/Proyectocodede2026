@extends('admin.layouts.app')


@section('content')


<div class="row">
  <div class="col-md-12 col-lg-12">
     <div class="row row-cols-1">
        <div class="overflow-hidden d-slider1 ">


           <ul class="p-0 m-0 mb-2 swiper-wrapper list-inline">
            @foreach($fondosConConteo as $index => $fondo)
                <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="{{ 700 + ($index * 100) }}">
                    <div class="card-body">
                        <div class="progress-widget">
                            <div id="circle-progress-0{{ $index+1 }}" 
                                class="text-center circle-progress-01 circle-progress 
                                {{ $index % 2 == 0 ? 'circle-progress-primary' : 'circle-progress-info' }}" 
                                data-min-value="0" 
                                data-max-value="100" 
                                data-value="{{ $fondo['total'] > 0 ? min(100, $fondo['total'] * 10) : 0 }}" 
                                data-type="percent">
                                <svg class="card-slie-arrow icon-24" width="24"  viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                                </svg>
                            </div>
                            <div class="progress-detail">
                                <p class="mb-2">{{ $fondo['nombre'] }}</p>
                                <h4 class="counter">{{ $fondo['total'] }}</h4>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
            {{-- ... el cierre del @endforeach está arriba ... --}}

            {{-- NUEVA TARJETA: PROYECTOS CULMINADOS --}}
            <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="{{ 700 + (count($fondosConConteo) * 100) }}">
                <div class="card-body">
                    <div class="progress-widget">
                        <div id="circle-progress-culminados"
                            class="text-center circle-progress-01 circle-progress circle-progress-success"
                            data-min-value="0"
                            data-max-value="100"
                            data-value="100" 
                            data-type="percent">
                            {{-- Icono de Check/Verificado --}}
                            <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M9,20.42L2.79,14.21L5.62,11.38L9,14.77L18.88,4.88L21.71,7.71L9,20.42Z" />
                            </svg>
                        </div>
                        <div class="progress-detail">
                            <p class="mb-2">Culminados</p>
                            <h4 class="counter">{{ $totalCulminados }}</h4>
                        </div>
                    </div>
                </div>
            </li>

            {{-- TARJETA ORIGINAL: TOTAL PROYECTOS (Solo ajustamos el delay para que salga después) --}}

                 {{-- ... aquí sigue tu código original del total ... --}}
        
            {{-- Tarjeta para el total --}}
            <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="{{ 800 + (count($fondosConConteo) * 100) }}">
                <div class="card-body">
                    <div class="progress-widget">
                        <div id="circle-progress-total"
                            class="text-center circle-progress-01 circle-progress circle-progress-primary"
                            data-min-value="0"
                            data-max-value="100"
                            data-value="{{ min(100, $totalProyectos * 10) }}"
                            data-type="percent">
                            <svg class="card-slie-arrow icon-24" width="24"  viewBox="0 0 24 24">
                                <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                            </svg>
                        </div>
                        <div class="progress-detail">
                            <p class="mb-2">Total Proyectos</p>
                            <h4 class="counter">{{ $totalProyectos }}</h4>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        
           <div class="swiper-button swiper-button-next"></div>
           <div class="swiper-button swiper-button-prev"></div>
        </div>
     </div>
  </div>
</div>

<div class="row">
    

      
        <!-- Tabla más pequeña: con grafica de Municipios -->
        <div class="col-lg-4 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Municipios con más proyectos</h4>
              <div class="mt-4">
                <canvas id="graficaMunicipios"></canvas>
              </div>
            </div>
          </div>
        </div>
   
        <!-- Tabla más ancha: Proyectos con más avance -->
        <div class="col-lg-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Proyectos con Mayor Avance</h4>
              <p class="card-description">Listado de proyectos más avanzados y sus fondos</p>
              <div class="mt-4">
                <h5 class="text-center">Top 10 Proyectos con Mayor Avance</h5>
                <canvas id="graficaTopProyectos"></canvas>
              </div>

            </div>
          </div>
        </div>
 

        {{-- tabla 3 --}}
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="card-title">Actividad Reciente en Tiempo Real</h4>
                    <p class="card-description">Estado de avance de los últimos 10 expedientes modificados.</p>
                </div>
                <span class="badge badge-outline-primary">Ordenado por: Última actualización</span>
            </div>

            <div style="height: 350px;"> <canvas id="graficaRecientes"></canvas>
            </div>
        </div>
    </div>
</div>
      

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ==========================================
    // 1. PREPARACIÓN DE DATOS (PHP a JS)
    // ==========================================

    /* Transformamos la colección de Eloquent a un Array JS 
       calculando el progreso aquí mismo para no cargar el controlador.
    */
    @php
        $datosRecientes = $proyectos->map(function($p) {
            $totalEtapas = 19;
            $completas = $p->etapas->where('estado_id', 3)->count();
            $progreso = round(($completas / $totalEtapas) * 100);
            
            return [
                'expediente' => $p->numero_expediente,
                'titulo' => $p->titulo, // Para el tooltip
                'progreso' => $progreso,
                'fecha' => $p->updated_at ? $p->updated_at->diffForHumans() : 'N/A', // Ej: "hace 2 horas"
                'color' => $progreso < 30 ? '#dc3545' : ($progreso < 70 ? '#ffc107' : '#28a745') // Rojo, Amarillo, Verde
            ];
        });
    @endphp

    const dataRecientes = @json($datosRecientes);

    // ==========================================
    // 2. CONFIGURACIÓN DE GRÁFICAS
    // ==========================================

    // --- GRÁFICA 1: RECIENTES (LA NUEVA) ---
    const ctxRecientes = document.getElementById('graficaRecientes').getContext('2d');
    
    new Chart(ctxRecientes, {
        type: 'bar', // Barras verticales
        data: {
            labels: dataRecientes.map(d => 'Exp. ' + d.expediente), // Eje X: Número de expediente
            datasets: [{
                label: 'Avance (%)',
                data: dataRecientes.map(d => d.progreso),
                backgroundColor: dataRecientes.map(d => d.color),
                borderRadius: 5, // Bordes redondeados modernos
                barPercentage: 0.6, // Grosor de la barra
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }, // Ocultamos leyenda porque los colores explican por sí solos
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    callbacks: {
                        title: function(context) {
                            // Muestra el título completo del proyecto al pasar el mouse
                            return dataRecientes[context[0].dataIndex].titulo;
                        },
                        label: function(context) {
                            let item = dataRecientes[context.dataIndex];
                            return ` Avance: ${item.progreso}% | Modificado: ${item.fecha}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: '#f0f0f0' }, // Líneas guía sutiles
                    title: { display: true, text: 'Porcentaje completado' }
                },
                x: {
                    grid: { display: false } // Limpieza visual
                }
            }
        }
    });


    // --- GRÁFICA 2: TOP PROYECTOS (HORIZONTALES) ---
    const proyectosTop = @json($proyectosConAvance->pluck('numero_expediente'));
    const avancesTop = @json($proyectosConAvance->pluck('progreso'));
    const titulosTop = @json($proyectosConAvance->pluck('titulo')); // Necesario para tooltip

    const ctxTopProyectos = document.getElementById('graficaTopProyectos').getContext('2d');

    new Chart(ctxTopProyectos, {
        type: 'bar',
        data: {
            labels: proyectosTop, // Usamos expediente que es más corto
            datasets: [{
                label: 'Porcentaje de avance',
                data: avancesTop,
                backgroundColor: avancesTop.map(p => p < 30 ? '#dc3545' : (p < 70 ? '#ffc107' : '#28a745')),
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: function(context) {
                             return titulosTop[context[0].dataIndex];
                        },
                        label: function(context) {
                            return context.raw + '% Completado';
                        }
                    }
                }
            },
            scales: {
                x: { min: 0, max: 100 }
            }
        }
    });

    // --- GRÁFICA 3: MUNICIPIOS (PASTEL) ---
    const municipios = @json($municipiosConProyectos->pluck('municipio.nombre'));
    const totales = @json($municipiosConProyectos->pluck('total'));

    const ctxMunicipios = document.getElementById('graficaMunicipios').getContext('2d');

    new Chart(ctxMunicipios, {
        type: 'doughnut', // Cambié a 'doughnut' (dona) que se ve más moderno que 'pie'
        data: {
            labels: municipios,
            datasets: [{
                data: totales,
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
                ],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            cutout: '70%', // Hace el agujero de la dona más grande
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
</script>



</div>

@endsection



<style>
  .progress-elegante {
  height: 22px;
  background-color: #f1f1f1;
  border-radius: 30px;
  overflow: hidden;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
}

.progress-elegante .progress-bar {
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.85rem;
  color: #fff;
  border-radius: 30px;
  transition: width 0.6s ease;
}

</style>


