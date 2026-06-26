<?php
/**
 * Fallback template.
 *
 * Usato solo se non c'è un template più specifico. La homepage usa
 * front-page.php e il menù usa template-menu.php.
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="section-pad">
	<div class="container" style="padding-top:120px;">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h1 class="section-title"><?php the_title(); ?></h1>
					<div class="card-desc" style="margin-top:24px;">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
		else :
			?>
			<h1 class="section-title">Nessun contenuto</h1>
			<p class="card-desc" style="margin-top:16px;">Non è stato trovato nulla in questa pagina.</p>
			<?php
		endif;
		?>
	</div>
</section>

<?php
get_footer();
