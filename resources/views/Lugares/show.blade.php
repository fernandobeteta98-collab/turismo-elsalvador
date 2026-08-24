<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $lugar['titulo'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <a href="{{ route('lugares.index') }}" class="btn btn-secondary mb-3">← Volver</a>
    
    <div class="card mb-4">
        <div class="card-body">
            <h2>{{ $lugar['titulo'] }}</h2>
            <p><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>
            <p><strong>Categoría:</strong> {{ $lugar['categoria'] }}</p>
            <p><strong>Precio entrada:</strong> ${{ number_format($lugar['precio'], 2) }}</p>
            <p>{{ $lugar['descripcion'] }}</p>
        </div>
    </div>

    <h3>Solicitar más información</h3>
    @if(session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    <form action="{{ route('contacto.enviar') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mensaje</label>
            <textarea name="mensaje" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Enviar Solicitud</button>
    </form>
</body>
</html>