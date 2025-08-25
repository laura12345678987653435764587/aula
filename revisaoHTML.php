<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprendendo HTML</title>
</head>
<body>
    <!-- Atalho para inserir comentários Shift + Alt + A -->
    <h1>Título 1 - exemplo de H1</h1>
    <h2>Título 2 - exemplo de H2</h2>
    <h3>Título 3 - exemplo de H3</h3>
    
    <p>Lorem Ipsum is simply dummy text of the printing and
        typesetting industry. Lorem Ipsum has been the industry's 
        standard dummy text ever since the 1500s, when an unknown 
        printer took a galley of type and scrambled it to make a 
        type specimen book. It has survived not only five centuries, 
        but also the leap into electronic typesetting, 
        remaining essentially unchanged. It was popularised in the 
        1960s with the release of Letraset sheets containing 
        Lorem Ipsum passages, and more recently with desktop 
        publishing software like Aldus PageMaker including 
        versions of Lorem Ipsum.</p>
    
    <!-- Para maiores formatações de texto usar o site:
        https://www.w3schools.com/html/html_formatting.asp  -->
    
    <!-- tag para inserir imagens -->
    <img src="img/logo.png" alt="" width="300px" height="300px">

    <!-- lista não ordenada -->
     <ul>
        <li>Item 1 da lista;</li>
        <li>Item 2 da lista;</li>
        <li>Item 3 da lista;</li>
        <li>Item 4 da lista;</li>
     </ul>

     <!-- Lista ordenada -->
      <ol>
        <li>Item</li>
        <li>Item</li>
        <li>Item</li>
        <li>Item</li>
      </ol>

    <!-- Lista de descrição -->
     <dl>
        <dt>Item</dt>
        <dd>- descrição</dd>
        <dt>Item 2</dt>
        <dd>- descrição 2</dd>
     </dl>

    <!-- Tabelas -->

    <table>
        <!-- linha -->
        <tr>
            <!-- coluna -->
            <th>Nome</th>
            <th>Idade</th>
            <th>Nota</th>
        </tr>
        <tr>
            <th>Joaquim</th>
            <th>15 anos</th>
            <th>ND</th>
        </tr>
        <tr>
            <th>Maria</th>
            <th>15 anos</th>
            <th>ED</th>
        </tr>
    </table>
    
    <!-- link -->
     <a href="https://www.uol.com.br/" target="_blank" rel="noopener noreferrer">Clique aqui</a>

     <!-- criação de containers -->
      <div>
        <!-- coloque aqui os elementos que pertencem a ele... -->
      </div>
    
    <!-- tag formulários 
        post = envia dados de forma escondida (+seguro)
        get = envia dados pela URL 
        action="" - em branco envia os dados para a mesma página
        action="paginas/pag.php" - envia os dados para a página indicada  -->
        <form action="" method="post">
            <label for="">Nome:</label>
            <input type="text" name="nome" id="" placeholder="Digite seu nome:"> <!-- name identifica o campo -->
            <input type="number" name="idade" id="">
            <input type="submit" value="Enviar dados - POST">
        </form>

        <form action="" method="get">
            <input type="datetime" name="datanascimento" id="">
            <input type="email" name="emailusuario" id="">
            <input type="submit" value="Enviar dados - GET">
            <!-- caixa de seleção -->
            <select name="estadocivil" id="">
                <option value="">Selecione uma opção</option>
                <option value="solteiro">Solteiro</option>
                <option value="casado">Casado</option>
            </select>
        </form>
</body>
</html>