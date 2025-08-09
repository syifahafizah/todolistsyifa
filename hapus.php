<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "todolistsyifa");

// Cek apakah ada parameter id di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus tugas dari database
    $stmt = $koneksi->prepare("DELETE FROM tugas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirect balik ke halaman utama
header("Location: page2.php"); // ganti dengan page2.php jika perlu
exit;
?>
