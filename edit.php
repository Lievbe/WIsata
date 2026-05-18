<?php 
require 'functions.php';

$id = $_GET["id"];

// ambil data dari database
$hasil = query("SELECT * FROM wisata WHERE id = $id");

if(count($hasil) == 0){
    echo "Data tidak ditemukan!";
    exit;
}

$wisata = $hasil[0];

// proses edit
if (isset($_POST["submit"])) {
    if (edit($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diganti!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Edit gagal!');
                document.location.href = 'index.php';
              </script>";
    } 
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit wisata</title>
</head>
<body>

<h1>Edit Data wisata</h1>

<form method="post" enctype="multipart/form-data">

    <!-- ID -->
    <input type="hidden" name="id" value="<?php echo $wisata['id']; ?>">

    <p>
        Nama :
        <input type="text" name="nama_wisata" value="<?php echo $wisata['nama_wisata']; ?>">
    </p>

    <p>
         kota:
        <input type="text" name="kota" value="<?php echo $wisata['kota']; ?>">
    </p>
    <p>
         provinsi:
        <input type="text" name="provinsi" value="<?php echo $wisata['provinsi']; ?>">
    </p>
     <p>
        kategori:
        <input type="text" name="kategori" value="<?php echo $wisata['kategori']; ?>">
    </p>
     <p>
        alamat:
        <input type="text" name="alamat" value="<?php echo $wisata['alamat']; ?>">
    </p>

    <p>
        harga tiket:
        <input type="text" name="harga_tiket" value="<?php echo $wisata['harga_tiket']; ?>">
    </p>

    <p>
        jam buka:
        <input type="text" name="jam_buka" value="<?php echo $wisata['jam_buka']; ?>">
    </p>
     <p>
        jam tutup:
        <input type="text" name="jam_tutup" value="<?php echo $wisata['jam_tutup']; ?>">
    </p>
     <p>
        rating:
        <input type="text" name="rating" value="<?php echo $wisata['rating']; ?>">
    </p>
    <p>
        fasilitas:
        <input type="text" name="fasilitas" value="<?php echo $wisata['fasilitas']; ?>">
    </p>

    <p>
        Kontak:
        <input type="text" name="kontak" value="<?php echo $wisata['kontak']; ?>">
    </p>
     <p>
        website:
        <input type="text" name="website" value="<?php echo $wisata['website']; ?>">
    </p>
    <p>
        status:
        <input type="text" name="status" value="<?php echo $wisata['status']; ?>">
    </p>
     <p>
        deskripsi:
        <input type="text" name="deskripsi" value="<?php echo $wisata['deskripsi']; ?>">
    </p>




    <button type="submit" name="submit">Edit Data</button>

</form>

</body>
</html>