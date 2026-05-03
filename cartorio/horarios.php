<?php
include("conexao.php");

$titulo = "Horário do Cartório";
include("includes/header.php");

// Buscar horários do banco
$sql = "SELECT * FROM horarios WHERE ativo = 1 ORDER BY dia_semana, abertura";
$resultado = mysqli_query($conexao, $sql);

$horariosPorDia = [];
while($linha = mysqli_fetch_assoc($resultado)) {
    $diaSemana = $linha['dia_semana'];
    $horariosPorDia[$diaSemana][] = [
        'abertura' => date('H:i', strtotime($linha['abertura'])),
        'fechamento' => date('H:i', strtotime($linha['fechamento']))
    ];
}

$anoAtual = date('Y');

$nomesMeses = [
    1 => "Janeiro", 2 => "Fevereiro", 3 => "Março", 4 => "Abril",
    5 => "Maio", 6 => "Junho", 7 => "Julho", 8 => "Agosto",
    9 => "Setembro", 10 => "Outubro", 11 => "Novembro", 12 => "Dezembro"
];


$nomesDias = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"];
?>

<style>
.calendario {
    max-width: 1100px;
    margin: 40px auto;
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.topo-calendario {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.topo-calendario h2 {
    font-size: 24px;
    color: #00c6ff;
}

.topo-calendario button {
    background: #00c6ff;
    border: none;
    padding: 10px 15px;
    margin-left: 5px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.topo-calendario button:hover {
    background: #008eb7;
}

.grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
}

.dia-header {
    text-align: center;
    font-weight: bold;
    color: #00c6ff;
    padding-bottom: 10px;
}

.dia {
    background: rgba(0,0,0,0.4);
    border-radius: 10px;
    padding: 10px;
    min-height: 100px;
    font-size: 13px;
    border: 1px solid rgba(255,255,255,0.05);
}

.dia strong {
    display: block;
    margin-bottom: 8px;
    color: #fff;
}

.horario {
    background: rgba(0,198,255,0.15);
    color: #00c6ff;
    padding: 4px;
    margin-top: 4px;
    border-radius: 4px;
    font-size: 11px;
    text-align: center;
}

.fechado {
    color: #ff6b6b;
    font-size: 11px;
    margin-top: 5px;
    text-align: center;
}
</style>

<div class="main-content">
    <div class="calendario">
        <div class="topo-calendario">
            <h2 id="monthName"></h2>
            <div>
                <button onclick="changeMonth(-1)">←</button>
                <button onclick="changeMonth(1)">→</button>
            </div>
        </div>

        <div id="calendarContainer">
            <?php for ($m = 1; $m <= 12; $m++): 
                $data = new DateTime("$anoAtual-$m-01");
                $diasNoMes = $data->format('t');
                
                // AJUSTE: No formato 'w', 0 é Domingo.
                $primeiroDiaSemana = $data->format('w'); 
                
                $isActive = ($m == (int)date('m')) ? 'active' : '';
            ?>

            <div class="month-slide <?php echo $isActive; ?>" data-month="<?php echo $nomesMeses[$m] . ' ' . $anoAtual; ?>" style="display:none;">
                <div class="grid">
                    <?php foreach($nomesDias as $d): ?>
                        <div class="dia-header"><?php echo $d; ?></div>
                    <?php endforeach; ?>

                    <?php
                    // Espaços vazios antes do dia 1
                    for ($i = 0; $i < $primeiroDiaSemana; $i++) {
                        echo "<div></div>";
                    }

                    for ($dia = 1; $dia <= $diasNoMes; $dia++) {
                        $dataLoop = new DateTime("$anoAtual-$m-$dia");
                        
                        // PHP format('N') retorna 1 (Seg) a 7 (Dom). 
                        // Se o banco segue esse padrão, mantemos a lógica de busca.
                        $diaSemanaBanco = $dataLoop->format('N');

                        echo "<div class='dia'>";
                        echo "<strong>$dia</strong>";

                        if (isset($horariosPorDia[$diaSemanaBanco])) {
                            foreach ($horariosPorDia[$diaSemanaBanco] as $h) {
                                echo "<div class='horario'>{$h['abertura']} - {$h['fechamento']}</div>";
                            }
                        } else {
                            echo "<div class='fechado'>Fechado</div>";
                        }
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<script>
let currentMonthIdx = <?php echo (int)date('m') - 1; ?>;
const slides = document.querySelectorAll('.month-slide');
const title = document.getElementById('monthName');

function updateDisplay() {
    slides.forEach((slide, index) => {
        slide.style.display = (index === currentMonthIdx) ? 'block' : 'none';
        if(index === currentMonthIdx) {
            title.innerText = slide.getAttribute('data-month');
        }
    });
}

function changeMonth(direction) {
    currentMonthIdx = (currentMonthIdx + direction + 12) % 12;
    updateDisplay();
}

updateDisplay();
</script>

<?php
$usar_utils = true; 
include("includes/footer.php");
?>