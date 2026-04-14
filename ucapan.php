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
  <title>Terima Kasih</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('https://i.pinimg.com/736x/5e/6b/f7/5e6bf7f272f66b0d85c6b10aa4c3071a.jpg');
      background-size: cover;
      background-position: center;
    }
    @keyframes fade-in {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .animate-fade {
      animation: fade-in 1s ease-out forwards;
    }
  </style>
</head>
<body class="bg-black bg-opacity-60 min-h-screen flex justify-center items-center text-white">
  <div class="bg-white bg-opacity-10 p-10 rounded-xl backdrop-blur-md w-full max-w-xl text-center animate-fade shadow-lg">
    <h1 class="text-3xl font-bold text-green-300 mb-4">جزاكِ اللهُ خيراً</h1>
    <p class="text-xl mb-2">Terima kasih telah berbelanja di <span class="text-white font-bold">Toko Nisa</span> 🛍️</p>
    <p class="text-lg mb-4">Semoga barang yang dibeli memuaskan dan bermanfaat 🤲</p>
    <p class="italic text-sm text-gray-300">Semoga hari Anda diberkahi dan selalu dalam lindungan Allah SWT.</p>

    <div class="mt-8">
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded">Logout</a>
    </div>
  </div>
</body>
</html>