<?php
    $aAlunos = Array(
        Array('nome' => "Marcos", 'notas' => Array(8, 9, 7)),
        Array('nome' => "Maria", 'notas' => Array(8, 10, 7)),
    );
    $sJSON = json_encode($aAlunos);
    $aAlunos = json_decode($sJSON, true);
    
    foreach($aAlunos as $valor){
        echo $valor['nome'] . ': ';
        echo implode(',', $valor['notas']) . '<br>'; 
    }

    define('ENTER',' ');

    $sJSON = '[{"nome":"Marcos","notas":[8,9,7]},
    {"nome":"Maria","notas":[8,10,7]}]';

    FILE_PUT_CONTENTS('arquivo.txt', $sJSON . ENTER,FILE_APPEND);
    $sConteudo = trim(FILE_GET_CONTENTS('arquivo.txt'));
    $aLinhas = explode(ENTER, $sConteudo);
    foreach($aLinhas as $valor){
        echo $valor . '<br>';
    }
    
    $aAlunos = json_decode($sJSON, true);
    
    foreach($aAlunos as $valor){
        echo $valor['nome'] . ': ';
        echo implode(', ', $valor['notas']) . '<br>';
    }

    date_default_timezone_set('America/Sao_Paulo');
    echo date('d/m/Y H:i:s') . '<br>';

    $timestamp = time();
    echo date('d/m/Y H:i', $timestamp) . '<br>';

?>