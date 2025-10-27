@php
    $logoUrl = 'https://i.imgur.com/KEgrcNn.png'; // Asegúrate de que esta URL esté activa
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña - Auditoría & Asesoría Bracamonte</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: 'Segoe UI', sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f5; padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding: 30px 0 10px;">
                            <img src="https://i.imgur.com/KEgrcNn.png" alt="Sublimax" width="120" style="margin-bottom: 10px;">
                        </td>
                    </tr>
                    <!-- Título y mensaje -->
                    <tr>
                        <td style="padding: 0 40px;">
                            <h2 style="color: #333; font-size: 22px; margin-bottom: 10px; text-align: center;">Recuperar contraseña</h2>
                            <p style="font-size: 15px; color: #555; text-align: center;">
                                Hola, has solicitado recuperar tu contraseña.<br>
                                Por favor, haz clic en el siguiente botón para establecer una nueva contraseña.<br>
                                Este enlace será válido por <strong>{{ $minutos }} minutos</strong>.
                            </p>
                            <!-- Botón -->
                            <div style="text-align: center; margin: 25px 0;">
                                <a href="{{ $enlace }}" style="background-color:#3B82F6; color:#ffffff; padding:12px 25px; text-decoration:none; border-radius:6px; font-weight:bold; display:inline-block;">
                                    Restablecer contraseña
                                </a>
                            </div>
                            <p style="font-size: 13px; color: #888; text-align: center;">
                                Si tú no solicitaste este cambio, puedes ignorar este mensaje.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 20px 40px 30px;">
                            <hr style="border: none; border-top: 1px solid #eee;">
                            <p style="font-size: 12px; color: #aaa; text-align: center;">
                                © {{ date('Y') }} UNAH. Todos los derechos reservados.<br>
                                <a href="https://sublimaxhn.com" style="color: #999; text-decoration: none;">sublimaxhn.com</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
