<?php
include("conexao.php");
$id = intval($_GET['id']);
$sql = "SELECT * FROM servicos_cartorio WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
$servico = mysqli_fetch_assoc($resultado);

$titulo = $servico['nome'];
include("includes/header.php");
?>

<div class="main-content">
    <div class="card">
        <h2 class="text-center"><i class="fa-solid fa-circle-info"></i> Detalhes do Serviço</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            <div class="card" style="margin-bottom:0;">
                <h3><i class="fa-solid fa-file-lines"></i> Descrição</h3>
                <p><?php echo $servico['descricao']; ?></p>
            </div>
            <div class="card" style="margin-bottom:0;">
                <h3><i class="fa-solid fa-folder-open"></i> Documentos</h3>
                <p><?php echo nl2br($servico['documentos']); ?></p>
            </div>
            <div class="card" style="margin-bottom:0;">
                <h3><i class="fa-solid fa-clock"></i> Prazo</h3>
                <p><?php echo $servico['tempo_atendimento']; ?></p>
            </div>
            <div class="card" style="margin-bottom:0;">
                <h3><i class="fa-solid fa-coins"></i> Valor</h3>
                <p><?php echo $servico['valor_servico']; ?></p>
            </div>
        </div>

        <div class="text-center" style="margin-top: 30px;">
            <a href="servicos.php" class="btn-cyan">← Voltar para Serviços</a>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>