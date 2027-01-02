<?php
include 'database/connection.php';
function tambah($education)
{
    global $conn;
    // kirim data nama lengkap kedalam koom nama_lengkap
    $judul = htmlspecialchars($education['judul']);
    $institusi = htmlspecialchars($education['institusi']);
    $tahun_mulai = htmlspecialchars($education['tahun_mulai']);
    $tahun_selesai = htmlspecialchars($education['tahun_selesai']);
    $deskripsi = htmlspecialchars($education['deskripsi']);
    // query SQL untuk tambah data
    $query = "INSERT INTO `education_section` (judul, institusi, tahun_mulai, tahun_selesai, deskripsi) VALUES ('$judul','$institusi', '$tahun_mulai', '$tahun_selesai', '$deskripsi')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function update($education)
{
    global $conn;
    $id = $_GET['id'];
    // kirim data nama lengkap kedalam koom nama_lengkap
    $judul = htmlspecialchars($education['judul']);
    $institusi = htmlspecialchars($education['institusi']);
    $tahun_mulai = htmlspecialchars($education['tahun_mulai']);
    $tahun_selesai = htmlspecialchars($education['tahun_selesai']);
    $deskripsi = htmlspecialchars($education['deskripsi']);
    // query SQL untuk tambah data
    $query = "UPDATE education_section SET judul = '$judul', institusi = '$institusi', tahun_mulai = $tahun_mulai, tahun_selesai = $tahun_selesai, deskripsi = '$deskripsi' WHERE id = $id";
    mysqli_query($conn, $query);

    if (mysqli_query($conn, $query)) {
       return 1;
    }

}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    mysqli_query($conn, "DELETE FROM education_section WHERE id = '$idHapus'");
    return mysqli_affected_rows($conn);
}
