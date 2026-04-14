<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$produk = $_POST['produk'] ?? '';
$harga = $_POST['harga'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pemesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.ibb.co/3Cj5B9r/mosque-background.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="bg-black bg-opacity-60 min-h-screen flex justify-center items-center text-white">
  <form action="struk.php" method="POST" class="bg-white bg-opacity-10 p-8 rounded-xl backdrop-blur-md w-full max-w-lg shadow-lg space-y-4">
    <h2 class="text-2xl font-bold text-center mb-4 animate-pulse">Form Pemesanan</h2>
    
    <input type="hidden" name="produk" value="<?= htmlspecialchars($produk) ?>">
    <input type="hidden" name="harga" value="<?= htmlspecialchars($harga) ?>">

    <p><strong>Produk:</strong> <?= htmlspecialchars($produk) ?></p>
    <p><strong>Harga:</strong> Rp <?= htmlspecialchars($harga) ?></p>

    <div>
      <label class="block mb-1">Nama Pemesan</label>
      <input type="text" name="nama" required class="w-full p-2 rounded text-black">
    </div>

    <div>
      <label class="block mb-1">Alamat Lengkap</label>
      <textarea name="alamat" required class="w-full p-2 rounded text-black"></textarea>
    </div>

    <div>
      <label class="block mb-1">Jumlah</label>
      <input type="number" name="jumlah" min="1" value="1" required class="w-full p-2 rounded text-black">
    </div>

    <div>
      <label class="block mb-1">Metode Pembayaran</label>
      <select name="metode" class="w-full p-2 rounded text-black" required>
        <option value="">-- Pilih Metode --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
        <option value="E-Wallet">E-Wallet (Dana, OVO, dll)</option>
      </select>
    </div>

    <div class="text-center">
      <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded mt-4">Kirim Pesanan</button>
    </div>
  </form>
</body>
</html>