<?php
// 1. Panggil file koneksi
require 'koneksi.php';

// 2. Ambil id dari link (hapus.php?id=...)
$id = $_GET['id'] ?? '';

// 3. Validasi id
if ($id === '' || !ctype_digit($id)) {
    echo '<p style="color:red;">!! ID tidak valid. !!</p>';
} else {
    // 4. Jika id valid, hapus datanya menggunakan prepared statement
    $stmt = mysqli_prepare($conn, 'DELETE FROM buku WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    // 5. Cek hasilnya dengan mysqli_stmt_affected_rows()
    if (mysqli_stmt_affected_rows($stmt) == 1) {
        echo '<p>Data berhasil dihapus.</p>';
    } else {
        echo '<p>Data tidak ditemukan.</p>';
    }
}

// 6. Tampilkan link Kembali menuju index.php
echo '<a href="index.php">Kembali</a>';
?>