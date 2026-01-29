

<!doctype html>
<html lang="es" dir="ltr">
  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <title>Proyectos</title>

<!-- Favicon -->
<link rel="shortcut icon" href="{{ asset('assets/images/logos/escudo.png') }}" />

<!-- Library / Plugin Css Build -->
<link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}" />

<!-- Hope UI Design System Css -->
<link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}" />

<!-- Custom Css -->
<link rel="stylesheet" href="{{ asset('assets/css/custom.min.css?v=2.0.0') }}" />

<!-- Dark Css -->
<link rel="stylesheet" href="{{ asset('assets/css/dark.min.css') }}" />

<!-- Customizer Css -->
<link rel="stylesheet" href="{{ asset('assets/css/customizer.min.css') }}" />

<!-- Personalizado -->
<link rel="stylesheet" href="{{ asset('assets/css/perzonalizado/login.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/perzonalizado/tema.css') }}" />

<!-- Select2 CSS para habilitar buscador-->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@stack('styles')  {{-- Aquí se inyectarán los estilos desde las vistas --}}


<!-- RTL Css -->
{{-- <link rel="stylesheet" href="{{ asset('assets/css/rtl.min.css') }}" /> --}}

      
      
  </head>
  <body class="  ">
    <!-- loader Start -->

      <div id="loading">
      <div class="loader"></div>
    </div>
      
    

     {{-- <div id="loading">
      <div class="loader simple-loader">
          <div class="loader-body"></div>
      </div>    </div>  --}}
    {{-- <div id="loading" class="loader">
        <div class="preloader">
          <img src="{{ asset('assets/images/logos/introred.gif') }}" alt="Cargando...">
        </div>
      </div> 
       --}}
     
    
    <!-- loader END -->
    @include('admin.layouts.sidebar')
  
    <main class="main-content">
      <div class="position-relative iq-banner">
     
        <!--Nav Start-->
        @include('admin.layouts.navbar')
        <!-- Nav Header Component Start -->
        @include('admin.layouts.header')
          <!-- Nav Header Component End -->
        <!--Nav End-->
      </div>
      <div class="conatiner-fluid content-inner mt-5 py-0">

        @yield('content')
        
      </div>

      <!-- Footer Section Start -->
      @include('admin.layouts.footer')
      <!-- Footer Section End -->    
    
    </main>
      @include('admin.layouts.settings')

 <!-- Library Bundle Script -->
<script src="{{ asset('assets/js/core/libs.min.js') }}"></script>

<!-- External Library Bundle Script -->
<script src="{{ asset('assets/js/core/external.min.js') }}"></script>

<!-- Widgetchart Script -->
{{-- <script src="{{ asset('assets/js/charts/widgetcharts.js') }}"></script> --}}

<!-- mapchart Script -->
{{-- <script src="{{ asset('assets/js/charts/vectore-chart.js') }}"></script> --}}
<script src="{{ asset('assets/js/charts/dashboard.js') }}"></script>

<!-- fslightbox Script -->
{{-- <script src="{{ asset('assets/js/plugins/fslightbox.js') }}"></script> --}}

<!-- Settings Script -->
<script src="{{ asset('assets/js/plugins/setting.js') }}"></script>

<!-- Slider-tab Script -->
{{-- <script src="{{ asset('assets/js/plugins/slider-tabs.js') }}"></script> --}}

<!-- Form Wizard Script -->
{{-- <script src="{{ asset('assets/js/plugins/form-wizard.js') }}"></script> --}}

<!-- AOS Animation Plugin-->
{{-- <script src="{{ asset('assets/vendor/aos/dist/aos.js') }}"></script> --}}

<!-- App Script -->
<script src="{{ asset('assets/js/hope-ui.js') }}" defer></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>
    $(document).ready(function() {
        $('#municipio_id').select2({
            placeholder: 'Seleccione un municipio',
            allowClear: true
        });
    });
</script>

@stack('scripts')
    
  </body>
</html>