
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Lista rezerwacji</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
$conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");

$sql = "SELECT * FROM rezerwacje
INNER JOIN samochody
ON rezerwacje.samochod_id = samochody.id";

$result = mysqli_query($conn, $sql);
?>

<header>
    <h1>Lista rezerwacji</h1>
</header>

<nav>
    <a href="index.php">STRONA GLOWNA</a>
    <a href="lista_rezerwacji.php">LISTA REZERWACJI</a>
</nav>

<h2>Rezerwacje</h2>

<table>

<tr>
    <th>Samochod</th>
    <th>Klient</th>
    <th>E-mail</th>
    <th>Telefon</th>
    <th>Data od</th>
    <th>Data do</th>
    <th>Koszt</th>
</tr>

<?php
while ($row = mysqli_fetch_array($result)) {
?>

<tr>
    <td><?php echo $row['marka'] . " " . $row['model']; ?></td>
    <td><?php echo $row['imie']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['telefon']; ?></td>
    <td><?php echo $row['data_od']; ?></td>
    <td><?php echo $row['data_do']; ?></td>
    <td><?php echo $row['koszt']; ?> zl</td>
</tr>

<?php
}
?>

</table>

<?php
mysqli_close($conn);
?>
</body>
</html>
