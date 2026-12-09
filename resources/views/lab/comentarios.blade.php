<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comentarios del laboratorio</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        article { border-bottom: 1px solid #e2e8f0; padding: .8rem 0; }
        .aviso { border-left: 4px solid #b91c1c; background: #fef2f2; padding: .8rem 1rem; }
        textarea { width: 100%; min-height: 5rem; font: inherit; }
        button { font: inherit; padding: .4rem .8rem; }
    </style>
</head>
<body>
    <h1>Comentarios</h1>

    <p class="aviso">La version vulnerable imprime el comentario sin escapar.</p>

    @foreach ($comentarios as $comentario)
        <article>
            <strong>{{ $comentario['autor'] }}</strong>
            <p>{{ $comentario['texto'] }}</p>
        </article>
    @endforeach

    <form method="POST" action="{{ route('lab.comentarios.store') }}">
        @csrf
        <label for="texto">Nuevo comentario</label>
        <textarea id="texto" name="texto" required></textarea>
        <button type="submit">Publicar</button>
    </form>

    <p><a href="{{ route('lab.index') }}">Volver al laboratorio</a></p>
</body>
</html>
