<?php

// echo "Hello World";


echo "<h1> Dados Enviados</h1>";

echo "=================================================";

echo "<p> <strong> Nome do Torcedor: </strong>" .$_POST['nameTorcedor']."</p>"; // fazer com concatenação
echo "<p><strong> CPF do Torcedor: </strong>" .$_POST['cpfTorcedor']."</p>";
echo "<p> <strong> Frequenta o estádio: </strong>" .$_POST['frequencia']."</p>";        

$socioTorcedor= isset($_POST['socio'])? $_POST['socio']: "Não";
echo "<p> <strong> É sócio torcedor: </strong>".$socioTorcedor."</p>";    

$camisaTorcedor= isset($_POST['camisa'])? $_POST['camisa']: "Não";
echo "<p> <strong> Possui camisa: </strong>".$camisaTorcedor."</p>";  
  

//echo "<p>Torcedor:  {$_POST['nome']}"

// var_dump(value: $_POST);
// var_dump(value: $_GET);



?>