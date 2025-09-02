<?php

    $baseMaior = $_POST['baseMaior'];
    $baseMenor = $_POST['baseMenor'];
    $altura = $_POST['altura'];

    $area = (($baseMaior + $baseMenor) * $altura) / 2;

    echo "Base maior: $baseMaior<br>";
    echo "Base menor: $baseMenor<br>";
    echo "Altura: $altura<br>";
    echo "<strong>Área do trapézio: " . number_format($area, 2, ',', '.') . "</strong>";

?>