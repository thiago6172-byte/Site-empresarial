<?php
$localhost = "localhost";
$username = "root";
$pass = "";
$database = "empresa";

$conn = new mysqli($localhost, $username, $pass, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "SELECT resumo, descricao FROM novidades";
$result = $conn->query($sql);


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novidades - Le Régal</title>
    <link rel="stylesheet" href="style2.css">
    <script src="javae.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="paginap.html">Pagina Principal</a></li>
                <li><a href="sobree.html">Sobre</a></li>
                <li><a href="produtos.php">Produtos</a></li>
                <li><a href="novidadee.php">Novidades </a></li>
                <li><a href="contatoe.html">Contatos</a></li>
            </ul>
        </nav>
    </header><br><br>

       <div class="container">
        <h1> Nossas novidades</h1>
        </div><br><br>

    <main class="container-principal">
        <section class="container-leftp">
            <h2>🍽️ Novidades no Cardápio</h2>
            <p>Conheça os novos sabores que chegaram ao Le Régal:</p>
            <br>
            
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<article class='item-novidade'>";
                    echo "<h3>" . htmlspecialchars($row["resumo"]) . "</h3>";
                    echo "<p>" . htmlspecialchars($row["descricao"]) . "</p>";
                    echo "</article><hr style='border: 0.5px solid #634809; margin: 10px 0;'>";
                }
            } else {
                echo "<p>Em breve, novos pratos exclusivos!</p>";
            }
            ?>
        </section>
    </main>

    <form onsubmit="return enviar();" style="padding: 20px;">
        <h3>Reserva e Pagamento</h3>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome"><br><br>
        
        <label>Pagamento:</label>
        <input type="radio" id="pag1" name="pagamento" value="cartao" onclick="mostrarCampoCartao()">
        <label for="pag1">Cartão</label>
        
        <input type="radio" id="pag2" name="pagamento" value="boleto" onclick="mostrarCampoCartao()">
        <label for="pag2">Boleto</label><br><br>
        
        <div id="campo-cartao" style="display:none;">
            <label for="numCartao">Nº do Cartão:</label>
            <input type="text" id="numCartao" name="numCartao" maxlength="19"><br><br>
        </div>
        <input type="submit" value="Enviar">
    </form>

    <footer>
        <p>Copyright © 2024 - LDE - Todos os direitos reservados.</p>
    </footer>

<?php 
$conn->close(); 
?>
</body>
</html>