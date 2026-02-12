<?php
session_start();

$error = '';

if (isset($_POST['login'])) {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'lsp' && $password === 'elsa') {

        // Simpan session login
        $_SESSION['login'] = true;

        // Redirect ke index
        header("Location: index.php");
        exit();

    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card col-md-4 mx-auto">
        <div class="card-header text-center bg-primary-subtle ">
            <h5>Login</h5>
        </div>
        <div class="card-body">

            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button name="login" class="btn bg-info-subtle w-100">Login</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>