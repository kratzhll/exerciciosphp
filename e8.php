<?php
$json = '{Title: "The Cuckoos Calling", Author: "Robert Galbraith", Details: {Publisher: "Little Brown", Year: 2013}}';
$dados = json_decode($json, true);

echo "<strong>Título:</strong> " . htmlspecialchars($dados['Title']) . "<br>";
echo "<strong>Autor:</strong> " . htmlspecialchars($dados['Author']) . "<br>";
echo "<strong>Editora:</strong> " . htmlspecialchars($dados['Details']['Publisher']) . "<br>";
echo "<strong>Ano:</strong> " . htmlspecialchars($dados['Details']['Year']) . "<br>";
?>