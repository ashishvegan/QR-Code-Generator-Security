<?php
include 'config.php';

$success = "";
$error   = "";

if (isset($_POST['register'])) {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered. Please login.";
    } else {
        mysqli_query($conn, "INSERT INTO users(name,email,mobile,password)
        VALUES('$name','$email','$mobile','$password')");
        $success = "Registration successful! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center min-h-screen">

<form method="POST" class="bg-white p-8 rounded-xl shadow-lg w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Create Account</h2>

    <!-- SUCCESS ALERT -->
    <?php if ($success) { ?>
        <div class="bg-green-100 text-green-700 p-2 mb-3 rounded text-center">
            <?= $success ?>
        </div>
    <?php } ?>

    <!-- ERROR ALERT -->
    <?php if ($error) { ?>
        <div class="bg-red-100 text-red-700 p-2 mb-3 rounded text-center">
            <?= $error ?>
        </div>
    <?php } ?>

    <input name="name" placeholder="Name"
           class="w-full p-2 border mb-3 rounded" required>

    <input name="email" type="email" placeholder="Email"
           class="w-full p-2 border mb-3 rounded" required>

    <input name="mobile" placeholder="Mobile No."
           class="w-full p-2 border mb-3 rounded" required>

    <!-- Password with Show Button -->
    <div class="relative mb-3">
        <input name="password" type="password" id="pass"
               placeholder="Password"
               class="w-full p-2 border rounded" required>
        <button type="button"
                onclick="togglePass()"
                class="absolute right-3 top-2 text-sm text-indigo-600">
            Show
        </button>
    </div>

    <button name="register"
            class="bg-indigo-600 hover:bg-indigo-700 text-white w-full py-2 rounded transition">
        Register
    </button>

    <!-- Login Link -->
    <p class="text-center text-sm mt-4">
        Already have an account?
        <a href="index.php"
           class="text-indigo-600 font-semibold hover:underline">
            Go to Login
        </a>
    </p>
</form>

<script>
function togglePass() {
    const p = document.getElementById("pass");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
