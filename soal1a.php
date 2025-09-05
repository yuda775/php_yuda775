<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yuda775-soal 1a</title>
</head>

<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['jumlah_baris']) && isset($_POST['jumlah_kolom'])) {
            $baris = intval($_POST['jumlah_baris']);
            $kolom = intval($_POST['jumlah_kolom']);

            // Menampilkan form berdasarkan jumlah baris dan kolom
            echo '<form action="" method="post">';
            echo '<input type="hidden" name="jumlah_baris" value="' . $baris . '">';
            echo '<input type="hidden" name="jumlah_kolom" value="' . $kolom . '">';
            for ($i = 1; $i <= $baris; $i++) {
                for ($j = 1; $j <= $kolom; $j++) {
                    echo '<label for="input' . $i . '_' . $j . '">' . $i . '.' . $j . ':</label> ';
                    echo '<input type="text" id="input' . $i . '_' . $j . '" name="input_' . $i . '_' . $j . '" required> ';
                }
                echo '<br><br>';
            }
            echo '<button type="submit" name="submit_form_baru">Submit</button>';
            echo '</form>';
        }
        if (isset($_POST['submit_form_baru'])) {
            // Contoh menerima data dari form baru
            $baris = intval($_POST['jumlah_baris']);
            $kolom = intval($_POST['jumlah_kolom']);
            echo "<h3>Data yang diinput:</h3>";
            for ($i = 1; $i <= $baris; $i++) {
                for ($j = 1; $j <= $kolom; $j++) {
                    $field_name = 'input_' . $i . '_' . $j;
                    if (isset($_POST[$field_name])) {
                        echo "Input $i.$j: " . htmlspecialchars($_POST[$field_name]) . "<br>";
                    }
                }
            }
        }
    } else {
        // Form input jumlah baris dan kolom awal
    ?>
        <form action="" method="post">
            <div>
                <label for="jumlah_baris">Inputkan Jumlah Baris:</label>
                <input type="number" id="jumlah_baris" name="jumlah_baris" required min="1">
            </div>
            <div>
                <label for="jumlah_kolom">Inputkan Jumlah Kolom:</label>
                <input type="number" id="jumlah_kolom" name="jumlah_kolom" required min="1">
            </div>
            <button type="submit">Submit</button>
        </form>
    <?php
    }
    ?>
</body>

</html>