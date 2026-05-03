<?php
include("conexao.php");
$titulo = "Nossos Serviços";
include("includes/header.php");
?>

<div class="main-content"> 
    <div class="text-center" style="margin-bottom: 30px;">
        <p>Selecione o serviço desejado para mais informações.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 20px;">
        <?php 
        $sql = "SELECT * FROM servicos_cartorio";
        $resultado = mysqli_query($conexao, $sql);
        $contador = 0;

        while($linha = mysqli_fetch_assoc($resultado)) { 
            $contador++;

            // Define posição dos cards
            if($contador <= 3) {
                $coluna = "span 2"; // 3 de cima
            } elseif($contador == 4) {
                $coluna = "2 / span 2"; // central esquerda
            } elseif($contador == 5) {
                $coluna = "4 / span 2"; // central direita
            } else {
                $coluna = "span 2"; // próximos continuam normal
            }
        ?>
            <div class="card" style="grid-column: <?php echo $coluna; ?>;">
                <h2><?php echo $linha['nome']; ?></h2>
                <p><?php echo substr($linha['descricao'], 0, 100); ?>...</p>
                <a href="servico_detalhes.php?id=<?php echo $linha['id']; ?>" class="btn-cyan">Saiba mais</a>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>