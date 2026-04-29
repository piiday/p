<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM siswa WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("Data tidak ditemukan.");
    }
    $stmt->close();
} else {
    header("Location: index.php");
    exit;
}

// Proses Update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $tgl = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE siswa SET nama=?, nis=?, kelas=?, jurusan=?, tanggal_lahir=?, alamat=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $nama, $nis, $kelas, $jurusan, $tgl, $alamat, $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php?message=update_success");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . $stmt->error;
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa - SMKS Poncol</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { background: white; padding: 15px; border-radius: 5px; width: 50%; }
        input, textarea, button { padding: 8px; margin: 5px 0; width: 100%; }
        button { background: #007BFF; color: white; border: none; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Edit Data Siswa</h2>
    <?php if (isset($error)) echo "<p class='error'>❌ $error</p>"; ?>

    <form method="POST">
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
        <input type="text" name="nis" value="<?= htmlspecialchars($row['nis']) ?>" required>
        <input type="text" name="kelas" value="<?= htmlspecialchars($row['kelas']) ?>" required>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($row['jurusan']) ?>" required>
        <input type="date" name="tanggal_lahir" value="<?= $row['tanggal_lahir'] ?>">
        <textarea name="alamat" placeholder="Alamat"><?= htmlspecialchars($row['alamat']) ?></textarea>
        <button type="submit" name="update">Perbarui</button>
        <a href="index.php" style="margin-left: 10px;">Kembali</a>
    </form>
</body>
</html>