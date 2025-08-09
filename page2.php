<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "todolistsyifa");

// Tambah tugas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = $_POST['nama_tugas'];
    $deskripsi = $_POST['deskripsi'];
    $prioritas = $_POST['prioritas'];
    $tanggal_deadline = $_POST['tanggal_deadline'];
    $status = $_POST['status'];

    $stmt = $koneksi->prepare("INSERT INTO tugas (nama_tugas, deskripsi, prioritas, tanggal_deadline, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $deskripsi, $prioritas, $tanggal_deadline, $status);
    $stmt->execute();

    header("Location: page2.php");
    exit;
}

// Ubah status tugas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $id = $_POST['id'];
    $status = isset($_POST['status']) ? 'Selesai' : 'Belum';

    $stmt = $koneksi->prepare("UPDATE tugas SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: tugas.php");
    exit;
}

// Ambil data tugas
$result = $koneksi->query("SELECT * FROM tugas ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List Syifa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #ccc;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #ab47bc;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: white;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 14px;
            text-align: center;
        }

        th {
            background-color: #eee;
        }

        a {
            text-decoration: none;
            margin: 0 5px;
        }

        .edit {
            color: #4a90e2;
        }

        .hapus {
            color: red;
        }
    </style>
</head>
<body>
    <h2>📋 Daftar Tugas</h2>

    <!-- Form Tambah Tugas -->
    <form method="POST">
        <label>Nama Tugas</label>
        <input type="text" name="nama_tugas" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3"></textarea>

        <label>Prioritas</label>
        <select name="prioritas">
            <option value="Penting Mendesak">Penting Mendesak</option>
            <option value="Tidak Penting Mendesak">Tidak Penting Mendesak</option>
            <option value="Penting Tidak Mendesak">Penting Tidak Mendesak</option>
            <option value="Tidak Penting Tidak Mendesak">Tidak Penting Tidak Mendesak</option>
        </select>

        <label>Tanggal Deadline</label>
        <input type="date" name="tanggal_deadline" required>

        <label>Status</label>
        <select name="status">
            <option value="Belum">Belum</option>
            <option value="Selesai">Selesai</option>
        </select>

        <button type="submit" name="tambah">➕ Tambah Tugas</button>
    </form>

<?php
$koneksi = new mysqli("localhost", "root", "", "todolistsyifa");
$result = $koneksi->query("SELECT * FROM tugas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tugas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f4f6f8;
        }

        h1 {
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #d1c4e9;
            color: #6a1b9a;
        }

        a.edit, a.hapus {
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 5px;
        }

        a.edit {
            background-color: #f1c40f;
            color: black;
        }

        a.hapus {
            background-color: #e74c3c;
            color: white;
        }

        label.status-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>No</th>
        <th>Nama Tugas</th>
        <th>Deskripsi</th>
        <th>Prioritas</th>
        <th>Tgl Deadline</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_tugas']) . "</td>";
            echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['prioritas']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tanggal_deadline']) . "</td>";

            $warna = $row['status'] === 'Selesai' ? 'blue' : 'red';

            echo "<td>
                <label class='status-label'>
                    <input type='checkbox' class='status-checkbox' data-id='{$row['id']}' " . ($row['status'] === 'Selesai' ? 'checked' : '') . ">
                    <span class='status-text' style='color: $warna; font-weight: bold;'>{$row['status']}</span>
                </label>
            </td>";

            echo "<td>
                    <a href='edit.php?id={$row['id']}' class='edit'>✏️ Edit</a>
                    <a href='hapus.php?id={$row['id']}' class='hapus' onclick='return confirm(\"Yakin hapus tugas?\")'>🗑️ Hapus</a>
                </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>Belum ada tugas</td></tr>";
    }
    ?>
    <!-- ... semua HTML sebelumnya ... -->

</table>

<script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const deadlineInput = document.querySelector("input[name='tanggal_deadline']");
        const today = new Date().toISOString().split('T')[0];
        const selectedDate = deadlineInput.value;

        if (selectedDate < today) {
            alert("❗Tanggal deadline tidak boleh sebelum hari ini!");
            e.preventDefault();
        }
    });
</script>
</body>
</html>

</table>

<script>
document.querySelectorAll('.status-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const id = this.getAttribute('data-id');
        const status = this.checked ? 'Selesai' : 'Belum';

        fetch('ubah_status_ajax.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}&status=${status}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.sukses) {
                const span = this.nextElementSibling;
                span.textContent = status;
                span.style.color = status === 'Selesai' ? 'blue' : 'red';
            }
        });
    });
});
</script>

</body>
</html>
