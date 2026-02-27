<?php
header('Content-Type: text/html; charset=UTF-8');
echo "<h3>Recuperando dados</h3>";

function limpar($dado) {
    $dado = trim($dado);
    $dado = stripslashes($dado);
    $dado = htmlspecialchars($dado);
    return $dado;
}

if (isset($_POST['nome'])) {
    $nome = limpar($_POST['nome']);
    echo "<h4>Nome:</h4> " . $nome . "<br>";
}

if (isset($_POST['data'])) {
    $data = limpar($_POST['data']);
    echo "<h4>Data de Nascimento:</h4> " . $data . "<br>";
}

if (isset($_POST['city'])) {
    $city = limpar($_POST['city']);
    echo "<h4>Cidade Onde Reside:</h4> " . $city . "<br>";
}


if (isset($_POST['escolaridade'])) {
    $esc = limpar($_POST['escolaridade']);
    echo "<h4>Nível de Escolaridade:</h4> " . $esc . "<br>";
}

echo "<h4>Linguagem Favorita:</h4>";

if (isset($_POST['php'])) {
    echo limpar($_POST['php']) . "<br>";
}

if (isset($_POST['JS'])) {
    echo limpar($_POST['JS']) . "<br>";
}

if (isset($_POST['java'])) {
    echo limpar($_POST['java']) . "<br>";
}

?>