<?php
include 'database/connection.php';
function tambah($experience)
{
    global $conn;
    // kirim data nama lengkap kedalam koom nama_lengkap
    $judul = htmlspecialchars($experience['judul']);
    $lokasi = htmlspecialchars($experience['lokasi']);
    $tahun_mulai = htmlspecialchars($experience['tahun_mulai']);
    $tahun_selesai = htmlspecialchars($experience['tahun_selesai']);
    $deskripsi = htmlspecialchars($experience['deskripsi']);
    // query SQL untuk tambah data
    $query = "INSERT INTO `experience_section` (judul, lokasi, tahun_mulai, tahun_selesai, deskripsi) VALUES ('$judul','$lokasi', '$tahun_mulai', '$tahun_selesai', '$deskripsi')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function update($experience)
{
    global $conn;
    $id = $_GET['id'];
    // kirim data nama lengkap kedalam koom nama_lengkap
    $judul = htmlspecialchars($experience['judul']);
    $lokasi = htmlspecialchars($experience['lokasi']);
    $tahun_mulai = htmlspecialchars($experience['tahun_mulai']);
    $tahun_selesai = htmlspecialchars($experience['tahun_selesai']);
    $deskripsi = htmlspecialchars($experience['deskripsi']);
    // query SQL untuk tambah data
    $query = "UPDATE experience_section SET judul = '$judul', lokasi = '$lokasi', tahun_mulai = $tahun_mulai, tahun_selesai = $tahun_selesai, deskripsi = '$deskripsi' WHERE id = $id";
    mysqli_query($conn, $query);

    if (mysqli_query($conn, $query)) {
       return 1;
    }
}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    mysqli_query($conn, "DELETE FROM experience_section WHERE id = '$idHapus'");
    return mysqli_affected_rows($conn);
}
