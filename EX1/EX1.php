<?php

    $custo = $_POST['custo'];
    $percentDistribuidor = 0;
    $percentImposto = 0;

    if ($custo <= 39999.99) {
        $percentDistribuidor = 5;
        $percentImposto = 0;
    } elseif ($custo >= 40000 && $custo <= 69999.99) {
        $percentDistribuidor = 10;
        $percentImposto = 15;
    } else {
        $percentDistribuidor = 15;
        $percentImposto = 20;
    }

    $preco = $custo + ($custo * $percentDistribuidor / 100) + ($custo * $percentImposto / 100);

    echo "<h2>Resultado</h2>";
    echo "Custo de fábrica: R$ " . number_format($custo, 2, ',', '.') . "<br>";
    echo "Distribuidor: $percentDistribuidor%<br>";
    echo "Impostos: $percentImposto%<br>";
    echo "<strong>Preço ao consumidor: R$ " . number_format($preco, 2, ',', '.') . "</strong>";

?>