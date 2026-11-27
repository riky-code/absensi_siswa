<?php
require_once "koneksi.php";

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    $cocok = $user && (
    password_verify($password, $user['password']) ||
    md5($password) === $user['password'] ||
    $password === $user['password']
);

if ($cocok) {
        if (!password_verify($password, $user['password'])) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_prepare($conn,
                "UPDATE users SET password=? WHERE id=?"
            );
            mysqli_stmt_bind_param($update, "si", $hash, $user['id']);
            mysqli_stmt_execute($update);
        }

        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-box">
    <h2>Absensi Siswa</h2>
    <p>Silakan login untuk melanjutkan</p>

    <?php if ($error): ?>
        <div class="error"><?= aman($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" autocomplete="off" required>

        <label>Password</label>
        <input type="password" name="password" autocomplete="new-password" required>

        <button type="submit" name="login">LOGIN</button>
    </form>

   
</div>

</body>
</html>