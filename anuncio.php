<?php 
    require 'includes/funciones.php';
    incluirTemplate('header');
?>

    <main class="contenedor seccion contenido-centrado">
      <h1>Casa en Venta Frente Al Bosque</h1>
      <picture>
        <source srcset="build/img/anuncio1.webp" type="image/webp" />
        <source srcset="build/img/anuncio1.jpg" type="image/jpeg" />
        <img src="build/img/anuncio1.jpg" alt="anunucio de casa en venta" loading="lazy"/>
      </picture>
      
      <div class="resumen-propiedad">
        <p class="precio">3,000,000</p>
        <ul class="iconos-caracteristicas">
                        <li>
                            <img loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
                            <p>3</p>
                        </li>
                        <li>
                            <img loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono de estacionamiento">
                            <p>1</p>
                        </li>
                        <li>
                            <img loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono de habitacion">
                            <p>3</p>
                        </li>
                    </ul>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo similique aperiam, maxime minus nihil voluptas a quo soluta veritatis, veniam cumque. Voluptates, iusto architecto. Dolor, vel odit! Facere, sed temporibus.
                    Quos velit repellendus modi facere, accusamus repellat laudantium quod adipisci, sapiente perspiciatis non provident. Alias reiciendis fugit, dolorum unde corrupti commodi, sed ipsa cumque ratione molestiae autem nemo architecto amet!
                    Ad dolores placeat sequi magnam, repellendus enim fugit quam, a architecto itaque nostrum nobis eaque consequuntur vel obcaecati iste tenetur, laudantium nam. Repellat deserunt velit doloribus sint tenetur, dicta quis.
                    Sit assumenda rerum officia vitae quisquam eligendi quas architecto dolor, distinctio vero illo modi corporis repudiandae praesentium nobis fugit nam cumque facere consectetur accusantium. Hic esse id voluptate porro tempora.
                    Earum facere sit, veniam, distinctio consequatur ducimus, dolorum adipisci modi ipsum quo nemo minus eligendi aut cupiditate labore laboriosam dolores quis temporibus quam ea cum et architecto sequi! Praesentium, corrupti?</p>
      </div>
    </main>

    <?php
incluirTemplate('footer');
?>

    <script src="build/js/bundle.min.js"></script>
  </body>
</html>
