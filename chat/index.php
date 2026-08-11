<?php 
require_once './funcoes.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Chat da Turma</title>
</head>
<body>

<h2>Chat da Turma</h2>

<form method="POST">
  <label for="nome">Nome:</label>
  <input type="text" id="nome" name="nome" placeholder="Seu nome" required><br><br>

  <label for="mensagem">Mensagem:</label>
  <input type="text" id="mensagem" name="mensagem" placeholder="Sua mensagem" required>

  <button type="submit">Enviar</button>
</form>

<hr>
<h3>Mensagens:</h3>


<!-- exibe as mensagens salvas no arquivo mensagens.json -->
<div class="mensagens"> 
    <?php if ($mensagens = $lermensagens()): ?>
        <?php foreach ($mensagens as $m): ?>
            <p><strong><?= htmlspecialchars($m['usuario']) ?>:</strong> <?= htmlspecialchars($m['mensagem']) ?></p>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p><em>Nenhuma mensagem ainda, ou o histórico foi deletado manualmente.</em></p>
    <?php endif; ?>
    
</div>

</body>
</html>