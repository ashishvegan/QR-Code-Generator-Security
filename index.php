<?php include 'config.php'; ?>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $u = mysqli_fetch_assoc($q);

    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['uid']  = $u['id'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['role'] = $u['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-slate-200 to-slate-300 flex items-center justify-center min-h-screen">

<form method="POST" class="bg-white p-8 rounded-xl shadow-lg w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if(isset($error)) { ?>
        <div class="bg-red-100 text-red-700 p-2 mb-3 rounded text-center">
            <?= $error ?>
        </div>
    <?php } ?>

    <input name="email" type="email" placeholder="Email"
           class="w-full p-2 border mb-3 rounded" required>

    <input name="password" type="password" placeholder="Password"
           class="w-full p-2 border mb-4 rounded" required>

    <button name="login"
            class="bg-green-600 hover:bg-green-700 text-white w-full py-2 rounded transition">
        Login
    </button>

    <!-- Registration Link -->
    <p class="text-center text-sm mt-4">
        Don’t have an account?
        <a href="registration.php"
           class="text-indigo-600 hover:underline font-semibold">
            Register
        </a>
    </p>
</form>

</body>
</html>
