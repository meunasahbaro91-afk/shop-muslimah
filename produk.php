<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk - Toko Islami Nisa</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.ibb.co/3Cj5B9r/mosque-background.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="bg-black bg-opacity-60 min-h-screen text-white">
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-6 text-center animate-pulse">Produk Kami</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php
      $produk = [
        ["Abaya Hitam Elegan", "300.000", "https://i.pinimg.com/736x/4a/cd/c9/4acdc9168cce2474b1f0649f999a2cab.jpg"],
        ["Mukena Bordir Putih", "250.000", "https://i.pinimg.com/736x/43/6f/0e/436f0e76dc1e44faf6156144fe37eb47.jpg"],
        ["Sajadah Premium", "150.000", "https://i.pinimg.com/736x/9d/c0/e0/9dc0e04e1617d917f55ea36e46428276.jpg"],
        ["Sarung Songket", "180.000", "https://i.pinimg.com/736x/f5/20/80/f52080344f96e92abe29338902597eef.jpg"],
        ["Jubah Pria Putih", "350.000", "https://i.pinimg.com/736x/4d/07/02/4d0702fbd14af18fdfc7e389e96163c8.jpg"],
        ["Baju Koko Modern", "220.000", "https://i.pinimg.com/736x/24/92/c2/2492c2c42610083cbdf972c88480315e.jpg"],
        ["Ciput Rajut Lembut", "45.000", "https://i.pinimg.com/736x/7f/a1/fb/7fa1fb03bff9c771892b807530fc033a.jpg"],
        ["Siwak Alami Original", "25.000", "https://i.pinimg.com/736x/ed/91/ce/ed91ceeeac072c4d1e5bc43ffb57116e.jpg"],
        ["Gamis Syar'i Polos", "280.000", "https://i.pinimg.com/736x/f9/76/a1/f976a12344868dde2877a680c029f6ca.jpg"],
        ["Hijab Instan Jersey", "90.000", "https://i.pinimg.com/736x/b7/cd/bd/b7cdbd3951a5da53a2e99891a8fa3902.jpg"],
        ["Khimar 2 Layer", "120.000", "https://i.pinimg.com/736x/fe/85/b7/fe85b7dad289fc44cc5bfdabc61fc219.jpg"],
        ["Kaftan Brokat Mewah", "400.000", "https://i.pinimg.com/736x/a3/61/99/a3619945b739dbbf45c49c3d88a7c19a.jpg"],
        ["Tasbih Kayu 33 Butir", "35.000", "https://i.pinimg.com/736x/a4/36/c1/a436c1c635f94d3d7d20f9da3488ce7b.jpg"],
        ["Al-Qur'an Pelangi", "110.000", "https://i.pinimg.com/736x/26/8f/fe/268ffef75d160ffcdd624fb9ab43e59e.jpg"],
        ["Cadar Syar'i Hitam", "75.000", "https://i.pinimg.com/736x/de/4f/58/de4f58153fc79ada63f9bcd1f64b7469.jpg"],
        ["Parfum Non Alkohol", "60.000", "https://i.pinimg.com/736x/a3/bf/98/a3bf98e0742ca43b564cee82d162e7da.jpg"],
		["Mukena Travel", " 100.000", "https://i.pinimg.com/736x/95/65/6f/95656f46957a788e57abccdb15e7f270.jpg"],
      ];

      foreach ($produk as $p) {
        echo "
        <div class='bg-white bg-opacity-10 rounded-xl shadow-md p-4 text-center backdrop-blur-md hover:scale-105 transition'>
          <img src='$p[2]' class='w-full h-48 object-cover rounded mb-4'>
          <h2 class='text-xl font-semibold mb-2'>$p[0]</h2>
          <p class='mb-2'>Rp $p[1]</p>
          <form action='pesan.php' method='POST'>
            <input type='hidden' name='produk' value='$p[0]'>
            <input type='hidden' name='harga' value='$p[1]'>
            <button type='submit' class='bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded'>Pesan</button>
          </form>
        </div>";
      }
      ?>
    </div>
    <div class="text-center mt-8">
      <a href="index.php" class="text-sm underline text-green-300">← Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>