<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$nome = filter_input(type: INPUT_POST, var_name: "nome", filter: FILTER_UNSAFE_RAW);
$valor = filter_input(type: INPUT_GET, var_name: "valor", filter: FILTER_VALIDATE_FLOAT);
$vip = filter_input(type: INPUT_GET, var_name: "vip", filter: FILTER_UNSAFE_RAW);
$desconto = "";
$sim ="";


if ($vip == "sim") {
   $desconto = $valor * 0.10;
   
   $mensagem = "<p> cliente => " . $_GET["nome"] . "</p>" .
   "<p> valor da compra => " . $_GET["valor"] . "</p>" .
   "<p> valor total => " .  $desconto;
  
}
 else {


    $mensagem = "<p> cliente => " . $_GET["nome"] . "</p>" .
   "<p> valor da compra => " . $_GET["valor"] . "</p>" .
   "<p> valor total => " .  $valor;
  
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>calculo de descont por vip</title>
</head>

<body>

    <div id="resultado">
        <h1>valor da compra</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>