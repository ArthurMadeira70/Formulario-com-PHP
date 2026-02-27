<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Curriculo</title>
</head>
<body>
    <form name="cadastro de login" method="post" action="cadastro.php">
        Nome Completo:<br>
        <input type="text" name="nome"><br><br>
        Data de Nascimento:<br>
        <input type="date" name="data"><br><br>
        Cidade Onde Reside<br>
        <input type="text" name="city" placeholder="Cidade-SP"><br><br>
        Escolaridade:<br>
        <input type="radio" name="escolaridade" value="Fundamental"> Ensino Fundamental Completo<br>
        <input type="radio" name="escolaridade" value="Médio"> Ensino Médio Completo<br>
        <input type="radio" name="escolaridade" value="Superior"> Ensino Superior Completo<br>
        Linguagem de Programação Favorita:<br>
        <input type="radio" name="php" value="PHP">PHP<br>
        <input type="radio" name="JS" value="JS">JS<br>
        <input type="radio" name="java" value="Java">JAVA<br><br>
        <button type="reset" value="Limpar Formulário">Limpar Formulário</button>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>