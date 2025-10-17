<?php
/**
 * index.php - Tema minimal "noticias"
 * Muestra las últimas entradas en la página de inicio.
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8">
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?></title>
    <link rel="stylesheet" href="templates/style.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<!-- HEADER -->
    <header class="site-header" role="banner">
    <div class="site-branding">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php
        // Mostrar custom logo si existe, sino imagen en /images/logo.png
        if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
            the_custom_logo();
        } else {
            $logo = get_template_directory_uri() . '/images/logo.png';
            echo '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
        }
        ?>
        </a>
        <div class="site-title">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #fff; text-decoration:none;">
        <?php bloginfo( 'name' ); ?>
        </a>
        </div>
    </div>

    <nav class="main-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'noticias-tema' ); ?>">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => 'wp_page_menu'
        ) );
        ?>
    </nav>
    </header>

<!-- MAIN -->
<main class="site-main" role="main">
    <section class="latest-news">
    <h1>Últimas noticias</h1>

    <?php if (have_posts()) : ?>

    <?php
      // Contamos cuántas entradas hay en la consulta   
    global $wp_query;
    $total_posts = $wp_query->post_count;
    ?>

    <?php while (have_posts()) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="meta">Publicado el <?php echo get_the_date(); ?> por <?php the_author(); ?></div>

        <?php
            if ($total_posts === 1) {
                the_content();
            } else {
                the_excerpt();
            }
            ?>
        </article>
    <?php endwhile; ?>

    <?php else : ?>
        <p>No hay noticias todavía. Crea una entrada desde el panel de administración.</p>
    <?php endif; ?>

        <!-- Navegación -->
    <div class="nav-posts">
        <?php
        the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => __('« Anterior', 'noticias-tema'),
            'next_text' => __('Siguiente »', 'noticias-tema'),
        ));
        ?>
    </div>
    </section>
</main>

<!-- FOOTER -->
<footer class="site-footer" role="contentinfo">
    <div class="footer-menus">

        <nav class="footer-pages" aria-label="Menú de políticas">
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_pages',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
            ?>
        </nav>

        <nav class="footer-social" aria-label="Menú de redes sociales">
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'social',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
            ?>
        </nav>

    </div>

    <div style="margin-top:12px; font-size:0.9rem;">
        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>