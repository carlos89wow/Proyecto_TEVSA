<!DOCTYPE html>
<html lang="es">
<head>
  <link rel="stylesheet" href="index.css">
  <meta charset="UTF-8">
  <title>Contáctanos - Tequila El Viejito</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f8f8;
    }

    header {
      background-color: #2e2e2e;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    .info-contacto {
      padding: 30px;
      text-align: center;
    }

    .info-contacto p {
      font-size: 18px;
    }

    .formulario {
      background-color: #dff0d8;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      flex-wrap: wrap;
    }

    .form-box {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
      margin: 10px;
    }

    .form-box input {
      padding: 10px;
      margin: 10px 0;
      width: 90%;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .form-box button {
      padding: 10px 20px;
      background-color: #25D366;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
    }

    .whatsapp-logo {
      margin: 10px;
      text-align: center;
    }

    .whatsapp-logo img {
      width: 150px;
      height: auto;
    }

    .whatsapp-logo h2 {
      color: #075e54;
      font-size: 24px;
    }

    iframe {
      display: block;
      margin: 0 auto 30px auto;
      width: 80%;
      height: 400px;
      border: 0;
    }
  </style>
</head>
<body>

  <header>
    <h1>Contáctanos</h1>
  </header>
  <nav>
    <a href="index.html">Inicio</a>
</nav>

  <section class="info-contacto">
    <h2>Tequila El Viejito</h2>
    <p>Dirección: Calle Industria #123, Tequila, Jalisco, México</p>
    <p>Teléfono: +52 374 123 4567</p>
    <p>Correo electrónico: contacto@tequilaviejito.com</p>
    <p>Horario: Lunes a Viernes de 9:00 a.m. a 6:00 p.m.</p>
  </section>

  <!-- Sección de contacto vía WhatsApp -->
  <section class="formulario">
    <div class="whatsapp-logo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp logo">
      <h2>Contacto vía WhatsApp</h2>
    </div>

    <div class="form-box">
      <h3>Déjanos tus datos</h3>
      <input type="text" id="nombre" placeholder="Tu nombre"><br>
      <input type="number" id="edad" placeholder="Tu edad"><br>
      <input type="email" id="correo" placeholder="Tu correo electrónico"><br>
      <button onclick="enviarWhatsApp()">Contáctanos</button>
    </div>
  </section>

  <!-- Mapa -->
  <section>
    <h2 style="text-align: center;">Nuestra Ubicación</h2>
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3734.123456789!2d-103.8321!3d20.88123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0000000000000000%3A0x123456789abcde!2sTequila+El+Viejito!5e0!3m2!1ses!2smx!4v1610000000000"
      allowfullscreen=""
      loading="lazy"
    ></iframe>
  </section>

  <script>
    function enviarWhatsApp() {
      var nombre = document.getElementById("nombre").value;
      var edad = document.getElementById("edad").value;
      var correo = document.getElementById("correo").value;

      if (!nombre || !edad || !correo) {
        alert("Por favor, llena todos los campos.");
        return;
      }

      var mensaje = `Hola, soy ${nombre}, tengo ${edad} años y mi correo es ${correo}. Me gustaría que me contacten.`;
      var numero = "523741234567";
      var url = `https://wa.me/${numero}?text=${encodeURIComponent(mensaje)}`;
      window.open(url, "_blank");
    }
  </script>

</body>
</html>
