<?php 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECSTORE - Produtos</title>
    <link rel="stylesheet" href="produtos.css">

</head>
<body>
    <div class="navbar">
        <div class="header-inner-content">
            <h1 class="logo">TEC<span>STORE</span></h1>
            <nav>
                <ul class="nav-left">
                    <li><a href="home.php">Início</a></li>
                    <li><a href="produtos.php">Produtos</a></li>
                    <li><a href="cadastro.php">Cadastro</a></li>
                    <li><a href="Sobrenos.php">Sobre</a></li>
                </ul>
            </nav>
            <div class="nav-icon-container">
                <img src="img/cart.png" id="cart-icon" alt="Sacola de Compras" onclick="toggleCartModal()">
                <span id="cart-count" class="cart-count">0</span>
            </div>

        </div>
    </div>

    <div class="page-inner-content">
        <h2 class="section-title">Produtos</h2>
        <div class="cols">
           
            <div class="product">
                <img src="img/product-8.png" alt="">
                <p class="product-name">Iphone 15 Pro</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 6.400,00</p>
                <button class="btn" onclick="addToCart('Iphone 15 Pro', 6400, 'img/product-8.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-9.png" alt="">
                <p class="product-name">Galaxy S23</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 2.300,00</p>
                <button class="btn" onclick="addToCart('Galaxy S23', 2300, 'img/product-9.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-10.png" alt="">
                <p class="product-name">Suporte Celular</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 150,00</p>
                <button class="btn" onclick="addToCart('Suporte Celular', 150,'img/product-10.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-11.png" alt="">
                <p class="product-name">Celular Xiaomi</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 4.000,00</p>
                <button class="btn" onclick="addToCart('Celular Xiaomi', 4000, 'img/product-11.png')">Comprar</button>
            </div>

            <div class="product">
                <img src="img/product-12.png" alt="">
                <p class="product-name">X-BOX</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 1.800,00</p>
                <button class="btn" onclick="addToCart('X-BOX', 1800, 'img/product-12.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-13.png" alt="">
                <p class="product-name">Volante Gamer</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 3.600,00</p>
                <button class="btn" onclick="addToCart('Volante Gamer', 3600, 'img/product-13.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-14.png" alt="">
                <p class="product-name">PS5</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 4.000,00</p>
                <button class="btn" onclick="addToCart('PS5', 4000, 'img/product-14.png')">Comprar</button>
            </div>
            <div class="product">
                <img src="img/product-15.png" alt="">
                <p class="product-name">CPU</p>
                <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                <p class="product-price">R$ 3.000,00</p>
                <button class="btn" onclick="addToCart('CPU',3000, 'img/product-15.png')">Comprar</button>
                
            </div>
        </div>
    </div>
</div> 

    <div class="cart-modal" id="cart-modal">
        <h2>Carrinho</h2>
        <div id="cart-items">
            
        </div>
        <div class="cart-footer">
            <p id="cart-total">Total: R$ 0,00</p>
            <button onclick="clearCart()">Limpar Carrinho</button>
        </div>
    </div>

    <script>
        let cart = {};  
        let cartCount = 0;  
       
        function addToCart(productName, productPrice, productImage) {
            if (cart[productName]) {
                cart[productName].quantity += 1;
            } else {
                cart[productName] = { price: productPrice, quantity: 1, image: productImage };
            }
            updateCart();
        }

        function updateCart() {
            cartCount = Object.values(cart).reduce((acc, item) => acc + item.quantity, 0);
            totalPrice = Object.values(cart).reduce((acc, item) => acc + (item.price * item.quantity), 0);
            document.getElementById("cart-count").innerText = cartCount;

            let cartItems = document.getElementById("cart-items");
            cartItems.innerHTML = '';  
            Object.keys(cart).forEach(productName => {
                let product = cart[productName];
                let itemDiv = document.createElement('div');
                itemDiv.classList.add('product');
                itemDiv.innerHTML = `
                    <img src="${product.image}" alt="">
                    <div class="product-info">
                        <p class="product-name">${productName}</p>
                        <p class="product-price">R$ ${product.price.toFixed(2)}</p>
                        <div>
                            <button onclick="updateQuantity('${productName}', -1)">-</button>
                            <span>Quantidade: ${product.quantity}</span>
                            <button onclick="updateQuantity('${productName}', 1)">+</button>
                        </div>
                    </div>
                `;
                cartItems.appendChild(itemDiv);
            });

            
            document.getElementById("cart-total").innerText = `Total: R$ ${totalPrice.toFixed(2)}`;

        }

        
        function updateQuantity(productName, change) {
            if (cart[productName]) {
                cart[productName].quantity += change;
                if (cart[productName].quantity <= 0) {
                    delete cart[productName];  
                }
            }
            updateCart();
        }

        
        function clearCart() {
            cart = {};
            updateCart();
        }

        
        function toggleCartModal() {
            const cartModal = document.getElementById("cart-modal");
            cartModal.style.display = (cartModal.style.display === "none" || cartModal.style.display === "") ? "block" : "none";
        }
    </script>
</body>
</html>