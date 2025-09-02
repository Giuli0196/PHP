<?php

    $fixo = $_POST['fixo'];
    $vendas = $_POST['vendas'];

    $comissao = $vendas * 0.04;
    $salario_final = $fixo + $comissao;

    echo "Salário fixo: R$ " . number_format($fixo, 2, ',', '.') . "<br>";
    echo "Comissão (4%): R$ " . number_format($comissao, 2, ',', '.') . "<br>";
    echo "<strong>Salário final: R$ " . number_format($salario_final, 2, ',', '.') . "</strong>";

?>