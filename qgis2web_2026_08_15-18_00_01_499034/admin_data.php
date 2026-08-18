<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: index.php');
    exit();
}

$success = '';
$error = '';
$record = [
    'id' => '',
    'nama_desa' => '',
    'nama_warung' => '',
    'kategori_kuliner' => '1',
    'latitude' => '',
    'longitude' => '',
    'keterangan' => ''
];

if (isset($_GET['edit']) && $_GET['edit'] !== '') {
    $id = (int) $_GET['edit'];
    $stmt = $koneksi->prepare('SELECT * FROM persebaran WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $record = $result->fetch_assoc();
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_data'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $namaDesa = trim($_POST['nama_desa'] ?? '');
    $namaWarung = trim($_POST['nama_warung'] ?? '');
    $kategori = trim($_POST['kategori_kuliner'] ?? '1');
    $latitude = trim($_POST['latitude'] ?? '');
    $longitude = trim($_POST['longitude'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($namaDesa === '' || $namaWarung === '' || $latitude === '' || $longitude === '') {
        $error = 'Field desa, nama warung, latitude, dan longitude wajib diisi.';
    } else {
        if ($id > 0) {
            $stmt = $koneksi->prepare('UPDATE persebaran SET nama_desa = ?, nama_warung = ?, kategori_kuliner = ?, latitude = ?, longitude = ?, keterangan = ? WHERE id = ?');
            $stmt->bind_param('ssiddsi', $namaDesa, $namaWarung, $kategori, $latitude, $longitude, $keterangan, $id);
        } else {
            $stmt = $koneksi->prepare('INSERT INTO persebaran (nama_desa, nama_warung, kategori_kuliner, latitude, longitude, keterangan) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssidds', $namaDesa, $namaWarung, $kategori, $latitude, $longitude, $keterangan);
        }

        if ($stmt && $stmt->execute()) {
            $success = $id > 0 ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.';
            $record = [
                'id' => '',
                'nama_desa' => '',
                'nama_warung' => '',
                'kategori_kuliner' => '1',
                'latitude' => '',
                'longitude' => '',
                'keterangan' => ''
            ];
        } else {
            $error = 'Gagal menyimpan data.';
        }

        if (isset($stmt)) {
            $stmt->close();
        }
    }
}

if (isset($_GET['delete']) && $_GET['delete'] !== '') {
    $id = (int) $_GET['delete'];
    if ($id > 0) {
        $stmt = $koneksi->prepare('DELETE FROM persebaran WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        header('Location: admin_data.php');
        exit();
    }
}

$data = [];
$dataQuery = $koneksi->query('SELECT * FROM persebaran ORDER BY id DESC');
if ($dataQuery) {
    while ($row = $dataQuery->fetch_assoc()) {
        $data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Data Page</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f6fb;
            color: #1f2937;
        }
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #203a7d, #1c4c85);
            color: #fff;
            padding: 16px 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .nav h1 {
            margin: 0;
            font-size: 1.3rem;
        }
        .nav .links {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 8px 12px;
            background: rgba(255,255,255,0.08);
        }
        .wrap {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px 32px;
        }
        .panel {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(15,23,42,0.08);
            border: 1px solid #e5e7eb;
            margin-bottom: 24px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert.success {
            background: rgba(34,197,94,0.08);
            color: #166534;
            border-left: 4px solid #22c55e;
        }
        .alert.error {
            background: rgba(239,68,68,0.08);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .field label {
            font-weight: 600;
            color: #374151;
        }
        .field input,
        .field textarea,
        .field select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: #fff;
            font-size: 14px;
        }
        .field textarea {
            min-height: 90px;
            resize: vertical;
        }
        .full { grid-column: 1 / -1; }
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }
        .btn {
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-secondary {
            text-decoration: none;
            display: inline-block;
            border-radius: 10px;
            padding: 10px 16px;
            font-weight: 700;
            color: #203a7d;
            background: #e2e8f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }
        th {
            background: #eef2ff;
        }
        .tbl-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .tbl-actions a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }
        .edit-link { background: #dbeafe; color: #1d4ed8; }
        .delete-link { background: #fee2e2; color: #b91c1c; }
        .empty {
            text-align: center;
            color: #64748b;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <h1>Kelola Data GIS</h1>
        <div class="links">
            <a href="index.php">Lihat Peta</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="wrap">
        <div class="panel">
            <?php if ($success !== ''): ?>
                <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="admin_data.php">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) ($record['id'] ?? '')); ?>">

                <div class="field">
                    <label for="nama_desa">Nama Desa</label>
                    <input type="text" id="nama_desa" name="nama_desa" value="<?php echo htmlspecialchars((string) ($record['nama_desa'] ?? '')); ?>" required>
                </div>

                <div class="field">
                    <label for="nama_warung">Nama Warung</label>
                    <input type="text" id="nama_warung" name="nama_warung" value="<?php echo htmlspecialchars((string) ($record['nama_warung'] ?? '')); ?>" required>
                </div>

                <div class="field">
                    <label for="kategori_kuliner">Kategori Kuliner</label>
                    <select id="kategori_kuliner" name="kategori_kuliner">
                        <option value="1" <?php echo ((string) ($record['kategori_kuliner'] ?? '1') === '1') ? 'selected' : ''; ?>>1</option>
                        <option value="2" <?php echo ((string) ($record['kategori_kuliner'] ?? '1') === '2') ? 'selected' : ''; ?>>2</option>
                        <option value="3" <?php echo ((string) ($record['kategori_kuliner'] ?? '1') === '3') ? 'selected' : ''; ?>>3</option>
                    </select>
                </div>

                <div class="field">
                    <label for="latitude">Latitude</label>
                    <input type="number" step="any" id="latitude" name="latitude" value="<?php echo htmlspecialchars((string) ($record['latitude'] ?? '')); ?>" required>
                </div>

                <div class="field">
                    <label for="longitude">Longitude</label>
                    <input type="number" step="any" id="longitude" name="longitude" value="<?php echo htmlspecialchars((string) ($record['longitude'] ?? '')); ?>" required>
                </div>

                <div class="field full">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan"><?php echo htmlspecialchars((string) ($record['keterangan'] ?? '')); ?></textarea>
                </div>

                <div class="full">
                    <div class="actions">
                        <button type="submit" name="save_data" class="btn"><?php echo !empty($record['id']) ? 'Update Data' : 'Simpan Data'; ?></button>
                        <?php if (!empty($record['id'])): ?>
                            <a class="btn-secondary" href="admin_data.php">Batal</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <div class="panel">
            <h2 style="margin-top:0; margin-bottom: 16px;">Daftar Data Persebaran</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Desa</th>
                        <th>Warung</th>
                        <th>Kategori</th>
                        <th>Lat</th>
                        <th>Lng</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="7" class="empty">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars((string) $row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_desa'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_warung'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars((string) ($row['kategori_kuliner'] ?? 0)); ?></td>
                                <td><?php echo htmlspecialchars((string) ($row['latitude'] ?? 0)); ?></td>
                                <td><?php echo htmlspecialchars((string) ($row['longitude'] ?? 0)); ?></td>
                                <td>
                                    <div class="tbl-actions">
                                        <a class="edit-link" href="admin_data.php?edit=<?php echo (int) $row['id']; ?>">Edit</a>
                                        <a class="delete-link" href="admin_data.php?delete=<?php echo (int) $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
