<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro - Brincos & Cia</title>
    <link rel="stylesheet" href="https://w3schools.com">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-content" style="max-width:600px; margin-top:40px;">
        <div class="w3-card-4 w3-white">
            
            <div class="w3-container w3-teal">
                <h2>Confirmação de Dados</h2>
                <p>Dados recebidos com sucesso!</p>
            </div>

            <div class="w3-container w3-padding-16">
                <?php
                // 1. Recebendo e armazenando os dados em variáveis
                $nomeCompleto = $_POST['nome1'];
                $idade        = $_POST['idade2'];
                $profissao    = $_POST['profissao3'];
                $salario      = $_POST['salario4'];
                $experiencia  = $_POST['experiencia5'];

                // 2. Apresentando as informações uma por linha
                echo "<ul class='w3-ul w3-border w3-round'>";
                echo "<li><strong>Nome:</strong> $nomeCompleto</li>";
                echo "<li><strong>Idade:</strong> $idade anos</li>";
                echo "<li><strong>Profissão:</strong> $profissao</li>";
                echo "<li><strong>Salário Pretendido:</strong> R$ " . number_format($salario, 2, ',', '.') . "</li>";
                echo "<li><strong>Experiência Anterior:</strong><br><p class='w3-text-gray'>$experiencia</p></li>";
                echo "</ul>";

                // 3. Exibindo a mensagem personalizada obrigatória
                echo "<div class='w3-panel w3-pale-teal w3-leftbar w3-border-teal w3-margin-top'>";
                echo "<h3>Mensagem do Sistema:</h3>";
                echo "<p>Olá, <strong>$nomeCompleto</strong>! Ficamos muito impressionados com sua trajetória como <strong>$profissao</strong>. A sua experiência prévia relatada em <em>\"$experiencia\"</em> agregará muito valor à equipe das Lojas Brincos e Companhia.</p>";
                echo "</div>";
                ?>

                <!-- 4. Botão para retornar ao formulário -->
                <p class="w3-center w3-margin-top">
                    <a href="cadastro.html" class="w3-button w3-teal w3-round-large">Voltar ao Formulário</a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>
