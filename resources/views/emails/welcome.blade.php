<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4F46E5;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 5px 5px;
        }
        .info-box {
            background-color: white;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #4F46E5;
            border-radius: 5px;
        }
        .info-row {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #4F46E5;
            display: inline-block;
            width: 150px;
        }
        .value {
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4F46E5;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Selamat Datang!</h1>
    </div>
    
    <div class="content">
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        
        <p>Terima kasih telah mendaftar di aplikasi kami! Kami sangat senang Anda bergabung dengan kami.</p>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #4F46E5;">📋 Informasi Akun Anda:</h3>
            
            <div class="info-row">
                <span class="label">Nama Lengkap:</span>
                <span class="value">{{ $user->name }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span>
                <span class="value">{{ $user->email }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Tanggal Daftar:</span>
                <span class="value">{{ $user->created_at->format('d F Y, H:i') }} WIB</span>
            </div>
            
            <div class="info-row">
                <span class="label">User ID:</span>
                <span class="value">#{{ $user->id }}</span>
            </div>
        </div>
        
        <p>Akun Anda telah berhasil dibuat dan siap digunakan. Anda sekarang dapat:</p>
        
        <ul>
            <li>✅ Mengakses dashboard aplikasi</li>
            <li>✅ Mengelola profil Anda</li>
            <li>✅ Menggunakan semua fitur yang tersedia</li>
        </ul>
        
        <center>
            <a href="{{ url('/dashboard') }}" class="button">Masuk ke Dashboard</a>
        </center>
        
        <p style="margin-top: 30px;">Jika Anda memiliki pertanyaan atau membutuhkan bantuan, jangan ragu untuk menghubungi kami.</p>
        
        <p>Salam hangat,<br>
        <strong>Tim Aplikasi Kami</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
        <p>&copy; {{ date('Y') }} Aplikasi Kami. All rights reserved.</p>
    </div>
</body>
</html>
