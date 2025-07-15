<?php
require_once "../includes/header.php";
require_once "../conexao.php";

// Filtros
$filtroUsuario = $_GET['usuario'] ?? '';
$filtroCliente = $_GET['cliente'] ?? '';
$filtroStatus = $_GET['status'] ?? '';

// Buscar dados filtrados
$sqlUsuarios = "SELECT * FROM usuarios WHERE nome LIKE ?";
$usuarios = $conn->prepare($sqlUsuarios);
$usuarios->execute(["%$filtroUsuario%"]);
$usuarios = $usuarios->fetchAll();

$sqlContratos = "SELECT * FROM contratos WHERE cliente LIKE ?";
$contratos = $conn->prepare($sqlContratos);
$contratos->execute(["%$filtroCliente%"]);
$contratos = $contratos->fetchAll();

$sqlAtividades = "
    SELECT a.*, u.nome AS usuario, c.cliente AS contrato 
    FROM atividades a 
    JOIN usuarios u ON a.usuario_id = u.id_usuario 
    JOIN contratos c ON a.contrato_id = c.id_contrato
    WHERE a.status LIKE ?
";
$atividades = $conn->prepare($sqlAtividades);
$atividades->execute(["%$filtroStatus%"]);
$atividades = $atividades->fetchAll();
?>

<main class="main-content">
  <h1>⚙️ Gerenciar Dados</h1>

  <!-- USUÁRIOS -->
  <section class="box">
    <div class="section-header">
      <h2>👥 Usuários</h2>
      <a href="cadastrar.php" class="btn-add">+ Novo Usuário</a>
    </div>

    <form method="get" class="filtros">
      <input type="text" name="usuario" placeholder="Filtrar por nome" value="<?= htmlspecialchars($filtroUsuario) ?>">
      <button type="submit">🔍 Buscar</button>
    </form>

    <a href="exportar-usuarios.php" class="btn-export">📤 Exportar Usuários</a>

    <table>
      <thead>
        <tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= $u['id_usuario'] ?></td>
            <td><?= $u['nome'] ?></td>
            <td><?= $u['email'] ?></td>
            <td>
              <a href="editar.php?id=<?= $u['id_usuario'] ?>">✏️</a>
              <a href="excluir.php?id=<?= $u['id_usuario'] ?>" onclick="return confirm('Excluir?')">🗑️</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <!-- CONTRATOS -->
  <section class="box">
    <div class="section-header">
      <h2>📄 Contratos</h2>
      <a href="../contratos/cadastrar.php" class="btn-add">+ Novo Contrato</a>
    </div>

    <form method="get" class="filtros">
      <input type="text" name="cliente" placeholder="Filtrar por cliente" value="<?= htmlspecialchars($filtroCliente) ?>">
      <button type="submit">🔍 Buscar</button>
    </form>

    <a href="../contratos/exportar-contratos.php" class="btn-export">📤 Exportar Contratos</a>

    <table>
      <thead>
        <tr><th>ID</th><th>Cliente</th><th>Início</th><th>Fim</th><th>Status</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($contratos as $c): ?>
          <tr>
            <td><?= $c['id_contrato'] ?></td>
            <td><?= $c['cliente'] ?></td>
            <td><?= $c['data_inicio'] ?></td>
            <td><?= $c['data_fim'] ?></td>
            <td><?= ucfirst($c['status']) ?></td>
            <td>
              <a href="../contratos/editar.php?id=<?= $c['id_contrato'] ?>">✏️</a>
              <a href="../contratos/excluir.php?id=<?= $c['id_contrato'] ?>" onclick="return confirm('Excluir contrato?')">🗑️</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <!-- ATIVIDADES -->
  <section class="box">
    <div class="section-header">
      <h2>✅ Atividades</h2>
      <a href="../atividades/cadastrar.php" class="btn-add">+ Nova Atividade</a>
    </div>

    <form method="get" class="filtros">
      <select name="status">
        <option value="">Todos os status</option>
        <option value="pendente" <?= $filtroStatus == 'pendente' ? 'selected' : '' ?>>Pendente</option>
        <option value="em andamento" <?= $filtroStatus == 'em andamento' ? 'selected' : '' ?>>Em Andamento</option>
        <option value="concluida" <?= $filtroStatus == 'concluida' ? 'selected' : '' ?>>Concluída</option>
      </select>
      <button type="submit">🔍 Filtrar</button>
    </form>

    <a href="../atividades/exportar-atividades.php" class="btn-export">📤 Exportar Atividades</a>

    <table>
      <thead>
        <tr><th>ID</th><th>Título</th><th>Usuário</th><th>Contrato</th><th>Status</th><th>Início</th><th>Fim</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($atividades as $a): ?>
          <tr>
            <td><?= $a['id_atividade'] ?></td>
            <td><?= $a['titulo'] ?></td>
            <td><?= $a['usuario'] ?></td>
            <td><?= $a['contrato'] ?></td>
            <td><?= ucfirst($a['status']) ?></td>
            <td><?= $a['data_inicio'] ?></td>
            <td><?= $a['data_fim'] ?></td>
            <td>
              <a href="../atividades/editar.php?id=<?= $a['id_atividade'] ?>">✏️</a>
              <a href="../atividades/excluir.php?id=<?= $a['id_atividade'] ?>" onclick="return confirm('Excluir atividade?')">🗑️</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <!-- GRÁFICO RESUMO -->
  <section class="box">
    <h2>📊 Resumo de Atividades</h2>
    <?php
      $contPend = 0; $contAndamento = 0; $contConcluida = 0;
      foreach ($atividades as $a) {
        if ($a['status'] === 'pendente') $contPend++;
        if ($a['status'] === 'em andamento') $contAndamento++;
        if ($a['status'] === 'concluida') $contConcluida++;
      }
    ?>
    <ul class="grafico">
      <li>⏳ Pendentes: <strong><?= $contPend ?></strong></li>
      <li>🚧 Em Andamento: <strong><?= $contAndamento ?></strong></li>
      <li>✅ Concluídas: <strong><?= $contConcluida ?></strong></li>
    </ul>
  </section>
</main>

<?php require_once "../includes/footer.php"; ?>
