<?php
// Koneksi PDO
$host = "localhost";
$db   = "db_kampus";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Koneksi berhasil!\n\n";

    // ======================
    // 1. INSERT DATA
    // ======================
    $sqlInsert = "INSERT INTO mahasiswa (nama, jurusan) VALUES (?, ?)";
    $stmtInsert = $pdo->prepare($sqlInsert);

    $stmtInsert->execute(["Dina", "Informatika"]);
    $stmtInsert->execute(["Budi", "Sistem Informasi"]);

    echo "Data berhasil ditambahkan!\n\n";

    // ======================
    // 2. UPDATE DATA
    // ======================
    $id = 1;
    $namaBaru = "Dina Safitri";
    $jurusanBaru = "Teknik Informatika";

    $sqlUpdate = "UPDATE mahasiswa SET nama = ?, jurusan = ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([$namaBaru, $jurusanBaru, $id]);

    echo "Baris terupdate: " . $stmtUpdate->rowCount() . "\n\n";

    // ======================
    // 3. TAMPILKAN DATA
    // ======================
    $sqlSelect = "SELECT * FROM mahasiswa";
    $stmtSelect = $pdo->query($sqlSelect);

    echo "Data Mahasiswa:\n";
    echo "-------------------------\n";

    foreach ($stmtSelect as $row) {
        echo "ID: " . $row['id'] . "\n";
        echo "Nama: " . $row['nama'] . "\n";
        echo "Jurusan: " . $row['jurusan'] . "\n";
        echo "-------------------------\n";
    }

} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>