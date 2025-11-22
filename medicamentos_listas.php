<?php
include("conexao.php");

$sql = "
SELECT 
    m.id,
    m.nome_medicamento,
    c.nome_categoria AS categoria,
    f.nome_fornecedor AS fornecedor,
    m.preco_compra,
    m.preco_venda,
    m.data_validade,
    m.descricao
FROM medicamentos m
LEFT JOIN categorias c ON m.categoria_id = c.id
LEFT JOIN fornecedores f ON m.fornecedor_id = f.id
ORDER BY m.nome_medicamento ASC
";

$result = $connect->query($sql);

if ($result->num_rows > 0):
?>
    <h2>💊 Lista de Medicamentos</h2>
    <table boorder="0" cellpadding="8" style="width:100%; border-collapse:collapse; margin-top:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
        <thead style="background:#1abc9c; color:white;">
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Fornecedor</th>
                <th>Preço Compra (Kz)</th>
                <th>Preço Venda (Kz)</th>
                <th>Validade</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody style="background:#fff; text-align:center;">
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nome_medicamento']); ?></td>
                <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                <td><?php echo htmlspecialchars($row['fornecedor']); ?></td>
                <td><?php echo number_format($row['preco_compra'], 2, ',', '.'); ?></td>
                <td><?php echo number_format($row['preco_venda'], 2, ',', '.'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['data_validade'])); ?></td>
                <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                <td>
                    <button class="btnAdd" style="padding:6px 12px;">Editar</button> 
                    <button class="logout-btn" style="padding:6px 12px;">Remover</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php
else:
    echo "<p style='margin-top:20px; color:#555;'>Nenhum medicamento encontrado no estoque.</p>";
endif;

$connect->close();
?>
