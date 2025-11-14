<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tequila El Viejito</title>

    {{-- CSS Local --}}
    <link rel="stylesheet" href="/css/index.css">

    {{-- Swiper --}}
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    {{-- RateYo --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

</head>
<body>

    {{-- HEADER --}}
    <header>
        <div class="header-container">
            <img src="/img/392b261e-b28c-41f7-84f1-fae8dc819ab0.jpeg" alt="Logo Tequila El Viejito" class="header-logo">

            <div class="header-text">
                <h1>Tequila El Viejito</h1>
                <p>La tradición y calidad desde 1937</p>
            </div>
        </div>
    </header>

    {{-- NAV --}}
    <nav>
        <a href="#inicio">Inicio</a>
        <a href="{{ url('/video') }}">Nuestra Historia</a>
        <a href="#productos">Productos</a>
        <a href="#proceso">Proceso</a>
        <a href="#faq">Preguntas Frecuentes</a>
        <a href="/pedidos">Comprar! 🛒</a>
        <a href="/contactanos">Contáctanos</a>
    </nav>

    <main>

        {{-- INICIO --}}
        <section id="inicio">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><img src="/img/Imagen1.png" alt="Tequila el Viejito"></div>
                    <div class="swiper-slide"><img src="/img/Imagen3.png" alt="Tequila"></div>
                    <div class="swiper-slide"><img src="/img/Imagen1.png" alt="Tequila el Viejito"></div>
                </div>
            </div>

            <div class="carousel">
                <img src="/img/Imagen1.png" alt="Tequila el Viejito">
                <img src="/img/Imagen3.png" alt="Tequila">
                <img src="/img/Imagen1.png" alt="Tequila el Viejito">
            </div>

            <section class="histori">
                <h3>Nuestra Historia</h3>
                <div class="histori-content">
                    <p>
                        Somos una empresa familiar fundada por Don Indalecio Núñez Muro, dedicada principalmente a la 
                        producción de tequila desde 1937...
                    </p>

                    <h3>NUESTRA MISIÓN</h3>
                    <p>Trabajar para satisfacer...</p>

                    <h3>FILOSOFÍA</h3>
                    <p>Es la creencia de que...</p>

                    <h3>VISIÓN</h3>
                    <p>Ser una empresa con crecimiento sostenido...</p>

                    <h3>VALOR DE LA EMPRESA</h3>
                    <p>La integridad.</p>
                </div>
            </section>
        </section>

        {{-- PRODUCTOS --}}
        <section id="productos">
            <h2>Productos</h2>
            <img src="/img/productos.jpg" alt="Productos">
        </section>

        {{-- PROCESO --}}
        <section id="proceso">
            <h2>Proceso de elaboración del tequila</h2>
            <ul>
                <li>Agave Weber Azul <br><img src="/img/Imagen4.png"></li>
                <li>Hornos de cocción <br><img src="/img/Imagen5.png"></li>
                <li>Molienda <br><img src="/img/Imagen6.png"></li>
                <li>Fermentación <br><img src="/img/Imagen7.png"></li>
                <li>Destilación <br><img src="/img/Imagen8.png"></li>
                <li>Maduración <br><img src="/img/Imagen9.png"></li>
            </ul>
        </section>

        {{-- PREGUNTAS FRECUENTES --}}
        <section id="faq">
            <h2>Preguntas Frecuentes</h2>
            <ul>
                <li><strong>Métodos de pago:</strong> Tarjetas, débito, transferencia.</li>
                <li><strong>Tiempo de entrega:</strong> 3–5 días hábiles.</li>
                <li><strong>Pedidos mayoristas:</strong> Sí, contáctanos.</li>
            </ul>
        </section>

        {{-- CHAT --}}
        <div class="chat-button">
            <button onclick="toggleChat()">💬 Chat</button>
        </div>

        <div id="chat-box" class="chat-box">
            <div class="chat-header">Atención al Cliente</div>
            <div class="chat-content" id="chat-content">
                <div class="chat-message">Nuestra operadora te atenderá en seguida.</div>
                <div class="chat-message">Horario: Lunes a Viernes de 9am a 5pm.</div>
            </div>

            <div class="chat-footer">
                <input type="text" id="chat-input" placeholder="Escribe tu mensaje...">
                <button onclick="sendMessage()">Enviar</button>
            </div>
        </div>

        {{-- VALORACIÓN --}}
        <section id="valoracion">
            <h2>Valoración de la Página</h2>
            <p>Tu opinión es importante para nosotros.</p>

            <form onsubmit="enviarOpinion(event)">
                <label>Calificación:</label>
                <div id="rateYo"></div>

                <input type="hidden" id="rating">
                
                <label>Comentario:</label>
                <textarea id="comentario" rows="4"></textarea>

                <input type="submit" value="Enviar">
                <p id="mensaje-opinion" style="color: green; display: none;">Opinión enviada</p>
            </form>
        </section>

    </main>

    {{-- BOTÓN ARRIBA --}}
    <button id="btn-top" title="Volver arriba">⬆️</button>

    {{-- FOOTER --}}
    <footer>
        <div class="footer-container">

            <div class="footer-contact">
                <h3>Contacto</h3>
                <p><strong>Oficinas:</strong> Eucalipto #2234, Guadalajara.</p>
                <p><strong>Fábrica:</strong> Indalecio Núñez Muro #303, Atotonilco.</p>
            </div>

            <div class="social-icons">
                <a href="https://facebook.com" target="_blank">
                    <img src="/img/facebook.png">
                </a>
                <a href="https://instagram.com" target="_blank">
                    <img src="/img/instagram.png">
                </a>
                <a href="https://twitter.com" target="_blank">
                    <img src="/img/twitter.png">
                </a>
                <a href="https://youtube.com" target="_blank">
                    <img src="/img/youtube (1).png">
                </a>
            </div>

        </div>

        <p>&copy; 2024 Tequila El Viejito.</p>
    </footer>

    {{-- JS DEL PROYECTO --}}
    <script>
        function toggleChat() {
            const box = document.getElementById("chat-box");
            box.style.display = box.style.display === "flex" ? "none" : "flex";
        }

        function sendMessage() {
            const input = document.getElementById("chat-input");
            const content = document.getElementById("chat-content");

            if (input.value.trim()) {
                const msg = document.createElement("div");
                msg.classList.add("chat-message", "user-message");
                msg.textContent = input.value;
                content.appendChild(msg);
                input.value = "";
                content.scrollTop = content.scrollHeight;
            }
        }

        function enviarOpinion(e) {
            e.preventDefault();
            document.getElementById("mensaje-opinion").style.display = "block";
            setTimeout(() => {
                document.getElementById("mensaje-opinion").style.display = "none";
            }, 3000);
        }
    </script>

    {{-- Swiper Script --}}
    <script>
        const swiper = new Swiper('.swiper-container', {
            loop: true,
            autoplay: { delay: 3000 },
        });
    </script>

    {{-- RateYo Script --}}
    <script>
        $(function () {
            $("#rateYo").rateYo({
                starWidth: "25px",
                fullStar: true,
                ratedFill: "#FFD700",
                onSet: function (rating) {
                    $("#rating").val(rating);
                }
            });
        });
    </script>

</body>
</html>
