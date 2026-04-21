<?php
session_start();
include 'koneksi.php';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {
            $_SESSION['login'] = true;
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
    <html>
        <head>
            <link rel="stylesheet" href="css/bootstrap.css">
            <style>
                body {
                    background-color: #f5f5f5;
                }
                .login-box {
                    width: 350px;
                    margin: auto;
                    margin-top: 100px;
                }
                .btn-ungu {
                    background-color: #6f42c1;
                    color: white;
                }
                .btn-ungu:hover {
                    background-color: #5a32a3;
                }
            </style>
        <title>Login</title>
        </head>
        <body>
            <div class="card login-box p-4 shadow-sm">
                <h4 class="text-center mb-3">Login Admin</h4>
                <?php if(isset($error)): ?>
                    <p class="text-danger text-center">Login gagal!</p>
                <?php endif; ?>
                <form method="POST">
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <button name="login" class="btn btn-ungu w-100">Login</button>
                </form>
            </div>
        </body>
</html>