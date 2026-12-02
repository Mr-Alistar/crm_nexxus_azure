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
            
            <p>Nos emociona mucho saber que estás interesado en formar parte de la familia UT Chetumal, especialmente en la carrera de <span class="highlight">{{ $prospecto->carrera }}</span>.</p>
            
            <p>Sabemos que estás por concluir o ya concluiste tu etapa en <strong>{{ $prospecto->preparatoria }}</strong>, y queremos ayudarte a dar el siguiente gran paso en tu formación profesional.</p>
            
            <p><strong>¿Qué sigue ahora?</strong><br>
            Nuestro equipo de admisiones ya tiene tus datos. Muy pronto, un asesor educativo te contactará vía WhatsApp para platicar contigo, resolver tus dudas sobre el plan de estudios, los costos y el proceso de inscripción.</p>
            
            <p>Si quieres adelantarte y conocer más sobre nosotros, te invitamos a visitar nuestro sitio web oficial:</p>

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