<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - CRM Nexxus</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 20px 0 30px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; border: 1px solid #cccccc; background-color: #ffffff;">
                    <!-- Cabecera -->
                    <tr>
                        <td align="center" bgcolor="#003d7c" style="padding: 40px 0 30px 0; color: #ffffff; font-size: 28px; font-weight: bold;">
                            <img src="https://www.utchetumal.edu.mx/images/logo-utch.png" alt="UTCH Logo" width="120" style="display: block; margin-bottom: 10px;" />
                            CRM NEXXUS
                        </td>
                    </tr>
                    <!-- Cuerpo -->
                    <tr>
                        <td bgcolor="#ffffff" style="padding: 40px 30px 40px 30px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="color: #333333; font-family: Arial, sans-serif; font-size: 20px;">
                                        <b>Hola, {{ $name }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px 0 10px 0; color: #555555; font-family: Arial, sans-serif; font-size: 16px; line-height: 24px;">
                                        Has recibido este correo porque solicitaste restablecer la contraseña de tu cuenta en el sistema <strong>CRM Nexxus</strong> de la Universidad Tecnológica de Chetumal.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding: 30px 0 30px 0;">
                                        <!-- Botón -->
                                        <a href="{{ $url }}" style="background-color: #00b050; color: #ffffff; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                                            Restablecer Contraseña
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0; color: #555555; font-family: Arial, sans-serif; font-size: 14px; line-height: 20px;">
                                        <strong>Token de seguridad:</strong> <code style="background: #f4f4f4; padding: 5px; border-radius: 3px;">{{ $token }}</code>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0 30px 0; color: #e74c3c; font-family: Arial, sans-serif; font-size: 14px; font-style: italic;">
                                        Este enlace de restablecimiento expirará en 5 minutos por motivos de seguridad.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-top: 1px solid #eeeeee; padding-top: 20px; color: #888888; font-family: Arial, sans-serif; font-size: 12px;">
                                        Si no realizaste esta solicitud, puedes ignorar este correo de forma segura.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Pie de página -->
                    <tr>
                        <td bgcolor="#f8f9fa" style="padding: 30px 30px 30px 30px; border-top: 1px solid #dddddd;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="color: #999999; font-family: Arial, sans-serif; font-size: 12px; text-align: center;">
                                        &copy; {{ date('Y') }} Universidad Tecnológica de Chetumal<br>
                                        Proyecto CRM Nexxus | Soporte Técnico
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>