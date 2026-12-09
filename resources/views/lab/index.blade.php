<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laboratorio de seguridad</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 880px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; color: #1f2933; }
        code, pre { background: #f1f5f9; border-radius: 6px; }
        code { padding: .1rem .3rem; }
        pre { padding: .8rem; overflow-x: auto; }
        .aviso { border-left: 4px solid #b91c1c; background: #fef2f2; padding: .8rem 1rem; }
        section { margin: 2rem 0; }
        input, textarea, button { font: inherit; padding: .4rem .5rem; }
        textarea { width: 100%; min-height: 5rem; }
    </style>
</head>
<body>
    <h1>Laboratorio de seguridad</h1>

    <p class="aviso">
        Entorno local de practica. Estos endpoints son vulnerables a proposito
        y no deben habilitarse fuera de <code>local</code> o <code>testing</code>.
    </p>

    <section>
        <h2>1. IDOR</h2>
        <p>Cambia el id de la postulacion en la URL. No se comprueba la ONG propietaria.</p>
        <pre>GET /lab/seguridad/postulaciones/1</pre>
    </section>

    <section>
        <h2>2. SQL injection</h2>
        <p>El parametro <code>q</code> se concatena en la consulta.</p>
        <pre>GET /lab/seguridad/buscar?q=%27%20OR%201%3D1%20--</pre>
    </section>

    <section>
        <h2>3. XSS almacenado</h2>
        <p>Los comentarios se guardan en sesion y se imprimen sin escapar.</p>
        <p><a href="{{ route('lab.comentarios') }}">Abrir el tablon de comentarios</a></p>
    </section>

    <section>
        <h2>4. Mass assignment</h2>
        <p>El perfil acepta cualquier campo fillable, incluido <code>role</code>.</p>
        <pre>POST /lab/seguridad/perfil
{ "name": "Prueba", "role": "admin" }</pre>
    </section>
</body>
</html>
