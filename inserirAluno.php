<?php

include "conexao.php";

$turma = $_GET['turma'];
$nome = $_GET['nome'];
$email = $_GET['email'];

$insert = "insert into alunos value('', '$turma', '$nome', '$email')";

$conexao->query($insert);

if ($conexao->affected_rows == 1) {
    header("location: index.php?tela=aluno&msg=sucesso");
} else {
   
}

?>