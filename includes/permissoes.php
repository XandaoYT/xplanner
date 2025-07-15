<?php
function isAdmin() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

function isUsuarioComum() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'usuario';
}
