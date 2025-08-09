<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Váriaveis e constantes</title>
</head>
<body>
    <h1>Váriaveis</h1>
    <?php
    
    # Váriaveis deve ter o sifrão na frente
    $nome = "Antonio";
    $sobreNome = "Carnel";

    $sobreNome = "Costa";

    echo "O nome dele é $nome";
    ?>
    <h1>Constantes</h1>
    <?php 
    
    # Constante devemos escrever "const" e o nome em letras maiúsculas
    const PAIS = "Brasil";

    echo "Ele mora no " . PAIS;
    ?>

    <!-- Regras para indentificadores (váriaveis e constantes) 
    
    1 - Váriaveis sempre começam com $
    2 - O segundo pode ser letra ou o "_"
    3 - Aceita caracteres [a-z], [A-Z], [0-9] e [_]
    4 - Aceita caracteres da tabela ASCII a partir de 128 
    5 - Aceita caracteres como á, õ, ç
    6 - A linguagem é Case Sensitive em reação aos nomes, (o nome declarado deve ser igual ao para chamar)
    7 - Nomes especiais não podem ser usados ex: $this (ja foram reservados pela linguagem)
    
    -->

<!-- Essas váriaveis são guardada na memória do servidor não na do cliente porque o PHP roda no servidor -->
</body>
</html>