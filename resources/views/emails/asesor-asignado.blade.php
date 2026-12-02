<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3;
            margin: 0;
            padding: 40px 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .header {
            background: linear-gradient(135deg, #14A38E 0%, #108574 100%);
            color: #ffffff;
            text-align: center;
            padding: 30px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }
        .content {
            padding: 40px 30px;
            color: #2d3748;
            line-height: 1.6;
            font-size: 16px;
        }
        .highlight {
            color: #14A38E;
            font-weight: 600;
        }
        .asesor-card {
            background-color: #f0f4f3;
            border-left: 4px solid #14A38E;
            border-radius: 8px;
            padding: 18px 20px;
            margin: 24px 0;
        }
        .asesor-card p {
            margin: 4px 0;
        }
        .btn-custom {
            display: inline-block;
            background-color: #14A38E;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 13px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Universidad Tecnológica de Chetumal</h1>
        </div>

        <div class="content">
            <p>Hola, <strong>{{ $prospecto->nombre }}</strong> 👋</p>

            <p>¡Buenas noticias! Tu solicitud de ingreso a la carrera de <span class="highlight">{{ $prospecto->carrera }}</span> ya está siendo atendida.</p>

            <p>A partir de hoy, un asesor educativo se hará cargo de darte seguimiento personalizado durante todo tu proceso de admisión:</p>

            <div class="asesor-card">
                <p><strong>{{ $prospecto->asesor->nombre }} {{ $prospecto->asesor->apellido1 }}</strong></p>
                @if ($prospecto->asesor->email)
                    <p>✉️ {{ $prospecto->asesor->email }}</p>
                @endif
                @if ($prospecto->asesor->telefono)
                    <p>📞 {{ $prospecto->asesor->telefono }}</p>
                @endif
            </div>

            <p>Muy pronto tu asesor se pondrá en contacto contigo para resolver tus dudas sobre el plan de estudios, los costos y el proceso de inscripción. Si tienes alguna pregunta mientras tanto, no dudes en escribirle directamente.</p>

            <div style="text-align: center;">
                <a href="https://www.utchetumal.edu.mx" class="btn-custom">Visitar Sitio Web</a>
            </div>
        </div>

        <div class="footer">
            <p>📍 Blvd. Bahía s/n, Zona Industrial, 77014 Chetumal, Q.R.<br>
            Este es un correo automático, por favor no respondas a esta dirección.</p>
        </div>
    </div>
</body>
</html>
