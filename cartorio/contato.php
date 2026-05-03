<?php 
$titulo = "Fale Conosco";
include("includes/header.php"); 
?>

<style>

    
    .form-contato input, 
    .form-contato textarea {
        width: 100%;
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid #333;
        padding: 15px;
        border-radius: 8px;
        color: #fff;
        margin-bottom: 10px;
    }

    .form-contato textarea {
        height: 120px;
        resize: none;
    }

    .grid-contato {
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); 
        gap: 30px;
        width: 100%;
    }

    .card {
        position: relative;
        z-index: 1;
    }

    @media (max-width: 768px) {
        .grid-contato {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contato-bg">
    <div class="main-content">
        <div class="container">
            
            <div class="card text-center">
                <h2 class="text-cyan"><i class="fa-solid fa-envelope"></i> Entre em Contato</h2>
                <p>Utilize o formulário abaixo ou os nossos canais diretos para esclarecer as suas dúvidas.</p>
            </div>

            <div class="grid-contato">
                
                <div class="card">
                    <h3><i class="fa-solid fa-location-dot"></i> Nossa Localização</h3>

                    <div style="overflow: hidden; border-radius: 10px; margin: 15px 0;">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.7322793705544!2d-54.113955799999985!3d-27.66375359999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94f9578ed05e1345%3A0xbd17370c8656d4ae!2sRegistros%20P%C3%BAblicos%20de%20Boa%20Vista%20do%20Buric%C3%A1!5e0!3m2!1spt-BR!2sbr!4v1771461511592!5m2!1spt-BR!2sbr" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            loading="lazy">
                        </iframe>
                    </div>

                    <div style="line-height: 1.8;">
                        <p><strong>Telefone:</strong> (55) 3538-1294</p>
                        <p><strong>WhatsApp:</strong> (55) 99677-2306</p>
                        <p><strong>E-mail:</strong> cartorioboavistadoburica@gmail.com</p>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fa-solid fa-paper-plane"></i> Envie uma Mensagem</h3>
                    
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
                        <div style="background: rgba(0, 255, 128, 0.2); color: #00ff80; padding: 12px; border-radius: 5px; margin-bottom: 20px; text-align: center; border: 1px solid #00ff80;">
                            Mensagem enviada com sucesso!
                        </div>
                    <?php endif; ?>

                    <form action="salvar_contato.php" method="POST" class="form-contato">
                        <input type="text" name="nome" placeholder="Digite o seu nome" required>
                        <input type="email" name="email" placeholder="exemplo@email.com" required>
                        <textarea name="mensagem" placeholder="Como podemos ajudar?" required></textarea>

                        <button type="submit" class="btn-cyan" style="width: 100%; cursor: pointer;">
                            Enviar Agora
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>