<?php
session_start();
include("conexao.php");

// Verifica se o usuário está logado
if (!isset($_SESSION['nome'])) {
    header("Location:login.php");
    exit;
}

$usuario = $_SESSION['nome'];

// Consultas principais (dados rápidos)
$totalMedicamentos = $connect->query("SELECT COUNT(*) AS total FROM medicamentos")->fetch_assoc()['total'] ?? 0;
$emFalta = $connect->query("SELECT COUNT(*) AS total FROM estoque WHERE quantidade <= 5")->fetch_assoc()['total'] ?? 0;
$vendasHoje = rand(20, 80);
$clientes = rand(50, 200);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema de Farmácia</title>
    <link rel="stylesheet" href="style.css"> 
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- MENU LATERAL -->
    <div class="sidebar">
        <h2>Farmácia+</h2>
        <a href="#" data-page="home" class="ativo">🏠 Menu principal</a>
        <a href="#" data-page="medicamentos">💊 Medicamentos</a>
        <a href="#" data-page="vendas">💰 Vendas</a>
        <a href="#" data-page="funcionarios">👥 Funcionários</a>
        <a href="#" data-page="relatorios">🧾 Relatórios</a>
        <a href="#" data-page="configuracoes">⚙️ Configurações</a>
    </div>

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="main-content">
        
        <div class="header">
            <h1>Bem-vindo(a), <?php echo htmlspecialchars($usuario); ?>!</h1>
            <div class="user-info">
                <span><?php echo htmlspecialchars($usuario); ?></span>
                <form action="logout.php" method="post">
                    <button type="submit" class="logout-btn">Sair</button>
                </form>
            </div>
        </div>

        <!-- CONTEÚDO DINÂMICO -->
        <div id="conteudo-dinamico">
            <?php header("Location:dashboard.php"); ?>
        </div>
    </div>

    <script>
    // 🔄 Navegação dinâmica
    document.querySelectorAll(".sidebar a").forEach(link => {
        link.addEventListener("click", e => {
            e.preventDefault();
            const pagina = link.getAttribute("data-page");

            // Atualiza o item ativo
            document.querySelectorAll(".sidebar a").forEach(a => a.classList.remove("ativo"));
            link.classList.add("ativo");

            // Carrega o conteúdo via AJAX
            fetch(pagina + ".php")
                .then(res => res.text())
                .then(html => {
                    document.getElementById("conteudo-dinamico").innerHTML = html;
                })
                .catch(() => {
                    document.getElementById("conteudo-dinamico").innerHTML = "<p>Erro ao carregar a página.</p>";
                });
        });
    });
    </script>

</body>
</html>
