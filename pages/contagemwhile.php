<?php
$contador = 0;
$resultadorContagem = "";

while ($contador <= 20) { 
    //$resultadorContagem = $resultadorContagem . "<li> $contador </li>";
    $resultadorContagem .="<li> $contador </li>";
    $contador+=2 ;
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
    <h1>Contagem com While</h1>
    <ul>
     <?php echo $resultadorContagem; ?>
    </ul>
</body>
</html>