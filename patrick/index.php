<?php
include "conexao.php";
$nome = $_POST["nome"];
$idade = $_POST["idade"];
$sexo = $_POST["sexo"];
$data_nascimento = $_POST["data_nascimento"];
$cpf = $_POST["cpf"];
$telefone = $_POST["telefone"];
$endereço = $_POST["endereco"];
$sintomas = $_POST["sintomas"];
$incio_sintomas = $_POST["inicio_sintomas"];
$medicamentos = $_POST["medicamentos"];
$alergias = $_POST["alergias"];
$pressao = $_POST["pressao"];
$temperatura = $_POST["temperatura"];
$frequencia_cardiaca = $_POST["frequencia_cardiaca"];
$saruracao = $_POST["saturacao"];
$observacoes = $_POST["observacoes"];






sql = "INSERT INTO triagem(nome, idade, sexo, data_nascimento, cpf, telefone, endereco, sintomas, incio_sintomas, doencas_preexistentes, medicamentos, alergias, pressao, temperatura, frequencia_cardiaca, saturacao, observacoes)
 )VALUES('$nome', '$idade', '$sexo', '$data_nascimento', '$cpf', '$telefone', '$endereco', '$sintomas', '$inicio_sintomas', '$doencas_preexistentes', '$medicamentos', '$alergias', '$pressao', '$temperatura', '$frequencia_cardiaca', '$saturacao', '$observacoes')";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paciente Cdastrado</title>
</head>
<body>
    <div class="container">
        <?php
        if ($coon ->query($sql) == TRUE) {
            echo "<h2>Paciente Cadastrado com Sucesso</
            h2>";
            echo"<div class='paciente'></div";
            echo"<b>Nome: </b> $nome<br>";
            echo"<b>Idade: </b> $nome<br>";
            echo"<b>Sexo: </b> $nome<br>";
            echo"<b>Data de Nascimento: </b> $nome<br>";
            echo"<b>CPF: </b> $nome<br>";
            echo"<b>Telefone: </b> $nome<br>";
            echo"<b>Endereço: </b> $nome<br>";
            echo"<b>Sintomas: </b> $nome<br>";
            echo"<b>Inicio dos Sintomas: </b> $nome<br>";
            echo"<b>Doenças pré-existentes: </b> $nome<br>";
            echo"<b>Uso de Medicamentos: </b> $nome<br>";
            echo"Alergia: </b> $nome<br>";
            echo"Pressao Arterial: </b> $nome<br>";
            echo"Temperatura: </b> $nome<br>";
            echo"Frequencia Cardiaca: </b> $nome<br>";
            echo"Saturaçao: </b> $nome<br>";



        }else{
            echo"<p> Erro ao Cadastrar Paciente" .
            $coon->error . "</p>";

        }
        $coon->close();    # code...
        
    

        ?>

    </div>
</body>
</html>