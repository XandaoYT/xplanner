<?php
function registrarLog($conn, $usuario_id, $acao, $descricao) {
    $stmt = $conn->prepare("INSERT INTO log_acoes (usuario_id, acao, descricao) VALUES (:usuario_id, :acao, :descricao)");
    $stmt->execute([
        ':usuario_id' => $usuario_id,
        ':acao' => $acao,
        ':descricao' => $descricao
    ]);
}
