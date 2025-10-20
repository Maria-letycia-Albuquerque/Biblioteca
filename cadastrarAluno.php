<h1>Cadastro de aluno</h1>

<?php 

if (isset($_GET['msg']) && $_GET['msg'] == 'sucesso') {
    echo "
        <div class='alert alert-success alert-dismissible fade show' role='alert'>
        O cadastro foi executado com sucesso!
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
    ";
}

?>

<form action="inserirAluno.php">
<input type="text" required name="nome" id="">
<input type="email" name="email" id="">
<input type="text" name="turma" id="">
<button>Cadastrar</button>
</form>

