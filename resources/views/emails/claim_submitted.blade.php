<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klaim Garansi Diterima</title>
    <style>
        /* Ini hanya untuk preview di browser, semua style penting ada di dalam body (inline) */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f2f4f6; font-family: Helvetica, Arial, sans-serif;">
    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color: #f2f4f6;">
        <tr>
            <td align="center">
                <table width="600" border="0" cellpadding="0" cellspacing="0" style="width: 100%; max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    
                    <tr>
                        <td align="center" style="padding: 25px 20px;">
                            <img src="https://drartex.id/wp-content/uploads/2024/05/image_2024-05-27_154330103.png" alt="Dr. Artex Logo" style="width: 160px; max-width: 100%;">
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <img src="https://drartex.id/wp-content/uploads/2024/05/WindowFilm.png" alt="Dr. Artex Window Film" style="width: 100%; max-width: 100%; height: auto; display: block;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 30px 40px 40px 40px; text-align: center;">
                            <h1 style="margin-top: 0; margin-bottom: 15px; font-size: 24px; font-weight: 600; color: #1a202c;">
                                Klaim Garansi Diterima
                            </h1>
                            <p style="margin-top: 0; margin-bottom: 25px; font-size: 16px; line-height: 1.6; color: #4a5568;">
                                Halo {{ $claim->nama }}, terima kasih telah menjadi bagian dari keluarga Dr. Artex. Kami telah menerima pengajuan klaim garansi Anda dan saat ini sedang dalam proses peninjauan.
                            </p>
                            
                            <div style="margin-bottom: 30px;">
                                <p style="margin: 0; font-size: 14px; color: #718096;">Kode Garansi Anda:</p>
                                <p style="margin: 5px 0 0 0; font-size: 28px; font-weight: bold; color: #1a202c; letter-spacing: 2px; padding: 10px; border: 1px dashed #cbd5e0; border-radius: 5px; background-color: #f7fafc; display: inline-block;">
                                    {{ $claim->code }}
                                </p>
                            </div>

                            <a href="https://warranty.drartex.id" target="_blank" style="background-color: #000000; color: #ffffff; padding: 14px 28px; font-size: 16px; font-weight: bold; text-decoration: none; border-radius: 5px; display: inline-block;">
                                Cek Status Garansi
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="background-color: #000000; padding: 25px 20px;">
                            <img src="https://drartex.id/wp-content/uploads/2024/05/drartex-logo.png" alt="Dr. Artex Logo" style="width: 140px; max-width: 100%; margin-bottom: 10px;">
                            <p style="margin: 0; font-size: 13px; color: #a0aec0;">
                                Dr. Artex Window Films & PPFs
                            </p>
                            <p style="margin: 5px 0 0 0; font-size: 13px;">
                                <a href="https://drartex.id/films-home/" target="_blank" style="color: #ffffff; text-decoration: underline;">
                                    drartex.id
                                </a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>