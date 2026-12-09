<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecimiento de Contraseña</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f4f6f9; padding: 40px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);">
                    <!-- Cabecera Institucional -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); padding: 30px 20px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 0.5px;">Museo Virtual</h1>
                            <p style="color: #e9ecef; margin: 5px 0 0 0; font-size: 13px;">Sistema de Gestión Administrativa</p>
                        </td>
                    </tr>
                    <!-- Contenido Principal -->
                    <tr>
                        <td style="padding: 40px 30px; color: #333333;">
                            <h2 style="font-size: 20px; color: #212529; margin-top: 0; margin-bottom: 20px;">Solicitud de Recuperación de Cuenta</h2>
                            <p style="font-size: 15px; line-height: 1.6; color: #555555; margin-bottom: 20px;">
                                Hola,
                            </p>
                            <p style="font-size: 15px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                                Has solicitado restablecer tus credenciales de acceso al sistema administrativo del Museo Virtual. Para continuar de forma segura, haz clic en el siguiente botón:
                            </p>

                            <!-- Alerta de Vigencia Estricta -->
                            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 15px; margin-bottom: 30px; border-radius: 4px;">
                                <p style="font-size: 13px; color: #856404; margin: 0; font-weight: 600;">
                                    ⏱️ Nota importante: Este enlace cuenta con una vigencia estricta menor a 3 minutos.
                                </p>
                            </div>

                            <!-- Botón de Acción -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <a href="{{ url('password/reset/' . $token) }}" target="_blank" style="background-color: #0d6efd; color: #ffffff; padding: 14px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px; display: inline-block; box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);">Restablecer Contraseña</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 13px; line-height: 1.5; color: #777777; margin-bottom: 10px;">
                                Si el botón no funciona, copia y pega el siguiente enlace en tu navegador web:
                            </p>
                            <p style="font-size: 11px; word-break: break-all; color: #0d6efd; background-color: #f8f9fa; padding: 10px; border-radius: 6px; border: 1px solid #e9ecef; margin-bottom: 30px;">
                                {{ url('password/reset/' . $token) }}
                            </p>

                            <p style="font-size: 13px; line-height: 1.5; color: #777777; margin: 0;">
                                Si tú no solicitaste este cambio, puedes ignorar este mensaje de forma segura; tu cuenta permanecerá protegida.
                            </p>
                        </td>
                    </tr>
                    <!-- Pie de Página -->
                    <tr>
                        <td align="center" style="background-color: #f8f9fa; padding: 20px; border-top: 1px solid #e9ecef;">
                            <p style="font-size: 12px; color: #adb5bd; margin: 0;">
                                Museo Virtual &copy; 2026 — Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>