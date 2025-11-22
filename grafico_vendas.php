<?php

header('Content-Type: application/json');

// Exemplo de dados (podes ligar à tabela de vendas futuramente)
$dias = ["Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"];
$valores = [2000, 3200, 1800, 2700, 3900, 2500, 4100];

echo json_encode([
    "dias" => $dias,
    "valores" => $valores
]);
?>
