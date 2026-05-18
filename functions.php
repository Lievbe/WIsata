<?php
$conn = mysqli_connect("localhost", "root", "", "data_wisata");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data){
    global $conn;

    $nama_wisata = $data["nama_wisata"];
    $kota = $data["kota"];
    $provinsi = $data["provinsi"];
    $kategori = $data["kategori"];
    $alamat = $data["alamat"];
    $harga_tiket = $data["harga_tiket"];
    $jam_buka = $data["jam_buka"];
    $jam_tutup = $data["jam_tutup"];
    $rating = $data["rating"];
    $fasilitas = $data["fasilitas"];
    $kontak = $data["kontak"];
    $website = $data["website"];
    $status = $data["status"];
    $deskripsi = $data["deskripsi"];

    $query = "INSERT INTO wisata 
              VALUES 
              (
                '',
                '$nama_wisata',
                '$kota',
                '$provinsi',
                '$kategori',
                '$alamat',
                '$harga_tiket',
                '$jam_buka',
                '$jam_tutup',
                '$rating',
                '$fasilitas',
                '$kontak',
                '$website',
                '$status',
                '$deskripsi'
              )";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM wisata WHERE id = $id");

    return mysqli_affected_rows($conn);
}

function edit($data){
    global $conn;

    $id = $data["id"];
    $nama_wisata = $data["nama_wisata"];
    $kota = $data["kota"];
    $provinsi = $data["provinsi"];
    $kategori = $data["kategori"];
    $alamat = $data["alamat"];
    $harga_tiket = $data["harga_tiket"];
    $jam_buka = $data["jam_buka"];
    $jam_tutup = $data["jam_tutup"];
    $rating = $data["rating"];
    $fasilitas = $data["fasilitas"];
    $kontak = $data["kontak"];
    $website = $data["website"];
    $status = $data["status"];
    $deskripsi = $data["deskripsi"];

    $query = "UPDATE wisata SET
                nama_wisata = '$nama_wisata',
                kota = '$kota',
                provinsi = '$provinsi',
                kategori = '$kategori',
                alamat = '$alamat',
                harga_tiket = '$harga_tiket',
                jam_buka = '$jam_buka',
                jam_tutup = '$jam_tutup',
                rating = '$rating',
                fasilitas = '$fasilitas',
                kontak = '$kontak',
                website = '$website',
                status = '$status',
                deskripsi = '$deskripsi'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
?>