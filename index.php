<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SMKS Poncol - Data Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ccc; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn {
            padding: 5px 10px;
            margin: 0 2px;
            text-decoration: none;
            color: white;
            border-radius: 3px;
        }
        .edit { background-color: #FFC107; }
        .delete { background-color: #DC3545; }
        .tambah { background-color: #28A745; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>SMKS PONCOL - Data Siswa</h1>

    <?php
    if (isset($_GET['message'])) {
        if ($_GET['message'] == 'insert_success') {
            echo "<div class='message success'>✅ Data siswa berhasil ditambahkan!</div>";
        } elseif ($_GET['message'] == 'update_success') {
            echo "<div class='message success'>✅ Data siswa berhasil diperbarui!</div>";
        } elseif ($_GET['message'] == 'delete_success') {
            echo "<div class='message success'>✅ Data siswa berhasil dihapus!</div>";
        } elseif ($_GET['message'] == 'delete_error') {
            echo "<div class='message error'>❌ Gagal menghapus data siswa.</div>";
        }
    }
    ?>
    <a href="tambah_siswa.php" class="btn tambah" style="margin-bottom: 20px;">+ Tambah Siswa Baru</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Tgl Lahir</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        include 'config.php';

        $result = $conn->query("SELECT * FROM siswa ORDER BY nama");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['nis']}</td>
                    <td>{$row['kelas']}</td>
                    <td>{$row['jurusan']}</td>
                    <td>" . ($row['tanggal_lahir'] ? date('d-m-Y', strtotime($row['tanggal_lahir'])) : '-') . "</td>
                    <td>{$row['alamat']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}' class='btn edit'>Edit</a>
                        <a href='hapus_siswa.php?id={$row['id']}' class='btn delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>Tidak ada data siswa.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>