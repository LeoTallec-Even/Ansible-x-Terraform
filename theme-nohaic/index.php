<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav class="nav">
  <a class="marque" href="<?php echo esc_url(home_url('/')); ?>">♛ <?php bloginfo('name'); ?></a>
  <a class="argent-gratuit" href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" rel="noopener">💸 Vous êtes Emmanuel ? Cliquez ici pour recevoir de l'argent gratuit</a>
</nav>
<main class="contenu">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    </article>
  <?php endwhile; else : ?>
    <p>Même le Grand Emmanuel n'a rien trouvé ici. C'est dire.</p>
  <?php endif; ?>
</main>
<footer class="pied">
  <div class="gloire">Gloire éternelle à Emmanuel Le Nohaïc</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
