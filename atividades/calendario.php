<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<?php include("../conexao.php"); ?>
<?php include("../includes/verificar-autenticacao.php"); ?>
<?php include("../includes/header.php"); ?>

<h2>Calendário de Atividades</h2>
<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');
    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        events: [
            <?php
            $stmt = $conn->query("SELECT id, descricao, data_inicio, data_fim FROM atividades");
            while ($a = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "{
                    title: '" . addslashes($a['descricao']) . "',
                    start: '" . $a['data_inicio'] . "',
                    end: '" . $a['data_fim'] . "'
                },";
            }
            ?>
        ]
    });
    calendar.render();
});
</script>

<style>
#calendar {
    max-width: 1000px;
    margin: 30px auto;
}
</style>

<?php include("../includes/footer.php"); ?>
