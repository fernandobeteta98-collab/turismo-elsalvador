<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Turismo en El Salvador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1 class="mb-4 text-center">Lugares Turísticos de El Salvador</h1>
    <div class="row">
        @foreach($lugares as $l)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $l['titulo'] }}</h5>
                    <p class="card-text"><strong>Departamento:</strong> {{ $l['departamento'] }}</p>
                    <p class="card-text"><strong>Categoría:</strong> {{ $l['categoria'] }}</p>
                    <a href="{{ route('lugares.show', $l['id']) }}" class="btn btn-primary">Ver detalle</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>