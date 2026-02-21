<?php
include 'conexao.php';

// Faz a busca dos serviços para preencher o select
// Verifica se a variável $conexao existe para evitar erros se a conexão falhar
if (isset($conexao)) {
    $servicos = mysqli_query($conexao, 'SELECT id, descricao FROM servicos');
} else {
    $servicos = false;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimpaPro - Serviços</title>

    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="imgs/limpaProServicos_logo.webp" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap');
    </style>
</head>

<body>

    <header>
        <img src="imgs/limpaProServicos.webp" alt="logotipo LimpaPro Serviços" class="logo">

        <nav>
            <a href="https://www.whatsapp.com/" target="_blank" class="btn-contato"> 
                <i class="fab fa-whatsapp"></i> <span>Fale Conosco</span>
            </a>
        </nav>
    </header>

    <main class="container-principal">

        <div class="coluna-texto">
            <h1>LimpaPro Serviços</h1>
            <h2>Na LimpaPro Serviços, transformamos ambientes com limpeza profissional de alta qualidade. De residências a escritórios, nossa equipe especializada garante um espaço impecável, saudável e pronto para você. Qualidade e confiança em cada detalhe.</h2>
            <img src="imgs/fachada.webp" alt="A imagem mostra a fachada de um prédio comercial limpo e bem cuidado." class="imagem-fachada">
        </div>

        <div class="fomulario">
            <h2>Solicite um Orçamento!</h2>
            <p>Preencha o formulário abaixo para solicitar um orçamento personalizado. Nossa equipe entrará em contato com você em breve!</p>

            <form action="inserir.php" method="POST">

                <label for="nome">Nome:</label>
                <div class="input-container">
                    <i class="fas fa-user"></i>
                    <input class="input-com-icone" type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
                </div>

                <label for="email">Email:</label>
                <div class="input-container">
                    <i class="fas fa-envelope"></i>
                    <input class="input-com-icone" type="email" id="email" name="email" placeholder="Digite seu email" required>
                </div>

                <label for="telefone">Telefone:</label>
                <div class="input-container">
                    <i class="fas fa-phone"></i>
                    <input class="input-com-icone" type="tel" id="telefone" name="telefone" placeholder="(99) 99999-9999" required maxlength="15">
                </div>

                <label for="servicos">Qual serviço você precisa?</label>
                <div class="input-container">
                    <i class="fas fa-briefcase"></i>
                    <select class="input-com-icone select" id="servicos" name="servicos" required>
                        <option value="" disabled selected>Selecione um serviço</option>
                        <?php
                        if ($servicos && mysqli_num_rows($servicos) > 0) {
                            while ($row = mysqli_fetch_assoc($servicos)) {
                                echo "<option value='{$row['id']}'>{$row['descricao']}</option>";
                            }
                        } else {
                            echo "<option value=''>Nenhum serviço disponível</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit">Enviar Solicitação</button>
            </form>
        </div>

    </main>
    

    <section>
        <h3>Descubra mais sobre os nossos serviços!</h3>
        <p class="intro-servicos">Nossa equipe é especializada em diversas áreas. Conheça o que está incluído em cada serviço:</p>

        <div class="lista-servicos">

            <div class="servico-item">
                <h4>Limpeza Residencial</h4>
                <img src="imgs/residencial.webp" alt="Limpeza Residencial">
                <p>Nossa Limpeza Residencial Completa inclui a limpeza de todos os cômodos da casa, como salas, quartos, banheiros e cozinha. Garantimos um ambiente saudável para sua família.</p>
            </div>

            <div class="servico-item">
                <h4>Limpeza Comercial</h4>
                <img src="imgs/comercial.webp" alt="Limpeza Comercial">
                <p>Oferecemos serviços de Limpeza Comercial para escritórios e estabelecimentos. Mantemos o ambiente de trabalho limpo e organizado para seus funcionários e clientes.</p>
            </div>

            <div class="servico-item">
                <h4>Limpeza Pós-Obra</h4>
                <img src="imgs/pos_obra.webp" alt="Limpeza Pós-Obra">
                <p>Após uma reforma ou construção, removemos resíduos pesados, poeira e sujeira. Utilizamos equipamentos especializados para deixar tudo pronto para uso.</p>
            </div>

            <div class="servico-item">
                <h4>Higienização de Estofados</h4>
                <img src="imgs/estofados.webp" alt="Higienização de Estofados">
                <p>Revitalize seus móveis removendo manchas, odores e ácaros. Utilizamos técnicas avançadas para garantir que seus estofados fiquem limpos e frescos.</p>
            </div>

            <div class="servico-item">
                <h4>Vidros e Fachadas</h4>
                <img src="imgs/vidrosEfachadas.webp" alt="Limpeza de Vidros">
                <p>Serviços profissionais de Limpeza de Vidros e Fachadas. Nossa equipe utiliza equipamentos de segurança para garantir uma limpeza eficaz e segura em alturas.</p>
            </div>
        </div>
    </section>


    <section class="secao-depoimentos">
        <h3>Clientes Satisfeitos</h3>
        <p class="intro-servicos">Veja o que as pessoas estão dizendo sobre a LimpaPro Serviços!</p>

        <div class="carousel-container">
            <div class="carousel-track" id="carouselTrack">

                <div class="depoimento-slide">
                    <div class="estrelas">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="quote"><q>Contratamos a LimpaPro para uma limpeza completa em casa e ficamos impressionados com o resultado. Nossos banheiros e cozinha parecem novos! A equipe é pontual, super discreta e nota-se o cuidado com cada detalhe. Profissionalismo excepcional!</q></p>
                    <div class="cliente-info">
                        <i class="fas fa-user-circle avatar"></i>
                        <div class="details">
                            <h4>Carla R.</h4>
                            <h5>Tatuapé, SP</h5>
                        </div>
                    </div>
                </div>

                <div class="depoimento-slide">
                    <div class="estrelas">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="quote"><q>Nossa empresa precisava de um serviço de limpeza que não atrapalhasse a rotina do escritório. A LimpaPro atendeu perfeitamente, trabalhando com eficiência fora do horário comercial. Eles garantem um ambiente de trabalho mais produtivo e saudável. Excelente custo-benefício!</q></p>
                    <div class="cliente-info">
                        <i class="fas fa-user-circle avatar"></i>
                        <div class="details">
                            <h4>Lucas S.</h4>
                            <h5>Gerente Administrativo, TechSolutions</h5>
                        </div>
                    </div>
                </div>

                <div class="depoimento-slide">
                    <div class="estrelas">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="quote"><q>Depois de uma grande reforma, o apartamento estava coberto de poeira. Chamei a LimpaPro e eles fizeram a mágica acontecer! O serviço foi detalhista e deixaram os vidros brilhando. O melhor pós-obra que já tive! Serviço impecável!</q></p>
                    <div class="cliente-info">
                        <i class="fas fa-user-circle avatar"></i>
                        <div class="details">
                            <h4>Fernanda L.</h4>
                            <h5>Arquiteta, Zona Sul</h5>
                        </div>
                    </div>
                </div>

                <div class="depoimento-slide">
                    <div class="estrelas">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="quote"><q>Eu tinha problemas sérios de alergia e suspeitava do meu sofá. Após a Higienização de Estofados, a diferença foi imediata. O sofá não só ficou novo, mas o cheiro de mofo sumiu. Sofá Renovado, Adeus Alergias! Serviço que realmente funciona!</q></p>
                    <div class="cliente-info">
                        <i class="fas fa-user-circle avatar"></i>
                        <div class="details">
                            <h4>Marcelo B.</h4>
                            <h5>Cliente, Guarulhos</h5>
                        </div>
                    </div>
                </div>

                <div class="depoimento-slide">
                    <div class="estrelas">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="quote"><q>Para a fachada do nosso prédio comercial, a limpeza de vidros é crucial. A LimpaPro demonstrou total profissionalismo e segurança no trabalho em altura. O resultado é nítido. Fachada Impecável!</q></p>
                    <div class="cliente-info">
                        <i class="fas fa-user-circle avatar"></i>
                        <div class="details">
                            <h4>Equipe Síndica</h4>
                            <h5>Edifício Azul</h5>
                        </div>
                    </div>
                </div>

            </div>

            <button class="carousel-btn prev" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
            <button class="carousel-btn next" id="nextBtn"><i class="fas fa-chevron-right"></i></button>

            <div class="carousel-dots" id="carouselDots">
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h4>LimpaPro Serviços</h4>
                <p>Transformando ambientes com qualidade e confiança. Sua satisfação é nossa prioridade.</p>
            </div>

            <div class="footer-col">
                <h4>Fale Conosco</h4>
                <p><i class="fas fa-phone"></i> (11) 99999-9999</p>
                <p><i class="fab fa-whatsapp"></i> (11) 98888-8888</p>
                <p><i class="fas fa-envelope"></i> contato@limpapro.com</p>
            </div>

            <div class="footer-col">
                <h4>Siga-nos</h4>
                <div class="social-links">
                    <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/?locale=pt_BR" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://l1nk.dev/gNj3I" target="_blank"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <div class="copyright">
            &copy; 2024 LimpaPro Serviços. Todos os direitos reservados. &nbsp;|&nbsp; Desenvolvido por Giovana Mendonça & Rafaela Teles
        </div>
    </footer>

    <div id="btnTopo" class="btn-topo">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnTopo = document.getElementById('btnTopo');

            // --- Lógica do Botão Voltar ao Topo ---
            window.onscroll = function() {
                if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {
                    btnTopo.classList.add('show');
                } else {
                    btnTopo.classList.remove('show');
                }
            };

            btnTopo.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // --- Lógica do Carrossel de Depoimentos (Slider) ---
            const track = document.getElementById('carouselTrack');
            const slides = Array.from(track.children);
            const nextButton = document.getElementById('nextBtn');
            const prevButton = document.getElementById('prevBtn');
            const dotsContainer = document.getElementById('carouselDots');

            let currentSlideIndex = 0;

            // 1. Gerar os indicadores (dots)
            slides.forEach((slide, index) => {
                const dot = document.createElement('span');
                dot.classList.add('dot');
                if (index === 0) {
                    dot.classList.add('active');
                }
                dot.addEventListener('click', () => moveToSlide(index));
                dotsContainer.appendChild(dot);
            });

            const dots = Array.from(dotsContainer.children);

            // 2. Função principal para mover o carrossel
            const moveToSlide = (targetIndex) => {
                // Atualiza o índice
                currentSlideIndex = targetIndex;

                // Calcula o deslocamento horizontal usando a posição `offsetLeft` do slide.
                const amountToMove = slides[targetIndex].offsetLeft;
                track.style.transform = 'translateX(-' + amountToMove + 'px)';

                // Atualiza a classe 'active' nos dots
                dots.forEach(dot => dot.classList.remove('active'));
                dots[targetIndex].classList.add('active');
            };

            // 3. Funções de navegação (com loop infinito)
            nextButton.addEventListener('click', () => {
                const targetIndex = (currentSlideIndex + 1) % slides.length;
                moveToSlide(targetIndex);
            });

            prevButton.addEventListener('click', () => {
                const targetIndex = (currentSlideIndex - 1 + slides.length) % slides.length;
                moveToSlide(targetIndex);
            });

            // 4. Garante que o carrossel se ajuste ao carregar e redimensionar
            const initializeCarousel = () => {
                moveToSlide(currentSlideIndex);
            };

            // Inicializa ao carregar a página
            window.addEventListener('load', initializeCarousel);

            // Reajusta em caso de redimensionamento (mudar de mobile para desktop ou girar tela)
            window.addEventListener('resize', initializeCarousel);
            
            // --- NOVO CÓDIGO PARA A MÁSCARA DE TELEFONE ---
            const inputTelefone = document.getElementById('telefone');

            inputTelefone.addEventListener('input', (event) => {
                let value = event.target.value;
                
                // 1. Remove tudo que não for dígito
                value = value.replace(/\D/g, '');

                // 2. Aplica a máscara baseada na quantidade de dígitos
                if (value.length > 0) {
                    // Adiciona o (DD)
                    value = value.replace(/^(\d{2})/, '($1) ');

                    // Se tiver 11 dígitos no total (2 DD + 9), formata como celular (9XXXX-XXXX)
                    if (value.length > 10) {
                        value = value.replace(/(\d{5})(\d{4})$/, '$1-$2');
                    } else if (value.length > 6) {
                        // Se tiver 10 dígitos (2 DD + 8), formata como fixo (XXXX-XXXX)
                        value = value.replace(/(\d{4})(\d{4})$/, '$1-$2');
                    }
                }
                
                // 3. Limita o tamanho máximo (15 caracteres para (XX) 9XXXX-XXXX)
                if (value.length > 15) {
                    value = value.substring(0, 15);
                }

                // 4. Atualiza o valor do input
                event.target.value = value;
            });
        });
    </script>

</body>

</html>