<?php 
$titulo = "Cartório de Registros";
include("includes/header.php"); 
?>

<section class="hero">
    <div class="hero-content">
        <h2>Segurança e Confiança em Registros Públicos</h2>
        <p>Somos um Cartório de Registros. Não oferecemos serviços de Tabelionato. Não autenticamos documetos e nem reconhecemos firma.</p>
        <a href="servicos.php" class="btn-cyan mt-20">Conheça nossos serviços</a>
    </div>
</section>

<?php include("includes/footer.php"); ?>

<style>
.hero {
    height: 100vh;
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url('img/cartorio.jpg') no-repeat center 25% / cover;
    display: flex;
    align-items: center; 
    justify-content: flex-start; 
    padding-left: 100px;
    padding-bottom: 120px;
    color: white;
}

.hero-content {
    max-width: 650px;
}

.hero-content h2 {
    font-size: 52px;
    line-height: 1.2;
    font-weight: 600;
    margin-bottom: 20px;
}

.hero-content p {
    font-size: 20px;
    color: #dcdcdc;
    margin-bottom: 30px;
}

@media (max-width: 768px) {
    .hero {
        padding-left: 20px;
        padding-bottom: 60px;
        justify-content: center;
        align-items: center;
        text-align: center;
        background-position: center center; /* No mobile o centro costuma ser melhor */
    }
    .hero-content h2 {
        font-size: 32px;
    }
}
</style>