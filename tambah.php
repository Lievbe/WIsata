<?php
require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href ='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Insert Gagal!');
                document location.href ='index.php';
              </script>";
    }  
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data wisata</title>
</head>
<body>
    <form action="" method="post">
    <ul>
        <li>
            <label for="nama_wisata">Nama:</label>
            <input type="text" name="nama_wisata" id="nama_wisata">
        </li>
        <li>
            <label for="kota">kota :</label>
            <input type="text" name="kota" id="kota">
        </li>
        <li>
            <label for="provinsi">provinsi :</label>
            <input type="text" name="provinsi" id="provinsi">
        </li>
        <li>
            <label for="kategori"> kategori:</label>
            <input type="text" name="kategori" id="kategori">
        </li>
         <li>
            <label for="alamat">alamat:</label>
            <input type="text" name="alamat" id="alamat">
        </li>
        <li>
            <label for="harga_tiket">harga tiket:</label>
            <input type="text" name="harga_tiket" id="harga_tiket">
        </li>
        <li>
            <label for="jam_buka">jam buka :</label>
            <input type="text" name="jam_buka" id="jam_buka">
        </li>
        <li>
            <label for="jam_tutup"> jam tutup:</label>
            <input type="text" name="jam_tutup" id="jam_tutup">
        </li>
         <li>
            <label for="rating">rating:</label>
            <input type="text" name="rating" id="rating">
        </li>
        <li>
            <label for="fasilitas">fasilitas :</label>
            <input type="text" name="fasilitas" id="fasilitas">
        </li>
        <li>
            <label for="kontak">kontak :</label>
            <input type="text" name="kontak" id="kontak">
        </li>
        <li>
            <label for="website"> website:</label>
            <input type="text" name="website" id="website">
        </li>
          <li>
            <label for="status">status :</label>
            <input type="text" name="status" id="status">
        </li>
        <li>
            <label for="deskripsi"> deskripsi:</label>
            <input type="text" name="deskripsi" id="deskripsi">
        </li>

        <li>
            <button type="submit" name="submit">Tambahkan Data</button>
        </li>
    </ul>
</form>