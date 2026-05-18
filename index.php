<?php
require 'functions.php';

// Ambil semua data siswa
$wisata = query("SELECT * FROM wisata");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Halaman Admin</title>
</head>
<body>
<div class="container mx-auto pt-10">
    <h1 class="text-2xl font-bold mb-4">daftar wisata di indonesia</h1>

    <a href="tambah.php" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Data </a>

    <table class="border border-black border-collapse w-full">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-black px-4 py-2">No</th>
                <th class="border border-black px-4 py-2">edit</th>
                <th class="border border-black px-4 py-2">Nama wisata</th>
                <th class="border border-black px-4 py-2">kota</th>
                <th class="border border-black px-4 py-2">provinsi</th>
                <th class="border border-black px-4 py-2">kategori</th>
                <th class="border border-black px-4 py-2">alamat</th>
                <th class="border border-black px-4 py-2">harga tiket</th>
                <th class="border border-black px-4 py-2">jam buka</th>
                <th class="border border-black px-4 py-2">jam tutup</th>
                <th class="border border-black px-4 py-2">rating</th>
                <th class="border border-black px-4 py-2">fasilitas</th>
                <th class="border border-black px-4 py-2">kontak</th>
                <th class="border border-black px-4 py-2">website</th>
                <th class="border border-black px-4 py-2">status</th>
                <th class="border border-black px-4 py-2">deskripsi</th>
             
            </tr>
        </thead>
        <tbody>
        <?php $i = 1; ?>
        <?php foreach($wisata as $row) : ?>
            <tr class="border border-black">
                <td class="border border-black px-4 py-2"><?= $i++; ?></td>
                <td class="border border-black px-4 py-2">
                    <a href="hapus.php?id=<?= $row['id']; ?>" 
                       onclick="return confirm('Yakin ingin menghapus data ini?')" 
                       class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                    <a href="edit.php?id=<?= $row['id']; ?>" 
                       class="bg-green-500 text-white px-2 py-1 rounded">edit</a>
                </td>
                <td class="border border-black px-4 py-2"><?= $row["nama_wisata"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["kota"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["provinsi"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["kategori"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["alamat"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["harga_tiket"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["jam_buka"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["jam_tutup"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["rating"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["fasilitas"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["kontak"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["website"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["status"]; ?></td>
                <td class="border border-black px-4 py-2"><?= $row["deskripsi"]; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>