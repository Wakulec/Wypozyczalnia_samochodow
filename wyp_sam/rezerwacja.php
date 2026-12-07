
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rezerwacja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
$conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");

$id = $_GET['id'];

$sql = "SELECT * FROM samochody WHERE id = $id";
$result = mysqli_query($conn, $sql);
$auto = mysqli_fetch_array($result);

$komunikat = "";

if (isset($_POST['rezerwuj'])) {

    $imie = $_POST['imie'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $data_od = $_POST['data_od'];
    $data_do = $_POST['data_do'];

    if ($data_od < date("Y-m-d")) {

        $komunikat = "Data nie moze byc z przeszlosci";

    } elseif ($data_od > $data_do) {

        $komunikat = "Nieprawidlowe daty";

    } else {

        $sql = "SELECT * FROM rezerwacje
        WHERE samochod_id = $id
        AND NOT (data_do < '$data_od' OR data_od > '$data_do')";

        $result2 = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result2) > 0) {

            $komunikat = "Samochod jest zajety";

        } else {

            $dni = (strtotime($data_do) - strtotime($data_od)) / 86400 + 1;

            $koszt = $dni * $auto['cena'];

            $sql = "INSERT INTO rezerwacje
            (samochod_id, imie, email, telefon, data_od, data_do, koszt)
            VALUES
            ('$id', '$imie', '$email', '$telefon', '$data_od', '$data_do', '$koszt')";

            mysqli_query($conn, $sql);

            $komunikat = "Rezerwacja zapisana!<br>
            Samochod: " . $auto['marka'] . " " . $auto['model'] . "<br>
            Termin: $data_od - $data_do<br>
            Liczba dni: $dni<br>
            Koszt: $koszt zl";
        }
    }
}
?>

<header>
    <h1>Rezerwacja samochodu</h1>
</header>

<nav>
    <a href="index.php">STRONA GLOWNA</a>
    <a href="lista_rezerwacji.php">LISTA REZERWACJI</a>
</nav>

<h2>Wybrany samochod</h2>

<div class="auto">

    <img src="samochody/<?php echo $auto['zdjecie']; ?>" width="250">

    <h3><?php echo $auto['marka'] . " " . $auto['model']; ?></h3>

    <p>Cena za dobe: <?php echo $auto['cena']; ?> zl</p>

</div>

<h2>Formularz rezerwacji</h2>

<form method="POST">

    <input type="text" name="imie" placeholder="Imie i nazwisko" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="text" name="telefon" placeholder="Telefon" required>

    Data od:
    <input type="date" name="data_od" required>

    Data do:
    <input type="date" name="data_do" required>

    <button type="submit" name="rezerwuj">Zarezerwuj</button>

</form>

<p class="komunikat">
    <?php echo $komunikat; ?>
</p>

<?php
mysqli_close($conn);
?>
</body>
</html>
