
<!DOCTYPE html>
<html lang="en">

 <?php

include("includes/head.php");
?>

<body>

    
 <?php
include("includes/header.php");
?>

   <main class="main-content">

   <section class="products " id="lista-1">


    <section class="contactes">
        <br><br><br>
        <div class="contactos">
            <h2>Contacto</h2>
            <p>Estamos aquí para ayudarte en cualquier consulta que tengas. Ponte en contacto con nosotros a través de los siguientes medios:</p>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fa fa-map-marker"></i>
                    <p>Dirección: Calle Principal 123, Ciudad Helada, CP 45678</p>
                </div>
                <div class="contact-item">
                    <i class="fa fa-phone"></i>
                    <p>Teléfono: +123 456 789</p>
                </div>
                <div class="contact-item">
                    <i class="fa fa-envelope"></i>
                    <p>Email: info@heladeriadoncarlitos.com</p>
                </div>
                <div class="contact-item">
                    <i class="fa fa-clock-o"></i>
                    <p>Horario de atención: Lunes a Viernes de 9am a 6pm</p>
                </div>
               
            </div>

            

          
        </div>
    </section>
    <div class="contact-item mapa">
                    <i class="fa fa-clock-o"></i>
                    <h1>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d62418.9524195588!2d-77.0314146997741!3d-12.09951667656083!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105c8ecd3b32ed1%3A0xa63ff86b9b214929!2sCircuito%20M%C3%A1gico%20del%20Agua!5e0!3m2!1ses!2spe!4v1721101161064!5m2!1ses!2spe" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </h1>
                </div>


   </section>

   <section class="products " id="lista-1">
        <h2>acces</h2> 
        
          
      
     
   </section>




   </main>



<?php

include("includes/footer.php");
?>

</body>
</html>


<style>

    .mapa{
        margin-left: 400px;
        position: center;
    }
    /* Estilos Generales para la Sección de Contacto */

.contactes {
    padding: 40px 20px; /* Espaciado interno para la sección */
    background-color: #f4f4f9; /* Fondo gris claro para la sección */
    border-radius: 8px; /* Bordes redondeados */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra ligera */
    margin-bottom: 30px; /* Espacio debajo de la sección */
}

/* Estilo del Título Principal de Contacto */

.contactes h2 {
    font-size: 28px;
    color: #333; /* Gris oscuro para el título */
    margin-bottom: 20px; /* Espacio debajo del título */
    text-align: center; /* Centrar el título */
    font-family: Arial, sans-serif; /* Fuente Arial para consistencia */
    font-weight: 700; /* Peso de fuente más pesado */
}

/* Estilo del Texto de Introducción */

.contactes p {
    font-size: 16px;
    color: #555; /* Gris medio para el texto */
    margin-bottom: 30px; /* Espacio debajo del párrafo */
    text-align: center; /* Centrar el texto */
    line-height: 1.5; /* Altura de línea para mayor legibilidad */
}

/* Contenedor de Información de Contacto */

.contact-info {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px; /* Espacio entre los elementos */
}

/* Estilo de los Elementos de Información de Contacto */

.contact-item {
    display: flex;
    align-items: center;
    background-color: #ffffff; /* Fondo blanco para los ítems */
    border-radius: 6px; /* Bordes redondeados */
    padding: 15px 25px; /* Espacio interno para los ítems */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra ligera */
    width: 100%;
    max-width: 500px; /* Ancho máximo para los ítems */
    font-family: Arial, sans-serif; /* Fuente Arial para consistencia */
}

.contact-item i {
    font-size: 24px; /* Tamaño del ícono */
    color: #007bff; /* Color azul para los íconos */
    margin-right: 15px; /* Espacio entre el ícono y el texto */
}

/* Estilo del Texto en los Ítems de Contacto */

.contact-item p {
    font-size: 16px;
    color: #333; /* Texto oscuro para los ítems */
    margin: 0; /* Eliminar margen */
}

/* Estilo del Formulario de Contacto */

.contact-form {
    margin-top: 40px; /* Espacio arriba del formulario */
    background-color: #ffffff; /* Fondo blanco para el formulario */
    border-radius: 8px; /* Bordes redondeados */
    padding: 30px; /* Espacio interno del formulario */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Sombra ligera */
}

/* Estilo del Título del Formulario de Contacto */

.contact-form h3 {
    font-size: 24px;
    color: #333; /* Gris oscuro para el título del formulario */
    margin-bottom: 20px; /* Espacio debajo del título */
    text-align: center; /* Centrar el título */
    font-family: Arial, sans-serif; /* Fuente Arial para consistencia */
    font-weight: 700; /* Peso de fuente más pesado */
}

/* Estilos para el Formulario de Contacto */

.contact-form form {
    display: flex;
    flex-direction: column;
    gap: 15px; /* Espacio entre los campos del formulario */
}

.contact-form input[type="text"],
.contact-form input[type="email"],
.contact-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ced4da; /* Borde gris claro */
    border-radius: 4px; /* Bordes redondeados */
    font-size: 16px;
    font-family: Arial, sans-serif; /* Fuente Arial para consistencia */
}

.contact-form textarea {
    resize: vertical; /* Permitir redimensionar verticalmente */
}

/* Estilo del Botón de Envío del Formulario */

.contact-form button {
    background-color: #007bff; /* Azul para el botón */
    color: white;
    border: none;
    padding: 15px;
    border-radius: 4px; /* Bordes redondeados */
    cursor: pointer;
    font-size: 18px;
    font-family: Arial, sans-serif; /* Fuente Arial para consistencia */
    transition: background-color 0.3s ease; /* Transición suave del color de fondo */
}

.contact-form button:hover {
    background-color: #0056b3; /* Azul más oscuro al pasar el ratón */
}

</style>