<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion - Gym</title>
    <!-- cdn bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <!-- Estilos personalizados -->
      <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
      
</head>
<body>

    <header class="bg-primary text-white py-3 text-center">
        <h1>Gestion GYM</h1>
      
        <div class="enlaces">
            <a href="/clientes">Clientes</a>
            <a href="/planes">Planes</a>
        </div>
    </header>

    <div class="container" style="min-height: 75vh;">
            @yield('content')
        </div>

    <footer>
        <div class="container">
            <p class="text-center mt-4">© 2026 Gestion de GYM. All rights reserved.</p>
    </footer>
    

<!-- Script bootstrap -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>