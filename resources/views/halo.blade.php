<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengantar Laravel Blade Template</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Pengantar Laravel Blade Template</h1>
        <p>
            Blade adalah template engine yang disediakan oleh Laravel untuk memudahkan pembuatan tampilan aplikasi web.
            Blade memungkinkan penggunaan sintaks PHP secara sederhana dan mendukung fitur seperti inheritance, komponen, dan layout.
        </p>
        <ul>
            <li>Menggunakan sintaks <code>@</code> untuk direktif Blade seperti dan dll.</li>
            <li>Mendukung layout dan section untuk mengatur tampilan halaman.</li>
            <li>Mudah untuk integrasi dengan data dari controller.</li>
        </ul>
        <p>
            Contoh menampilkan data dengan Blade:
        </p>
        <pre>
            &lt;h1&gt;Halo, {{ $nama }}!&lt;/h1&gt;
            @if($status)
                &lt;p&gt;Status Aktif&lt;/p&gt;
            @else
                &lt;p&gt;Status   Tidak Aktif&lt;/p&gt;
            @endif
        </pre>
        <p>
            Untuk informasi lebih lanjut, kunjungi <a href="https://laravel.com/docs/blade" target="_blank">dokumentasi Blade Laravel</a>.
        </p>
    </div>
</body>
</html>
