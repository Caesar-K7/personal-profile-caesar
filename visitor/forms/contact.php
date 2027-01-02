<?php
require __DIR__ . '/../../admin/function/ContactFunction.php';

if (isset($_POST['submit'])) {
    if (tambah($_POST) > 0) {
        echo "<script>
        alert('Pesan berhasil dikirim!');
        document.location.href='index.php#contact';
        </script>";
    } else {
        echo "<script>
        alert('Pesan gagal dikirim!');
        </script>";
    }
}
?>