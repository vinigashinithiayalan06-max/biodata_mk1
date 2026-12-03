
<?php

// Start the session
session_start();

// Check whether biodata exists
if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata Pelajar</title>

    <style>
        body {
            font-family: Arial;
            background-color: #eaf2f8;
        }

        .container {
            width: 450px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #2874a6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        td:first-child {
            font-weight: bold;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            background: #2874a6;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Biodata Pelajar</h2>

    <table>

        <tr>
            <td>Nama Pelajar</td>
            <td><?php echo htmlspecialchars($_SESSION['nama']); ?></td>
        </tr>

        <tr>
            <td>No. Matrik</td>
            <td><?php echo htmlspecialchars($_SESSION['matrik']); ?></td>
        </tr>

        <tr>
            <td>No. Kad Pengenalan</td>
            <td><?php echo htmlspecialchars($_SESSION['ic']); ?></td>
        </tr>

        <tr>
            <td>Jantina</td>
            <td><?php echo htmlspecialchars($_SESSION['jantina']); ?></td>
        </tr>

        <tr>
            <td>Kursus</td>
            <td><?php echo htmlspecialchars($_SESSION['kursus']); ?></td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td><?php echo htmlspecialchars($_SESSION['kelas']); ?></td>
        </tr>

        <tr>
            <td>No. Telefon</td>
            <td><?php echo htmlspecialchars($_SESSION['telefon']); ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td><?php echo htmlspecialchars($_SESSION['alamat']); ?></td>
        </tr>

    </table>

    <a href="index.php">Kembali ke Borang</a>

</div>

</body>
</html>
