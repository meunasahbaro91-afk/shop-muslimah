<?php
session_start();
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Data login sederhana
    if ($user == "nisa" && $pass == "12345") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user;
        header("Location: index.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title> Toko Nisa Syari' Boutique</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.pinimg.com/736x/37/84/02/37840286ed7b5219654c383c43218452.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-black bg-opacity-60 text-white">
  <form method="POST" class="bg-white bg-opacity-10 p-8 rounded-xl shadow-xl backdrop-blur-md w-80 animate-fade-in">
    <h2 class="text-2xl font-bold mb-4 text-center animate-bounce">Toko Nisa Syari' Boutique  </h2>
    
    <?php if (isset($error)) echo "<p class='text-red-400 text-center mb-4'>$error</p>"; ?>
    
    <input type="text" name="username" placeholder="Username" required class="w-full p-2 rounded mb-4 text-black">
    <input type="password" name="password" placeholder="Password" required class="w-full p-2 rounded mb-4 text-black">
    
    <button type="submit" name="login" class="w-full bg-green-600 hover:bg-green-700 text-white p-2 rounded transition">Login</button>
  </form>
</body>
</html>