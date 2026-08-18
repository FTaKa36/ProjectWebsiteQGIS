<?php
session_start();
include 'koneksi.php';

$records = [];
$recordQuery = $koneksi->query('SELECT * FROM persebaran ORDER BY id DESC LIMIT 10');
if ($recordQuery) {
    while ($row = $recordQuery->fetch_assoc()) {
        $records[] = $row;
    }
}
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <link rel="stylesheet" href="./resources/ol.css">
        <link rel="stylesheet" href="resources/fontawesome-all.min.css">
        <link href="resources/photon-geocoder-autocomplete.min.css" rel="stylesheet">
        <link rel="stylesheet" href="./resources/ol-layerswitcher.css">
        <link rel="stylesheet" href="./resources/qgis2web.css">
        <style>
            html, body {
                background-color: #f5f7fb;
                margin: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }
            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 16px 24px;
                background: linear-gradient(135deg, #203a7d, #1c4c85);
                color: #fff;
                box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            }
            .topbar .title {
                font-size: 1.2rem;
                font-weight: 700;
            }
            .topbar .actions {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .badge {
                background: rgba(255,255,255,0.16);
                border: 1px solid rgba(255,255,255,0.2);
                border-radius: 999px;
                padding: 6px 12px;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.02em;
            }
            .link-btn {
                display: inline-block;
                text-decoration: none;
                background: #fff;
                color: #203a7d;
                border-radius: 8px;
                padding: 8px 12px;
                font-weight: 700;
            }
            .logout-btn {
                text-decoration: none;
                background: rgba(255,255,255,0.15);
                color: #fff;
                border: 1px solid rgba(255,255,255,0.2);
                border-radius: 8px;
                padding: 8px 12px;
                font-weight: 700;
            }
            .content {
                padding: 20px 24px 40px;
            }
            #map {
                width: 100%;
                height: 650px;
                border-radius: 14px;
                overflow: hidden;
                box-shadow: 0 12px 30px rgba(15,23,42,0.12);
                border: 1px solid rgba(148,163,184,0.25);
            }
            .table-wrap {
                margin-top: 24px;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
                overflow: hidden;
                border: 1px solid #e2e8f0;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                padding: 12px 14px;
                text-align: left;
                border-bottom: 1px solid #e2e8f0;
                font-size: 14px;
            }
            th {
                background: #edf2ff;
                color: #1e293b;
            }
            .empty {
                text-align: center;
                padding: 24px;
                color: #64748b;
            }
            .ol-control > * {
                background-color: #f8f8f8!important;
                color: #444444!important;
                border-radius: 0px;
            }
            .ol-attribution a, .gcd-gl-input::placeholder, .search-layer-input-search::placeholder {
                color: #444444!important;
            }
            .search-layer-input-search {
                background-color: #f8f8f8!important;
            }
            .ol-control > *:focus, .ol-control >*:hover {
                background-color: rgba(248, 248, 248, 0.7)!important;
            }
            .ol-control {
                background-color: rgba(255,255,255,.4) !important;
                padding: 2px !important;
            }
            @media (max-width: 768px) {
                .topbar { flex-direction: column; align-items: flex-start; }
                .actions { width: 100%; flex-wrap: wrap; }
                #map { height: 520px; }
            }
        </style>
        <title>GIS Kuliner</title>
    </head>
    <body>
        <div class="topbar">
            <div class="title">Persebaran Kuliner Ayam Geprek di Weleri</div>
            <div class="actions">
                <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin'): ?>
                    <span class="badge">Admin: <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                    <a href="admin_data.php" class="link-btn">Kelola Data</a>
                    <a href="logout.php" class="logout-btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="link-btn">Login Admin</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="content">
            <div id="map">
                <div id="popup" class="ol-popup">
                    <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                    <div id="popup-content"></div>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Desa</th>
                            <th>Nama Warung</th>
                            <th>Kategori</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="6" class="empty">Belum ada data persebaran kuliner.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($records as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars((string) $row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_desa'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_warung'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars((string) ($row['kategori_kuliner'] ?? 0)); ?></td>
                                    <td><?php echo htmlspecialchars((string) ($row['latitude'] ?? 0)); ?></td>
                                    <td><?php echo htmlspecialchars((string) ($row['longitude'] ?? 0)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="resources/qgis2web_expressions.js"></script>
        <script src="resources/proj4.js"></script>
        <script>proj4.defs('EPSG:4326','+proj=longlat +datum=WGS84 +no_defs');</script>
        <script src="./resources/functions.js"></script>
        <script src="./resources/ol.js"></script>
        <script src="./resources/ol-layerswitcher.js"></script>
        <script src="resources/photon-geocoder-autocomplete.min.js"></script>
        <script src="resources/olms.js"></script>
        <script src="layers/PersebaranKuliner_1.php"></script>
        <script src="styles/PersebaranKuliner_1_style.js"></script>
        <script src="./layers/layers.js" type="text/javascript"></script>
        <script src="./resources/Autolinker.min.js"></script>
        <script src="./resources/qgis2web.js"></script>
    </body>
</html>
