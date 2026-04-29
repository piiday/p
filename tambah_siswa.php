<?php
include 'config.php';

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $tgl = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO siswa (nama, nis, kelas, jurusan, tanggal_lahir, alamat) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nama, $nis, $kelas, $jurusan, $tgl, $alamat);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php?message=insert_success");
        exit;
    } else {
        $error = "Error: " . $stmt->error;
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa - SMKS Poncol</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        h1, h3 { color: #333; }
        form { background: white; padding: 20px; border-radius: 5px; width: 50%; margin: 0 auto; }
        input, textarea, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #28A745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .back { display: inline-block; margin-top: 15px; padding: 10px 15px; background: #007BFF; color: white; text-decoration: none; border-radius: 3px; }
        .back:hover { background: #0056b3; }
        .error { color: red; margin-top: 15px; }
    </style>
</head>
<body>
    <h1>SMKS PONCOL - Tambah Siswa</h1>
    <?php if (isset($error)) echo "<p class='error'>❌ $error</p>"; ?>
    <form method="POST" action="tambah_siswa.php">
        <h3>Form Tambah Siswa</h3>
        <input type="text" name="nama" placeholder="Nama Siswa" required>
        <input type="text" name="nis" placeholder="NIS" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <input type="date" name="tanggal_lahir">
        <textarea name="alamat" placeholder="Alamat" rows="3"></textarea>
        <button type="submit" name="tambah">Tambah Siswa</button>
        <a href="index.php" class="back">Kembali ke Daftar</a>
    </form>
</body>
</html>