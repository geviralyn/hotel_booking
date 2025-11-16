<?php
require_once 'config.php';
requireLogin(); // Check if user is logged in

// Get statistics
$total_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_bayar) as total FROM bookings")->fetch_assoc()['total'] ?? 0;
$avg_duration = $conn->query("SELECT AVG(durasi_menginap) as avg FROM bookings")->fetch_assoc()['avg'] ?? 0;

// Get all bookings
$bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Larita Hotel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1400px;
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

        .nav-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .admin-info {
            color: white;
            font-size: 14px;
        }

        .nav-menu {
            display: flex;
            gap: 15px;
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

        .btn-logout {
            background: #e74c3c;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #c0392b;
        }

        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: #C9A961;
        }

        .stat-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
            opacity: 0.3;
        }

        .bookings-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            padding: 20px 30px;
            font-size: 18px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-male {
            background: #cfe2ff;
            color: #084298;
        }

        .badge-female {
            background: #f8d7da;
            color: #842029;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">LARITA HOTEL</div>
            <div class="nav-right">
                <div class="admin-info">
                    Selamat datang, <strong><?php echo $_SESSION['admin_name']; ?></strong>
                </div>
                <div class="nav-menu">
                    <a href="index.php">Booking Form</a>
                    <form method="POST" action="logout.php" style="display: inline;">
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📊</div>
                <h3>Total Booking</h3>
                <div class="number"><?php echo $total_bookings; ?></div>
            </div>

            <div class="stat-card">
                <div class="icon">💰</div>
                <h3>Total Pendapatan</h3>
                <div class="number"><?php echo formatRupiah($total_revenue); ?></div>
            </div>

            <div class="stat-card">
                <div class="icon">📅</div>
                <h3>Rata-rata Durasi</h3>
                <div class="number"><?php echo round($avg_duration, 1); ?> Hari</div>
            </div>
        </div>

        <div class="bookings-table">
            <div class="table-header">
                <span>Data Pemesanan</span>
                <span style="font-size: 14px; font-weight: normal;">Total: <?php echo $total_bookings; ?> booking</span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pemesan</th>
                            <th>No. Identitas</th>
                            <th>Jenis Kelamin</th>
                            <th>Tipe Kamar</th>
                            <th>Tanggal Pesan</th>
                            <th>Durasi</th>
                            <th>Breakfast</th>
                            <th>Discount</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($bookings->num_rows > 0): ?>
                            <?php while($booking = $bookings->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $booking['id']; ?></td>
                                    <td><strong><?php echo $booking['nama_pemesan']; ?></strong></td>
                                    <td><?php echo $booking['nomor_identitas']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $booking['jenis_kelamin'] === 'Laki-laki' ? 'badge-male' : 'badge-female'; ?>">
                                            <?php echo $booking['jenis_kelamin']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $booking['tipe_kamar']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($booking['tanggal_pesan'])); ?></td>
                                    <td><?php echo $booking['durasi_menginap']; ?> Hari</td>
                                    <td><?php echo $booking['include_breakfast'] ? '✓ Ya' : '✗ Tidak'; ?></td>
                                    <td><?php echo $booking['discount'] > 0 ? formatRupiah($booking['discount']) : '-'; ?></td>
                                    <td><strong><?php echo formatRupiah($booking['total_bayar']); ?></strong></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="empty-state">
                                    <svg fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>
                                        <path d="M3 5.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zM3 8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 8zm0 2.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5z"/>
                                    </svg>
                                    <p>Belum ada data pemesanan</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>