<?php
include __DIR__ . '/../database/connection.php';

function tambah($contact)
{
    global $conn;
    // ambil data dari form contact
    $nama = mysqli_real_escape_string($conn, htmlspecialchars($contact['name']));
    $email = mysqli_real_escape_string($conn, htmlspecialchars($contact['email']));
    $subjek = mysqli_real_escape_string($conn, htmlspecialchars($contact['subject']));
    $pesan = mysqli_real_escape_string($conn, htmlspecialchars($contact['message']));

    // query SQL untuk tambah data
    $query = "INSERT INTO `contact_message` (nama,email,subjek,pesan) VALUES ('$nama','$email','$subjek','$pesan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}