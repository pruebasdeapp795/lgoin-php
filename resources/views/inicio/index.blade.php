<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        
        <div class="card shadow-lg p-4 text-center" style="width: 100%; max-width: 400px;">
            
            <h4 class="mb-4 text-success">
                Bienvenido a la plataforma
            </h4>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-grid gap-2">
                <a href="{{ route('login.admin') }}" class="btn btn-success btn-lg">Ingreso Admin</a>
                <a href="{{ route('login.user') }}" class="btn btn-warning btn-lg">Ingreso Usuario</a>
                <a href="{{ route('inspecciones.index') }}" class="btn btn-outline-primary btn-lg mt-2">Ver Inspecciones</a>
            </div>

        </div>

    </div>
</body>

</html>