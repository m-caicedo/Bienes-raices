<?php 
    require 'includes/funciones.php';
    incluirTemplate('header');
?>

    <main class="contenedor seccion">
        <h1>Conoce Sobre Nosotros</h1>
        <div class="contenedor sobre-nosotros">
            <div class="nosotros-imagen">
                <picture>
                    <source srcset="build/img/nosotros.webp" type="webp">
                    <source srcset="build/img/nosotros.jpg" type="jpeg">
                    <img loading="lazy" src="build/img/nosotros.jpg" alt="imagen sobre nosotros">
                </picture>
            </div>
            <div class="nosotros-texto">
                <blockquote>25 Años de Experiencia</blockquote>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nobis magnam quae, officia accusantium, facilis tempora odio modi facere eveniet at neque iusto possimus, consequatur inventore animi ab aspernatur et ea!
                Fugit dolorum rem, animi dolor, perspiciatis dolorem, omnis nesciunt accusantium maxime ut officia voluptatem! Esse, rem ipsum. Tenetur provident doloremque reiciendis, obcaecati dolore nisi ut impedit nostrum eaque praesentium. Quibusdam?
                Quasi ea incidunt vero aliquam ratione quidem consectetur sequi? Architecto perspiciatis, ipsa voluptatibus soluta odit eius veritatis cupiditate quos. Natus eveniet ea eius voluptatum laudantium porro molestiae a quibusdam officia!
                Magnam, voluptates! Obcaecati quos sit delectus beatae impedit aspernatur cupiditate perferendis magnam? Quibusdam, ad atque veritatis animi magni laborum tenetur! Consequuntur sunt ab et architecto libero perspiciatis asperiores voluptas facilis!
                Quos est cumque aut, nobis quis amet repudiandae labore eius fugit dicta, magnam culpa aliquam nesciunt ullam, laudantium molestiae accusantium consequuntur perferendis asperiores assumenda nam omnis. Magni debitis ratione cumque!</p>
            </div>
        </div>
    </main>

    <section class="contenedor">
        <h2>Mas sobre nosotros</h2>

        <div class="iconos-nosotros">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="icono de seguridad" loading="lazy">
                <h3>Seguridad</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti, ratione dolorem! Vitae culpa
                    laudantium sed quia odit consequatur esse officia tempora recusandae, commodi omnis deleniti
                    reiciendis incidunt, molestias alias eos!</p>
            </div>
            <div class="icono">
                <img src="build/img/icono2.svg" alt="icono de precio" loading="lazy">
                <h3>Precio</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti, ratione dolorem! Vitae culpa
                    laudantium sed quia odit consequatur esse officia tempora recusandae, commodi omnis deleniti
                    reiciendis incidunt, molestias alias eos!</p>
            </div>
            <div class="icono">
                <img src="build/img/icono3.svg" alt="icono de tiempo" loading="lazy">
                <h3>A tiempo</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti, ratione dolorem! Vitae culpa
                    laudantium sed quia odit consequatur esse officia tempora recusandae, commodi omnis deleniti
                    reiciendis incidunt, molestias alias eos!</p>
            </div>
        </div>
    </section>

    <?php
incluirTemplate('footer');
?>

    <script src="build/js/bundle.min.js"></script>
</body>
</html>