<?php 
?>
<!DOCTYPE html>
 <html lang="pt-br">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>TECSTORE</title>
     <link rel="stylesheet" href="home.css">
 </head>
 <body>
     <div class="navbar show-menu">
         <div class="header-inner-content">
         <h1 class="logo">TEC<span>STORE</span></h1>
         <nav>
             <ul>
                 <li><a href="home.php">Início</a></li>
                 <li><a href="produtos.php">Produtos</a></li>
                 <li><a href="login.php">Login</a></li>
                 <li><a href="cadastro.php">Cadastro</a></li>
                 <li><a href="sobrenos.php">Sobre</a></li>
             </ul>
         </nav>
             <div class="nav-icon-container">
 
             </div>
         </div>
     </div>
 
     <header>
         <div class="header-inner-content">
          <div class="header-bottom-side">
           <div class="header-bottom-side-left">
             <h2>Dê um novo estilo ao seu trabalho!</h2>
             <p>
                 Sucesso nem sempre tem haver com grandeza. tem haver com consistência. trabalho duro consistente supera o sucesso. a grandeza virá
             </p>
             </div>
             <div class="header-bottom-side-right">
                 <img src="img/gaming-msi-header.png">
              </div>
         </div>
     </div>
     </header>
 
     <main>
  <div class="gray-background">
     <div class="page-inner-content">
         <div class="cols cols-3">
          <img src="img/product-1.png" alt="">
          <img src="img/product-2.png" alt="">
          <img src="img/product-3.png" alt="">
        </div>
     </div>
  </div>
     <div class="page-inner-content"></div> 
     <div class="page-inner-content"></div>
      <div class="cols cols-4"></div>
  </div>
 
     <div class="gray-backgroundrl">
         <div class="header-inner-content">
             <div class="header-bottom-side exclusive-container">
              <div class="header-bottom-side-left">
                <h2>Smart Watch</h2>
                <p>
                 Eleve seu estilo e desempenho com o nosso mais recente smartwatch! O Smartwatch Xtreme combina tecnologia de ponta e design sofisticado.
                </p>
                </div>
                <div class="header-bottom-side-right">
                    <img src="img/exclusive.png">
                 </div>
            </div>
        </div>
     </div>
 
     <div class="page-inner-content">
         <div class="testemunhas">
           <div class="testemunha">
             <p>"</p>
             <p>
                 o melhor site ecommerce moderno e responsivo, vou já 
                 partilhar o vídeo com maior número de pessoas 
             </p>
             <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
             <p>Thiago De Amorim</p>
           </div>
 
           <div class="testemunha">
             <p>"</p>
             <p>
                 o melhor site ecommerce moderno e responsivo, vou já
                 partilhar o vídeo com maior número de pessoas 
             </p>
             <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
             <p>Victor Hugo Artacho</p>
           </div>
           </div>
     </div>
       </div>
     </main>
 
     <footer class="gray-background">
         <div class="page-inner-content footer-content">
             <div class="download-options">
                 <p>Baixe nossa aplicação</p>
                 <p>Baixe nossa aplicação para Android e IOS</p>
                 <div>
                     <img src="img/app-store.png" alt=""/>
                     <img src="img/play-store.png" alt=""/>
                 </div>
             </div>
 
             <div class="logo-footer">
                 <h1 class="logo">TEC<span>STORE</span></h1>
                 <p>Nosso objetivo é ajudar as pessoas comuns a se tornarem
                     desenvolvedores web pro max
                 </p>
             </div>
 
             <div class="links-footer">
                 <h3>Links úteis</h3>
                 <ul>
                     <li>Cupons</li>
                     <li>Blog Post</li>
                     <li>Políticas</li>
                     <li>Torne-se afiliado</li>
                 </ul>
             </div>
         </div>
 
         <hr class="page-inner-content">
 
         <div class="page-inner-content copyrigth">
             <p>Copyrigth 2024 - Victor e Thiago - Todos Direitos Reservados</p>
         </div>
     </footer>
     <script>
       const navbar = document.querySelector(".navbar");
       const menuButton = document.querySelector(".menu-button");
 
       menuButton.addEventListener("click", () => {
         navbar.classList.toggle("show-menu");
       });
 
     </script>
 </body>
 </html>