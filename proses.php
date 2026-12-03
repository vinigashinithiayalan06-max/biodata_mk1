
<?php

// Start the session
session_start();

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Store student biodata in SESSION
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['matrik'] = $_POST['matrik'];
    $_SESSION['ic'] = $_POST['ic'];
    $_SESSION['jantina'] = $_POST['jantina'];
    $_SESSION['kursus'] = $_POST['kursus'];
    $_SESSION['kelas'] = $_POST['kelas'];
    $_SESSION['telefon'] = $_POST['telefon'];
    $_SESSION['alamat'] = $_POST['alamat'];

    // Go to the display page
    header("Location: papar.php");
    exit();

} else {
    // If the page is opened directly
    header("Location: index.php");
    exit();
}

?>
