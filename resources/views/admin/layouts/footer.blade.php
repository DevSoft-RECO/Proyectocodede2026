<footer class="footer-custom mt-5 py-4">
    <div class="container">
      <div class="row text-center text-md-start align-items-center">
        
        <div class="col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-center justify-content-md-start gap-3">
          <img src="{{ asset('assets/images/logos/escudo.png') }}" alt="Logo" class="footer-logo shadow-sm">
          <span class="footer-copy">
            &copy; <script>document.write(new Date().getFullYear())</script> <strong>ObrasX</strong>
          </span>
        </div>
        
        <div class="col-md-4 mb-3 mb-md-0 text-muted fw-medium">
          Diseñado para <span class="text-warning">Gobernación</span>, <span class="text-info">CODEDEH</span> y <span class="text-success">SEGEPLAN</span>
        </div>
        
        <div class="col-md-4">
          <span class="text-muted">Desarrollado por</span> 
          <a href="https://www.facebook.com/people/SOS-Rescate-Informatico/61559349584184/" target="_blank" class="footer-link">
            Ronald Cardona
          </a>
        </div>
        
      </div>
    </div>
  </footer>
  
  

  <style>.footer-custom {
    background-color: #121417;
    color: #e0e0e0;
    border-top: 3px solid #4e73df;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .footer-logo {
    width: 45px;
    height: auto;
    border-radius: 6px;
    transition: transform 0.3s ease;
  }
  
  .footer-logo:hover {
    transform: scale(1.05);
  }
  
  .footer-copy {
    font-size: 15px;
    font-weight: 500;
    color: #d4d4d4;
  }
  
  .footer-link {
    color: #ffffff;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease, text-decoration 0.3s ease;
  }
  
  .footer-link:hover {
    color: #4e73df;
    text-decoration: underline;
  }
  
  </style>