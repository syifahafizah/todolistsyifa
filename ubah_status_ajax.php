<?php
$koneksi = new mysqli("localhost", "root", "", "todolistsyifa");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $koneksi->prepare("UPDATE tugas SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo json_encode(["sukses" => true]);
    } else {
        echo json_encode(["sukses" => false, "error" => "Gagal update status"]);
    }
}
?>
