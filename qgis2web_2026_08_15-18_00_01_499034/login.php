<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password admin harus diisi.';
    } else {
        $stmt = $koneksi->prepare('SELECT id, username, password, role FROM users WHERE email = ? AND role = ? LIMIT 1');
        if ($stmt) {
            $role = 'admin';
            $stmt->bind_param('ss', $email, $role);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    header('Location: admin_data.php');
                    exit();
                }
            }

            $error = 'Login admin gagal. Pastikan email dan password admin benar.';
            $stmt->close();
        } else {
            $error = 'Terjadi kesalahan pada server.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.96);
            border-radius: 20px;
            padding: 36px 28px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
        }
        h1 {
            margin: 0 0 24px;
            text-align: center;
            font-size: 2rem;
            color: #1f2937;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert.error {
            background: rgba(239,68,68,0.08);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .alert.success {
            background: rgba(34,197,94,0.08);
            color: #166534;
            border-left: 4px solid #22c55e;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .field {
            position: relative;
        }
        .field i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 18px;
        }
        .field input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            background: #fff;
            font-size: 16px;
            outline: none;
        }
        .field input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        button {
            border: none;
            border-radius: 12px;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .back {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
        }
        .back a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .back a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Admin</h1>

        <?php if ($error !== ''): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="field">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email admin" required>
            </div>
            <div class="field">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password admin" required>
            </div>
            <button type="submit" name="login">Login Admin</button>
        </form>

        <div class="back">
            <a href="index.php">Kembali ke peta</a>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/31d61137ae.js" crossorigin="anonymous"></script>
</body>
</html>
