<?php
$koneksi = new mysqli("localhost", "root", "", "todolistsyifa");

// Cek jika ID tidak dikirim
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);
$query = $koneksi->query("SELECT * FROM tugas WHERE id = $id");
$tugas = $query->fetch_assoc();

if (!$tugas) {
    echo "Data tidak ditemukan!";
    exit;
}

// Update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deskripsi = $_POST['deskripsi'];
    $prioritas = $_POST['prioritas'];

    $stmt = $koneksi->prepare("UPDATE tugas SET deskripsi=?, prioritas=? WHERE id=?");
    $stmt->bind_param("ssi", $deskripsi, $prioritas, $id);
    $stmt->execute();

    header("Location: page2.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #e0d4fd, #f5e5fc);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px 20px;
            margin: 0;
        }

        form {
            width: 100%;
            max-width: 500px;
            background-color: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #5e2b97;
        }

        label {
            font-weight: 600;
            margin-top: 12px;
            display: block;
            color: #333;
        }

        textarea, select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background-color: #fafafa;
            transition: border 0.3s;
        }

        textarea:focus,
        select:focus {
            outline: none;
            border-color: #a370f0;
            background-color: #fff;
        }

        button {
            margin-top: 24px;
            width: 100%;
            background: #a370f0;
            color: white;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #844cd6;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>✏️ Edit Tugas: <?= htmlspecialchars($tugas['nama_tugas']) ?></h2>

    <label for="deskripsi">Deskripsi:</label>
    <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($tugas['deskripsi']) ?></textarea>

    <label for="prioritas">Prioritas:</label>
    <select name="prioritas" required>
        <option value="Penting Mendesak" <?= $tugas['prioritas'] == 'Penting Mendesak' ? 'selected' : '' ?>>Penting Mendesak</option>
        <option value="Tidak Penting Mendesak" <?= $tugas['prioritas'] == 'Tidak Penting Mendesak' ? 'selected' : '' ?>>Tidak Penting Mendesak</option>
        <option value="Penting Tidak Mendesak" <?= $tugas['prioritas'] == 'Penting Tidak Mendesak' ? 'selected' : '' ?>>Penting Tidak Mendesak</option>
        <option value="Tidak Penting Tidak Mendesak" <?= $tugas['prioritas'] == 'Tidak Penting Tidak Mendesak' ? 'selected' : '' ?>>Tidak Penting Tidak Mendesak</option>
    </select>

    <button type="submit">💾 Simpan Perubahan</button>
</form>

</body>
</html>
