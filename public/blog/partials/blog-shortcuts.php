
<!-- <?php include_once './articles.php'; ?> -->
<div class="blog-template-shortcuts">
    <!-- Links to other articles -->
    <div class="related-links-container">
        <div class="related-links-header">
            <span>Enlaces relacionados</span>
        </div>
        <div class="related-links-body">
        <?php
            // Mezcla el array $data para asegurarte de que los elementos estén en un orden aleatorio
            shuffle($data);

            // Obtén los primeros 4 artículos después de mezclar el array
            $random_articles = array_slice($data, 0, 4);

            // Itera sobre los artículos aleatorios para mostrarlos
            if(count($random_articles) === 0) {
                ?>
                    <div>
                        <p>No hay articulos para cargar</p>
                    </div>
                <?php
            }

            foreach ($random_articles as $article):
                ?>
                <a href="<?php echo $article['url']; ?>">
                    <div class="related-link-card">
                        <div class="related-link-card-description">
                            <p class="related-link-card-title"><?php echo $article['title']; ?></p>
                            <p class="related-link-card-date"><?php echo $article['date']; ?></p>
                        </div>
                        <img src="https://dentalhousetijuana.com/images/right-arrow.png" alt="articulos de odontologia"/>
                    </div>
                </a>
                <?php
            endforeach;

            ?>
        </div>
    </div>
    <!-- Sign up for newsletter -->
    <form class="signup-container contact-form">
        <div class="signup-header">
            <span>Unete al newsletter</span>
        </div>
        <div class="signup-body">
            <div class="input-block">
                <label for="name">Nombre: </label>
                <input type="text" />
            </div>
            <div class="input-block">
                <label for="name">Correo: </label>
                <input type="email" />
            </div>
            <button class="btn-red" type="submit">unirse</button>
        </div>
    </form>
    <!-- Categories -->
    <!-- <div class="categories-container">
        <div class="categories-header">
            <span>Categorías</span>
        </div>
        <div class="categories-body">
            <p>Desarrollo web (35)</p>
            <p>Diseño gráfico (20)</p>
            <p>Fotografía (5)</p>
            <p>SEO (10)</p>
        </div>
    </div> -->
</div>