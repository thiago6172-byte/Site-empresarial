<?php
// 1. Configurações de conexão
$localhost = "localhost";
$username = "root";
$pass = "";
$database = "empresa";

$conn = new mysqli($localhost, $username, $pass, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "SELECT nome, valor, qtdestoque, imagem FROM produtos";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <title>Nossos Produtos - Le Régal</title>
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

    <main>
        <div class="container">
        <h1> Nosso Cardápio</h1>
        </div><br><br>
        
        <div class="catalogo">
            <?php
            // 3. Loop para criar os cards dinamicamente (Slide 67)
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='produto'>";
                        // IMPORTANTE: A pasta imgBD deve existir com as imagens dentro
                       echo "<img src='imge/" . $row['imagem'] . "' alt='" . htmlspecialchars($row['nome']) . "'>";
                        echo "<h3>" . htmlspecialchars($row['nome']) . "</h3>";
                        echo "<p>Valor: <strong>R$ " . number_format($row['valor'], 2, ',', '.') . "</strong></p>";
                        echo "<p>Estoque: " . $row['qtdestoque'] . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p style='text-align:center;'>Nenhum produto cadastrado no momento.</p>";
            }
            ?>
        </div>
    </main>
    
    <footer>
        <p>Copyright © 2024 - LDE - Todos os direitos reservados.</p>
    </footer>

    <?php 
  
    $conn->close(); 
    ?>
</body>
</html>


    