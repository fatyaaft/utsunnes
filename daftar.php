<html>
<head>
    <title>::Data Registrasi::</title>
    <style type="text/css">
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-size: cover;
            background-image: url("https://cdn.arstechnica.net/wp-content/uploads/2023/06/bliss-update-1440x960.jpg");
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container{
            background-color: white;
            border: 3px solid grey;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
        }
        h1{
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .success-message{
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td{
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th{
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
            width: 30%;
        }
        /* Penyesuaian kecil agar kolom 'No' tidak terlalu lebar */
        th:first-child, td:first-child {
            width: 15%;
            text-align: center;
        }
        td{
            color: #666;
        }
        .back-button{
            text-align: center;
            margin-top: 20px;
        }
        .back-button a{
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .back-button a:hover{
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Registrasi User</h1>
        
        <?php if (isset($_POST['submit'])): ?>
            
            <?php
            // --- AWAL BLOK TAMBAHAN PHP ---

            // (Req 1 & 2) Ambil semua data dari POST
            $nama_depan = $_POST['nama_depan'] ?? '';
            $nama_belakang = $_POST['nama_belakang'] ?? '';
            $asal_kota = $_POST['asal_kota'] ?? '';
            $umur = (int)($_POST['umur'] ?? 0); // (Req 1) Ambil umur sebagai integer (numeric)
            
            $nama_lengkap = $nama_depan . " " . $nama_belakang; // (Req 2) Gabungkan nama
            ?>

            <?php 
            // (Req 5) Validasi umur minimal 10
            if ($umur < 10): 
            ?>
                <div class="success-message" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;">
                    Registrasi Gagal! Umur minimal adalah 10 tahun.
                </div>

            <?php else: ?>

                <div class="success-message">
                    Registrasi Berhasil!
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Umur</th>
                            <th>Asal Kota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // (Req 2, 3, 4) Logic Loop
                        
                        $row_count = 0; // Menghitung jumlah baris yang sudah dicetak
                        $nomor = 1;     // Nomor yang akan ditampilkan (mulai dari 1)

                        // (Req 2) Loop akan berjalan sampai jumlah baris ($row_count) sama dengan $umur
                        while ($row_count < $umur) { 
                            
                            // (Req 3) Cek apakah $nomor adalah ganjil
                            // (Req 4) Cek apakah $nomor BUKAN 7 dan BUKAN 13
                            if ($nomor % 2 != 0 && $nomor != 7 && $nomor != 13) {
                                
                                // Jika semua syarat terpenuhi, cetak baris tabel
                                echo '<tr>';
                                echo '<td>' . $nomor . '</td>';
                                // Gunakan htmlspecialchars untuk keamanan jika nama mengandung karakter khusus
                                echo '<td>' . htmlspecialchars($nama_lengkap) . '</td>';
                                echo '<td>' . $umur . '</td>';
                                echo '<td>' . htmlspecialchars($asal_kota) . '</td>';
                                echo '</tr>';
                                
                                // Tambah hitungan baris karena kita baru saja mencetak 1 baris
                                $row_count++; 
                            }
                            
                            // Naikkan $nomor untuk dicek di putaran loop berikutnya
                            // Ini akan terus mencari angka ganjil berikutnya
                            $nomor++; 
                        }
                        ?>
                    </tbody>
                </table>
                <?php endif; // Akhir dari cek umur (if $umur < 10) ?>

            <div class="back-button">
                <a href="index.html">Kembali ke Form Registrasi</a>
            </div>

            <?php else: ?>
            <div style="text-align: center; color: #dc3545; padding: 20px;">
                <h3>Error: Data tidak ditemukan</h3>
                <p>Silakan isi form registrasi terlebih dahulu.</p>
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>