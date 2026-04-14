<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama   = $_POST['nama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$produk = $_POST['produk'] ?? '';
$harga  = $_POST['harga'] ?? '';
$jumlah = $_POST['jumlah'] ?? 1;
$metode = $_POST['metode'] ?? '';

$total = intval(str_replace('.', '', $harga)) * intval($jumlah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Pesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.ibb.co/3Cj5B9r/mosque-background.jpg');
      background-size: cover;
      background-position: center;
    }
    @keyframes fade-in {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .animate-fade-in {
      animation: fade-in 1s ease-out forwards;
    }
  </style>
</head>
<body class="bg-black bg-opacity-60 min-h-screen flex justify-center items-center text-white">
  <div class="bg-white bg-opacity-10 p-8 rounded-xl backdrop-blur-md w-full max-w-lg shadow-lg animate-fade-in">
    <h2 class="text-2xl font-bold text-center mb-6">Struk Pemesanan</h2>
    
    <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($alamat) ?></p>
    <p><strong>Produk:</strong> <?= htmlspecialchars($produk) ?></p>
    <p><strong>Harga Satuan:</strong> Rp <?= htmlspecialchars($harga) ?></p>
    <p><strong>Jumlah:</strong> <?= htmlspecialchars($jumlah) ?></p>
    <p><strong>Total Bayar:</strong> Rp <?= number_format($total, 0, ',', '.') ?></p>
    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($metode) ?></p>

    <div class="text-center mt-6 space-x-3">
      <a href="produk.php" class="bg-green-500 hover:bg-green-600 px-6 py-2 text-white rounded">Kembali ke Produk</a>
      <a href="ucapan.php" class="bg-blue-500 hover:bg-blue-600 px-6 py-2 text-white rounded">Selesai</a>
    </div>
  </div>
</body>
</html>