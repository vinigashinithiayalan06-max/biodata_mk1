
<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>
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

        label {
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 9px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background-color: #2874a6;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">

        <label>Nama Pelajar:</label>
        <input type="text" name="nama" required>

        <label>No. Matrik:</label>
        <input type="text" name="matrik" required>

        <label>No. Kad Pengenalan:</label>
        <input type="text" name="ic" required>

        <label>Jantina:</label>
        <select name="jantina" required>
            <option value="">-- Pilih Jantina --</option>
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Kursus:</label>
        <input type="text" name="kursus" required>

        <label>Kelas:</label>
        <input type="text" name="kelas" required>

        <label>No. Telefon:</label>
        <input type="tel" name="telefon" required>

        <label>Alamat:</label>
        <textarea name="alamat" rows="3" required></textarea>

        <button type="submit">Hantar Biodata</button>

    </form>

</div>

</body>
</html>
