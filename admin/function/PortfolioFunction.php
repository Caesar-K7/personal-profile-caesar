<?php
include 'database/connection.php';
function tambah($portfolio)
{
    global $conn;
    // kirim data nama lengkap kedalam koom judul
    $judul = htmlspecialchars($portfolio['judul']);
    $deskripsi = htmlspecialchars($portfolio['deskripsi']);
    // kirim gambar lewat function uploadGambar
    $gambar = uploadGambar();
    if (!$gambar) {
        return false;
    }
    // query SQL untuk tambah data
    $query = "INSERT INTO `portfolio_section` (judul,deskripsi,gambar) VALUES ('$judul','$deskripsi','$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'img/' (pastikan folder ini sudah dibuat)
    move_uploaded_file($tmpName, '../asset/portfolio/' . $namaFileBaru);

    return $namaFileBaru;
}

function update($portfolio)
{
    global $conn;
    $id = $_GET['id'];
    $judul = htmlspecialchars($portfolio['judul']);
    $gambarlama = trim(htmlspecialchars($portfolio['gambarlama']));
    $deskripsi = htmlspecialchars($portfolio['deskripsi']);
    if ($_FILES['gambar']['error']) {
        $gambar = $gambarlama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return false;

           
            }
             $pathGambarLama = __DIR__ . '/../../asset/portfolio/' . $gambarlama;

            if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
                unlink($pathGambarLama);
        }
    }



    // query SQL untuk tambah data
    $query = "UPDATE portfolio_section SET judul = '$judul', deskripsi = '$deskripsi', gambar = '$gambar' WHERE id = $id ";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // Ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM portfolio_section WHERE id = '$idHapus'");
    $portfolio = mysqli_fetch_assoc($result);

    if ($portfolio) {
        $pathGambar = __DIR__ . '/../../asset/portfolio/' . $portfolio['gambar'];
        if (!empty($portfolio['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM portfolio_section WHERE id = '$idHapus'");
    return mysqli_affected_rows($conn);
}
