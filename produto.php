<?php
echo "Preço: ".$_GET['preco']. "<br>";
echo "Quantidade: ". $_GET['Quantidade']. "<br>";
$total = $_GET['Quantidade'] * $_GET['preco'];
echo "Total: ". $total;
?>
