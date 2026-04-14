<?php
// Koneksi PDO
$host = "localhost";
$db   = "db_kampus";
$user = "root";
$pass = "";

echo "<h2>Program Mahasiswa</h2>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<b>Koneksi berhasil!</b><br><br>";

    // ======================
    // 1. INSERT DATA
    // ======================
    $sqlInsert = "INSERT INTO mahasiswa (nama, jurusan) VALUES (?, ?)";
    $stmtInsert = $pdo->prepare($sqlInsert);

    $stmtInsert->execute(["Dina", "Informatika"]);
    $stmtInsert->execute(["Budi", "Sistem Informasi"]);

    echo "Data berhasil ditambahkan!<br><br>";

    // ======================
    // 2. UPDATE DATA
    // ======================
    $id = 4; // sesuaikan dengan ID yang ada
    $namaBaru = "Dina Safitri";
    $jurusanBaru = "Teknik Informatika";

    $sqlUpdate = "UPDATE mahasiswa SET nama = ?, jurusan = ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([$namaBaru, $jurusanBaru, $id]);

    echo "Baris terupdate: " . $stmtUpdate->rowCount() . "<br><br>";

    // ======================
    // 3. TAMPILKAN DATA
    // ======================
    $sqlSelect = "SELECT * FROM mahasiswa";
    $stmtSelect = $pdo->query($sqlSelect);

    echo "<h3>Data Mahasiswa</h3>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jurusan</th>
          </tr>";

    foreach ($stmtSelect as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['jurusan'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>