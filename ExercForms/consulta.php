<?php
//print_r($_POST);


 $pdo = new PDO('mysql:host=localhost;dbname=bdaula','root','');


$sql = $pdo->prepare("SELECT * FROM `usuarios` WHERE email=? AND senha=?");


$sql->execute(array($_POST['email'], sha1($_POST['senha'])));


$dados = $sql->fetchAll(PDO::FETCH_ASSOC);

//print_r($dados);
if (empty($dados)) {
    session_start();
    $_SESSION['login'] = "<div class='alert alert-primary mt-2' role='alert'>
                            Usuário ou senha incorreto!!
                        </div>";
    header('location:login.php');
} else {
    session_start();
    $_SESSION['usuario'] = $dados[0]['email'];
    $_SESSION['nome'] = $dados[0]['nome'];
    header('location:adm.php');
}



?>