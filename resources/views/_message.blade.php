@if(!empty(session('success')))
    <div class="alert alert-success" role ="alert">
    {{session('success')}}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>¡Error!</strong> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<script>
    // Oculta la alerta después de 5 segundos
    setTimeout(function() {
        $(".alert").fadeOut("slow");
    }, 5000);
</script>

<!-- @if(!empty(session('error')))
    <div class="alert alert-danger" role ="alert">
    {{session('error')}}
    </div>
@endif -->
