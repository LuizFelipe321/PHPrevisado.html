<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Cadastro de Produto</title>
</head>
<body>
 <h2>Cadastro de Produto</h2>
 <form action="" method="post">
  Nome: <input type="text" name="nome" required><br><br>
  Preço: <input type="number" name="preco" step="0.01" required><br><br>
  Quantidade: <input type="number" name="quantidade" step="1" required><br><br>
  Categoria: <input type="text" name="categoria" required><br><br>
  <button type="submit">Cadastrar</button>
  </form>
  <?php
  include "classes.php";
  $cadProduto = new Produto("","","","");
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $produto = $_POST['nome'];
   $preco = $_POST['preco'];
   $quantidade = $_POST['quantidade'];
   $categoria = $_POST['categoria'];
   $cadProduto->setProduto($produto);
   $cadProduto->setPreco($preco);
   $cadProduto->setQuantidade($quantidade);
   $cadProduto->setCategoria($categoria);
   $cadProduto->insereProduto();
  }
  ?>
 </body>
</html>