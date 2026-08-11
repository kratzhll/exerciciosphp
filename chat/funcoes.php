<?php 

// essa função lê as mensagens do arquivo mensagens.json e retorna um array de mensagens, ou um array vazio se o arquivo não existir
$lermensagens = function() {
    $arquivochat = 'mensagens.json';
    if (file_exists($arquivochat)) {
        $conteudo = file_get_contents($arquivochat);
        $dados = json_decode($conteudo, true);
        return is_array($dados) ? $dados : [];
    }
    return [];
};


 // essa funçao salva a mensagem no arquivo mensagens.json com uma array simples de usuario e mensagem, e se o arquivo nao existir ele cria um novo
$salvarmensagem = function($usuario, $mensagem) {
    $arquivochat = 'mensagens.json';
    $mensagens = [];
    if (file_exists($arquivochat)) {
        $conteudo = file_get_contents($arquivochat);
        $mensagens = json_decode($conteudo, true);
        if (!is_array($mensagens)) {
            $mensagens = [];
        }
    }
    $mensagens[] = ['usuario' => $usuario, 'mensagem' => $mensagem];
    file_put_contents($arquivochat, json_encode($mensagens));
};

// evita que o usuário envie mensagens vazias
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome']) && !empty($_POST['mensagem'])) {
    $salvarmensagem($_POST['nome'], $_POST['mensagem']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}