<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar Produtos</title>
    <style>
        body {
            background-color: #0a1f44; 
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .search-header {
            text-align: center;
            margin-bottom: 30px;
            width: 100%;
            max-width: 600px;
        }

        h2 {
            color: #d4af37; 
            margin: 0 0 20px 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        form {
            display: flex;
            border: 1px solid #d4af37;
            border-radius: 25px; 
            overflow: hidden;
            background-color: #f5f5f5;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        input {
            flex-grow: 1;
            padding: 14px 20px;
            border: none;
            outline: none;
            background: transparent;
            color: #000000;
            font-size: 16px;
        }

        button {
            padding: 0 25px;
            background-color: #d4af37;
            color: #0a1f44;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: background 0.2s;
        }

        button:hover {
            background-color: #c19b2e;
        }

        .actions {
            margin-top: 15px;
            text-align: center;
        }

        .link-cadastro {
            color: #d4af37;
            text-decoration: none;
            font-size: 16px;
            opacity: 1.5;
        }

        .link-cadastro:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .results-container {
            width: 100%;
            max-width: 800px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #ffffff;
            margin-top: 10px;
        }

        th {
            color: #d4af37;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #d4af37;
            font-size: 16px;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3); 
            font-size: 15px;
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.05); 
        }

        .message {
            color: #ffffff;
            text-align: center;
            padding: 20px;
            font-size: 16px;
            border-bottom: 1px dashed #d4af37;
        }
    </style>
</head>
<body>

    <div class="search-header">
        <h2>Buscar Produtos</h2>
        <form method="post" action="">
            <input name="Buscar" type="text" placeholder="Digite o código do produto..." required>
            <button type="submit">Buscar</button>
        </form>
        <div class="actions">
            <a href="cadastro_produto.php" class="link-cadastro">>> Cadastrar outro produto <<</a>
        </div>
    </div>

    <div class="results-container">
        <?php 
        if (isset($_POST['Buscar'])) {
            include "conexao.php";
            
            $buscar = $_POST['Buscar'];
            global $conexao; 
            
            $buscar = mysqli_real_escape_string($conexao, $buscar);
            $query = "SELECT * FROM produto WHERE codigo LIKE '%$buscar%' OR nome LIKE '%$buscar%'";
            $sql = mysqli_query($conexao, $query);
            
            if ($sql) {
                $row = mysqli_num_rows($sql);
                if ($row > 0) {

                    echo "<table>";
                    echo "<thead>";
                    echo "<tr>";
                    echo "<th>Código</th>";
                    echo "<th>Nome do Produto</th>";
                    echo "<th>Descrição</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    
                    while ($l = mysqli_fetch_array($sql)) {
                        echo "<tr>";
                        echo "<td style='color: #d4af37; font-weight: bold;'>" . $l['codigo'] . "</td>";
                        echo "<td>" . $l['nome'] . "</td>";
                        echo "<td style='color: #a0b2d6;'>" . $l['descricao'] . "</td>";
                        echo "</tr>";
                    }
                    
                    echo "</tbody>";
                    echo "</table>";
                } else {
                    echo "<div class='message'>Nenhum resultado encontrado em sua busca.</div>"; 
                }
            } else {
                echo "<div class='message' style='color: #ff4d4d;'>Erro ao processar sua busca.</div>";
            }
        }
        ?>
    </div>

</body>
</html>