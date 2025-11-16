<?php
require_once 'config.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $nama_pemesan = trim($_POST['nama_pemesan']);
    $nomor_identitas = trim($_POST['nomor_identitas']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tipe_kamar = $_POST['tipe_kamar'];
    $tanggal_pesan = $_POST['tanggal_pesan'];
    $durasi_menginap = (int)$_POST['durasi_menginap'];
    $include_breakfast = isset($_POST['include_breakfast']) ? 1 : 0;
    
    // Validation
    if (strlen($nomor_identitas) !== 16 || !ctype_digit($nomor_identitas)) {
        $error_message = "Nomor identitas harus 16 digit angka!";
    } else {
        // Calculate price
        $harga_kamar = $room_prices[$tipe_kamar];
        $subtotal = ($harga_kamar * $durasi_menginap);
        
        // Add breakfast
        if ($include_breakfast) {
            $subtotal += 80000;
        }
        
        // Calculate discount
        $discount = 0;
        if ($durasi_menginap > 3) {
            $discount = $subtotal * 0.1;
        }
        
        $total_bayar = $subtotal - $discount;
        
        // Insert to database
        $stmt = $conn->prepare("INSERT INTO bookings (nama_pemesan, nomor_identitas, jenis_kelamin, tipe_kamar, harga_kamar, tanggal_pesan, durasi_menginap, include_breakfast, discount, total_bayar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssisiidd", $nama_pemesan, $nomor_identitas, $jenis_kelamin, $tipe_kamar, $harga_kamar, $tanggal_pesan, $durasi_menginap, $include_breakfast, $discount, $total_bayar);
        
        if ($stmt->execute()) {
            $success_message = "Booking berhasil disimpan!";
        } else {
            $error_message = "Gagal menyimpan booking: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Larita Hotel - Booking</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            color: #C9A961;
            font-size: 24px;
            font-weight: 600;
            font-family: Georgia, serif;
            letter-spacing: 2px;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 20px;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .nav-menu a:hover {
            background: #C9A961;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .booking-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            padding: 20px 30px;
            text-align: center;
            font-size: 20px;
            font-weight: 500;
        }

        .card-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #4a90e2;
        }

        .radio-group {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .price-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 600;
            color: #C9A961;
        }

        .discount-info {
            background: #e8f4f8;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 13px;
            color: #555;
        }

        .discount-info ul {
            margin-left: 20px;
            margin-top: 10px;
        }

        .discount-info li {
            margin-bottom: 5px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-calculate {
            background: #28a745;
            color: white;
        }

        .btn-calculate:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-submit {
            background: #C9A961;
            color: white;
        }

        .btn-submit:hover {
            background: #b89850;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        small {
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 25px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">LARITA HOTEL</div>
            <div class="nav-menu">
                <a href="index.php">Booking</a>
                <a href="dashboard.php">Dashboard Admin</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="booking-card">
            <div class="card-header">Form Pemesanan</div>
            <div class="card-body">
                <form method="POST" id="bookingForm">
                    <div class="form-group">
                        <label>Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" required placeholder="Masukkan nama pemesan">
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" id="male" checked>
                                <label for="male" style="margin: 0;">Laki-laki</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" id="female">
                                <label for="female" style="margin: 0;">Perempuan</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nomor Identitas</label>
                        <input type="text" name="nomor_identitas" required placeholder="16 digit nomor identitas" maxlength="16" pattern="\d{16}">
                        <small>Isi dengan angka 16 Digit</small>
                    </div>

                    <div class="form-group">
                        <label>Tipe Kamar</label>
                        <select name="tipe_kamar" id="tipeKamar" required>
                            <option value="">Pilih Tipe Kamar</option>
                            <option value="Standar" data-price="500000">Standar - Rp 500.000</option>
                            <option value="Deluxe" data-price="750000">Deluxe - Rp 750.000</option>
                            <option value="Family" data-price="1000000">Family - Rp 1.000.000</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <div class="price-display" id="hargaDisplay">Rp 0</div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pesan</label>
                        <input type="date" name="tanggal_pesan" id="tanggalPesan" required value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label>Durasi Menginap</label>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <input type="number" name="durasi_menginap" id="durasiMenginap" min="1" value="3" required style="width: 100px;">
                            <span>Hari</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Termasuk Breakfast</label>
                        <div class="checkbox-group">
                            <input type="checkbox" name="include_breakfast" id="breakfast">
                            <label for="breakfast" style="margin: 0;">Ya (+Rp 80.000)</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Total Bayar</label>
                        <div class="price-display" id="totalBayarDisplay">Rp 0</div>
                        <div class="discount-info">
                            <strong>Informasi Diskon:</strong>
                            <ul>
                                <li>Menginap lebih dari 3 hari: Diskon 10%</li>
                                <li>Breakfast tambahan: +Rp 80.000</li>
                            </ul>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" class="btn-calculate" onclick="hitungTotal()">Hitung Total Bayar</button>
                        <button type="submit" class="btn-submit">Simpan</button>
                        <button type="button" class="btn-cancel" onclick="resetForm()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('tipeKamar').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            document.getElementById('hargaDisplay').textContent = price ? formatRupiah(price) : 'Rp 0';
        });

        function hitungTotal() {
            const tipeKamar = document.getElementById('tipeKamar');
            const selectedOption = tipeKamar.options[tipeKamar.selectedIndex];
            const hargaKamar = parseInt(selectedOption.getAttribute('data-price')) || 0;
            const durasi = parseInt(document.getElementById('durasiMenginap').value) || 0;
            const breakfast = document.getElementById('breakfast').checked;

            if (hargaKamar === 0 || durasi === 0) {
                alert('Pilih tipe kamar dan durasi menginap terlebih dahulu!');
                return;
            }

            let subtotal = hargaKamar * durasi;
            
            if (breakfast) {
                subtotal += 80000;
            }

            let total = subtotal;
            if (durasi > 3) {
                total = subtotal - (subtotal * 0.1);
            }

            document.getElementById('totalBayarDisplay').textContent = formatRupiah(Math.round(total));
        }

        function formatRupiah(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function resetForm() {
            document.getElementById('bookingForm').reset();
            document.getElementById('hargaDisplay').textContent = 'Rp 0';
            document.getElementById('totalBayarDisplay').textContent = 'Rp 0';
        }
    </script>
</body>
</html>