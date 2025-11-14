<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos</title>
    <link rel="stylesheet" href="index.css">
        <script>
        let carrito = [];

        function comprarProducto(nombre) {
            alert("Has comprado: " + nombre);
        }

        function agregarAlCarrito(nombre) {
            carrito.push(nombre);
            alert("Agregado al carrito: " + nombre);
            actualizarCarrito();
        }

        function actualizarCarrito() {
            const carritoContainer = document.getElementById("carrito");
            carritoContainer.innerHTML = "";
            carrito.forEach((producto, index) => {
                const item = document.createElement("div");
                item.textContent = producto;
                carritoContainer.appendChild(item);
            });
        }

        function realizarCompra() {
            const metodo = document.querySelector('input[name="metodo-pago"]:checked');
            if (metodo) {
                alert("Compra realizada con " + metodo.value);
                carrito = [];
                actualizarCarrito();
                document.getElementById("metodo-pago").reset();
            } else {
                alert("Por favor, selecciona un método de pago.");
            }
        }
    </script>
    
</head>
<body>
    <header>
        <div class="header-container">
            <img src="392b261e-b28c-41f7-84f1-fae8dc819ab0.jpeg" alt="Logo Tequila El Viejito" class="header-logo">
            <div class="header-text">
                <h1>Tequila El Viejito</h1>
                <p>La tradición y calidad desde 1937</p>
            </div>
        </div>
    </header>
    <nav>
        <a href="index.html">Inicio</a>
    </nav>

    <section id="pedidos">
        <h2>Pedidos</h2>
        <div class="product-list">
        
            <div class="product-card">
                <img src="teq1.png" alt="Tequila Plata 35.6° Extra Suave">
                <h3>Tequila Plata 35.6° Extra Suave</h3>
                <p>Un tequila suave y fácil de beber, con notas frescas y ligeras. Ideal para cualquier ocasión.</p>
                <p><strong>$200 MXN</strong></p>
                <button onclick="comprarProducto('Tequila Plata 35.6° Extra Suave')">Comprar</button>
                <button onclick="agregarAlCarrito('Tequila Plata 35.6° Extra Suave')">Agregar al carrito</button>
            </div>
    
            
            <div class="product-card">
                <img src="teq2.png" alt="Tequila Plata 42° Graduación de Antaño">
                <h3>Tequila Plata 42° Graduación de Antaño</h3>
                <p>Un tequila robusto con cuerpo, perfecto para quienes buscan un sabor más tradicional.</p>
                <p><strong>$220 MXN</strong></p>
                <button onclick="comprarProducto('Tequila Plata 42° Graduación de Antaño')">Comprar</button>
                <button onclick="agregarAlCarrito('Tequila Plata 42° Graduación de Antaño')">Agregar al carrito</button>
            </div>
    
           
            <div class="product-card">
                <img src="tec3.png" alt="Tequila Plata 50° Intensamente Generoso">
                <h3>Tequila Plata 50° Intensamente Generoso</h3>
                <p>Un tequila intenso y fuerte, diseñado para conocedores con gusto por lo auténtico.</p>
                <p><strong>$245 MXN</strong></p>
                <button onclick="comprarProducto('Tequila Plata 50° Intensamente Generoso')">Comprar</button>
                <button onclick="agregarAlCarrito('Tequila Plata 50° Intensamente Generoso')">Agregar al carrito</button>
            </div>
    
            
            <div class="product-card">
                <img src="tec4.png" alt="Tequila Plata 55° Graduación de Alambique">
                <h3>Tequila Plata 55° Graduación de Alambique</h3>
                <p>La opción de mayor intensidad, con un perfil de sabor distintivo y audaz.</p>
                <p><strong>$300 MXN</strong></p>
                <button onclick="comprarProducto('Tequila Plata 55° Graduación de Alambique')">Comprar</button>
                <button onclick="agregarAlCarrito('Tequila Plata 55° Graduación de Alambique')">Agregar al carrito</button>
            </div>
    
           
            <div class="product-card">
                <img src="tec5.png" alt="Tequila Reposado 40° Balance Ideal">
                <h3>Tequila Reposado 40° Balance Ideal</h3>
                <p>Un reposado equilibrado, con un toque suave y añejado, perfecto para degustar lentamente.</p>
                <p><strong>$287 MXN</strong></p>
                <button onclick="comprarProducto('Tequila Reposado 40° Balance Ideal')">Comprar</button>
                <button onclick="agregarAlCarrito('Tequila Reposado 40° Balance Ideal')">Agregar al carrito</button>
            </div>
        </div>
    </section>
    <section id="carrito">
        <h2>Carrito de Compras</h2>
        <div id="carrito"></div>
        <form id="metodo-pago">
            <p>Método de Pago:</p>
            <label><input type="radio" name="metodo-pago" value="Tarjeta"> Tarjeta</label>
            <label><input type="radio" name="metodo-pago" value="PayPal"> PayPal</label>
            <button type="button" onclick="realizarCompra()">Realizar Compra</button>
        </form>
    </section>
    

    <section id="review">
            <h2>Deja tu Review</h2>
            <p>¡Nos encantaría conocer tu experiencia con nuestros productos!</p>
            <form class="review-form">
                <label for="name">Nombre:</label>
                <input type="text" id="name" name="name" placeholder="Tu nombre" required>
        
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" placeholder="Tu correo electrónico" required>
        
                <label for="product">Producto que probaste:</label>
                <select id="product" name="product" required>
                    <option value="">Selecciona un producto</option>
                    <option value="plata35">Tequila Plata 35.6° Extra Suave</option>
                    <option value="plata42">Tequila Plata 42° Graduación de Antaño</option>
                    <option value="plata50">Tequila Plata 50° Intensamente Generoso</option>
                    <option value="plata55">Tequila Plata 55° Graduación de Alambique</option>
                    <option value="reposado40">Tequila Reposado 40° Balance Ideal</option>
                </select>
        
                <label for="review">Tu comentario:</label>
                <textarea id="review" name="review" rows="5" placeholder="Escribe tu comentario aquí..." required></textarea>
        
                <button type="submit">Enviar Review</button>
            </form>
        </section>
   
</main>

<footer>
    <div class="footer-container">
        <div class="footer-contact">
            <h3>Contacto</h3>
            <p><strong>Oficinas:</strong> Eucalipto #2234, Guadalajara, Jalisco, México.<br> 
               Tel: +52 33 3812-0530 | +52 33 1110-0310
            </p>
            <p><strong>Fábrica:</strong> Indalecio Nuñez Muro #303, Atotonilco El Alto, Jalisco, México.<br> 
               Tel: 391 931-4209
            </p>
        </div>
        <div class="social-icons">
            <a href="https://facebook.com" target="_blank" title="Facebook">
                <img src="facebook.png" alt="Facebook">
            </a>
            <a href="https://instagram.com" target="_blank" title="Instagram">
                <img src="instagram.png" alt="Instagram">
            </a>
            <a href="https://twitter.com" target="_blank" title="Twitter">
                <img src="twitter.png" alt="Twitter">
            </a>
            <a href="https://youtube.com" target="_blank" title="YouTube">
                <img src="youtube (1).png" alt="YouTube">
            </a>
        </div>
    </div>
    <p>&copy; 2024 Tequila El Viejito. Todos los derechos reservados.</p>
</footer>
     
</body>
</html>