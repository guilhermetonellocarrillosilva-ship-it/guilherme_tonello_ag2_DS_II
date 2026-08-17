<?php
// O operador ?? "" garante que a variável fique vazia se o formulário não for enviado
$nome = $_POST['nome'] ?? "";
$idade = $_POST['idade'] ?? "";
$profissao = $_POST['profissao'] ?? ""; // Corrigido de 'profi' para 'profissao'
$salario = $_POST['sal'] ?? "";

echo "Nome: " . htmlspecialchars($nome) . "<br>";
echo "Idade: " . htmlspecialchars($idade) . "<br>";
echo "Profissão: " . htmlspecialchars($profissao) . "<br>";
echo "Salário: R$ " . htmlspecialchars($salario) . "<br>"; 
?>
