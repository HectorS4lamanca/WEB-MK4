<!DOCTYPE html>
<html>
<head>
    <title>Kalendar</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        #calendar-container {
            text-align: center;
        }

        table {
            width: 80%;
            font-size: 18px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ccc;
        }

        td {
            border: 1px solid #aaa;
        }
    </style>
</head>
<body>
<div id="calendar-container">
    <h1>KALENDAR</h1>
    <form method="post" action="">
        <label for="bulan">Bulan:</label>
        <select name="bulan" id="bulan">
            <?php
            $bulan = [
                1 => "Januari",
                2 => "Febuari",
                3 => "Mac",
                4 => "April",
                5 => "Mei",
                6 => "Jun",
                7 => "Julai",
                8 => "Ogos",
                9 => "September",
                10 => "Oktober",
                11 => "November",
                12 => "Disember",
            ];

            foreach ($bulan as $key => $value) {
                echo "<option value='$key'>$value</option>";
            }
            ?>
        </select>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   
        <label for="tahun">Tahun: </label> 
        <input type="text" name="tahun" id="tahun" required>

        <input type="submit" name="generate" value="Cari">
    </form>

    <?php
    if (isset($_POST['generate'])) {
        $bulanDipilih = $_POST['bulan'];
        $tahunDipilih = $_POST['tahun'];

        $hariPertama = strtotime("$tahunDipilih-$bulanDipilih-01");

        $jumlahHari = date("t", $hariPertama);

        echo "<h2> " . $bulan[$bulanDipilih] . " $tahunDipilih</h2>";
        echo "<table border='5'>";
        echo "<tr><th>AHAD</th><th>ISNIN</th><th>SELASA</th><th>RABU</th><th>KHAMIS</th><th>JUMAAT</th><th>SABTU</th></tr>";

        for ($hari = 1; $hari <= $jumlahHari; $hari++) {
            $currentDayTimestamp = strtotime("$tahunDipilih-$bulanDipilih-$hari");
            $dayOfWeek = date("w", $currentDayTimestamp);

            if ($hari == 1) {
                echo "<tr>";
                for ($i = 0; $i < $dayOfWeek; $i++) {
                    echo "<td></td>";
                }
            }

            echo "<td>$hari</td>";

            if ($dayOfWeek == 6) {
                echo "</tr>";
            }
        }

        $lastDayOfWeek = date("w", strtotime("$tahunDipilih-$bulanDipilih-$jumlahHari"));
        for ($i = $lastDayOfWeek; $i < 6; $i++) {
            echo "<td></td>";
        }

        echo "</table>";
    }
    ?>
</div>
</body>
</html>
