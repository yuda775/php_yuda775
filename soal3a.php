<?php
// konfigurasi koneksi database, sesuaikan dengan lingkungan
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'testdb';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$search = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

$sql = "SELECT h.hobi, COUNT(DISTINCT p.id) AS jumlah_person
        FROM hobi h
        JOIN person p ON h.person_id = p.id";

if ($search) {
    $sql .= " WHERE h.hobi LIKE '%$search%'";
}

$sql .= " GROUP BY h.hobi
          ORDER BY jumlah_person DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>yuda775-soal 3a</title>
</head>
<body>

<form method="get" action="">
    <label for="search">Search by Hobi:</label>
    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" />
    <button type="submit">Search</button>
    <button type="button" onclick="window.location.href='?';">Reset</button>
</form>

<table border="1" cellpadding="8" cellspacing="0" style="margin-top:10px;">
    <thead>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['hobi']) . "</td>";
                echo "<td align='center'>" . $row['jumlah_person'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Tidak ada data hobi yang cocok dengan pencarian.</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>
</body>
</html>
