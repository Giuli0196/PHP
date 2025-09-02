<?php

    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];
    $taxa = 0;

    if ($tipo == 1) {
        $descricao = "Poupança";
        $taxa = 0.03; // 3%
    } elseif ($tipo == 2) {
        $descricao = "Fundos de renda fixa";
        $taxa = 0.04; // 4%
    }

    $valor_corrigido = $valor + ($valor * $taxa);

    echo "<h2>Resultado</h2>";
    echo "Tipo de investimento: $descricao<br>";
    echo "Valor inicial: R$ " . number_format($valor, 2, ',', '.') . "<br>";
    echo "Rendimento mensal: " . ($taxa * 100) . "%<br>";
    echo "<strong>Valor corrigido: R$ " . number_format($valor_corrigido, 2, ',', '.') . "</strong>";

?>