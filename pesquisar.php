<?php
include("conexao.php");

$termo = isset($_GET['termo']) ? $connect->real_escape_string($_GET['termo']) : '';

if ($termo != '') {
    $sql = "
        SELECT m.nome_medicamento, e.quantidade, c.nome_categoria
        FROM medicamentos m
        INNER JOIN estoque e ON m.id = e.medicamento_id
        INNER JOIN categorias c ON m.categoria_id = c.id
        WHERE m.nome_medicamento LIKE '%$termo%'
    ";
    $resultado = $connect->query($sql);

    if ($resultado->num_rows > 0) {
        echo "<table border='1' cellpadding='6' cellspacing='0' style='width:100%; text-align:center; border-collapse:collapse; margin-top:10px;'>";
        echo "<tr style='background:#00bfa6; color:#fff;'><th>Medicamento</th><th>Categoria</th><th>Quantidade</th></tr>";

        while ($row = $resultado->fetch_assoc()) {
            $cor = ($row['quantidade'] <= 5) ? "style='color:red; font-weight:bold;'" : "";
            echo "<tr>
                    <td>{$row['nome_medicamento']}</td>
                    <td>{$row['nome_categoria']}</td>
                    <td $cor>{$row['quantidade']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'>Nenhum medicamento encontrado!</p>";
    }
}
?>
