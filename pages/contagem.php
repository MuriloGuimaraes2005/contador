<?php
$resultadorContagem = "";

for ($contador = 0; $contador <= 20 ; $contador=$contador+2) {
    $resultadorContagem = $resultadorContagem . "<li> $contador </li>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contagem de 0 a 20</title>
</head> 
<body>
    <h1>Contagem com FOR</h1>
    <ul>
     <?php echo $resultadorContagem; ?>
    </ul>
</body>
</html>