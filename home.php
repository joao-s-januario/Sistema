<div class="content">
    <p>Bem-vindo ao sistema Farmácia+. Use o menu lateral para navegar entre as seções.</p>

    <!-- 🔍 BARRA DE PESQUISA -->
    <div class="search-bar" style="margin-top: 25px;">
        <input type="text" id="searchInput" placeholder="Pesquisar medicamento no stock...">
    </div>
    <div id="resultados" style="margin-bottom: 25px;"></div>

    <div class="cards">
        <div class="card"><h3>Total de Medicamentos</h3><p><?php echo $totalMedicamentos ?? '—'; ?></p></div>
        <div class="card"><h3>Vendas de Hoje</h3><p><?php echo $vendasHoje ?? '—'; ?></p></div>
        <div class="card"><h3>Medicamentos em Falta</h3><p><?php echo $emFalta ?? '—'; ?></p></div>
        <div class="card"><h3>Clientes Atendidos</h3><p><?php echo $clientes ?? '—'; ?></p></div>
    </div>

    <h2 style="margin-top:40px;"> </h2>  
    <canvas id="graficoVendas" style="width:100%; max-width:700px; margin-top:15px;"></canvas> 
  

    <script>
   /* 📊 Gráfico de Vendas
    fetch("grafico_vendas.php")
        .then(response => response.json())
        .then(dados => {
            new Chart(document.getElementById("graficoVendas"), {
                type: "line",
                data: {
                    labels: dados.dias,
                    datasets: [{
                        label: "Vendas (Kz)",
                        data: dados.valores,
                        borderColor: "#1abc9c",
                        backgroundColor: "rgba(26,188,156,0.1)",
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: { scales: { y: { beginAtZero: true } } }
            });
        });
*/ 
    // 🔍 PESQUISA EM TEMPO REAL
    const searchInput = document.getElementById("searchInput");
    const resultadosDiv = document.getElementById("resultados");

    searchInput.addEventListener("keyup", function() {
        let termo = searchInput.value.trim();

        if (termo.length > 1) {
            fetch("pesquisar.php?termo=" + termo)
                .then(res => res.text())
                .then(data => resultadosDiv.innerHTML = data);
        } else {
            resultadosDiv.innerHTML = "";
        }
    });
    </script>
</div>
