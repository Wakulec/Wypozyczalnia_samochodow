
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wypozyczalnia samochodow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

$conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");

if (!$conn) {
    die("Blad polaczenia z baza");
}

if (isset($_POST['dodaj'])) {

    $marka = $_POST['marka'];
    $model = $_POST['model'];
    $rok = $_POST['rok'];
    $paliwo = $_POST['paliwo'];
    $cena = $_POST['cena'];
    $zdjecie = $_POST['zdjecie'];

    $sql = "INSERT INTO samochody
    (marka, model, rok, paliwo, cena, zdjecie)
    VALUES
    ('$marka', '$model', '$rok', '$paliwo', '$cena', '$zdjecie')";

    mysqli_query($conn, $sql);
}

$sql = "SELECT * FROM samochody";
$result = mysqli_query($conn, $sql);

?>

<header>
    <h1>Wypozyczalnia samochodow</h1>
</header>

<nav>
    <a href="index.php">STRONA GLOWNA</a>
    <a href="lista_rezerwacji.php">LISTA REZERWACJI</a>
</nav>

<h2>Dodaj samochod</h2>

<form method="POST">

    <input type="text" name="marka" placeholder="Marka" required>

    <input type="text" name="model" placeholder="Model" required>

    <input type="number" name="rok" placeholder="Rok" required>

    <input type="text" name="paliwo" placeholder="Paliwo" required>

    <input type="number" name="cena" placeholder="Cena za dobe" required>

    <input type="text" name="zdjecie" placeholder="Np. bmw.jpg" required>

    <button type="submit" name="dodaj">Dodaj samochod</button>

</form>

<h2>Nasze samochody</h2>

<div class="samochody">

<?php

while ($row = mysqli_fetch_array($result)) {

?>

    <div class="auto">

        <img src="samochody/<?php echo $row['zdjecie']; ?>" width="250">

        <h3>
            <?php echo $row['marka'] . " " . $row['model']; ?>
        </h3>

        <p>Rok: <?php echo $row['rok']; ?></p>

        <p>Paliwo: <?php echo $row['paliwo']; ?></p>

        <p>Cena za dobe: <?php echo $row['cena']; ?> zl</p>

        <a href="rezerwacja.php?id=<?php echo $row['id']; ?>">
            <button>Zarezerwuj</button>
        </a>

    </div>

<?php

}

?>

</div>

<?php

mysqli_close($conn);

?>
</body>
</html>
