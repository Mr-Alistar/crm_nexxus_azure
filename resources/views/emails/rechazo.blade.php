<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 8px; }
        .header { background: #e53e3e; color: white; padding: 15px; text-align: center; border-radius: 8px 8px 0 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Universidad Tecnológica de Chetumal</h2>
        </div>
        <p>Hola, <strong>{{ $prospecto->nombre }}</strong>.</p>
        <p>Te agradecemos mucho tu interés en la carrera de {{ $prospecto->carrera }} en nuestra institución.</p>
        <p>En esta ocasión, te informamos que tu solicitud no continuará en el proceso actual. Sin embargo, te invitamos a estar pendiente de futuras convocatorias en nuestro sitio web oficial.</p>
        <p>Te deseamos mucho éxito en tus proyectos académicos.</p>
        <p><br>Atentamente,<br>Departamento de Admisiones UT Chetumal</p>
    </div>
</body>
</html>