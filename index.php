<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda - Toko Nisa Syari' Boutique</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.ibb.co/3Cj5B9r/mosque-background.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="text-white">
  <div class="min-h-screen flex items-center justify-center bg-black bg-opacity-60">
    <div class="text-center p-8 rounded-xl shadow-lg backdrop-blur-md">
      <h1 class="text-4xl font-bold mb-4 animate-pulse">Assalamualaikum, <?= htmlspecialchars($username) ?>!</h1>
      <p class="mb-6 text-lg">Selamat datang di <strong> Toko Nisa Syari' Boutique</strong><br>Temukan abaya, mukena, sajadah & perlengkapan ibadah lainnya.</p>
      
      <div class="space-x-4">
        <a href="produk.php" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded transition duration-300">Lihat Produk</a>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded transition duration-300">Logout</a>
      </div>
    </div>
  </div>
</body>
</html>