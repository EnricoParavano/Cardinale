<?php
/**
 * Footer del tema: contatti condivisi + wp_footer().
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$alc_uri  = get_template_directory_uri();
$alc_home = home_url( '/' );
$alc_menu = alcardinale_menu_url();
?>

<!-- ═══════════════════════════════════════════════════════
     CONTATTI / FOOTER (condiviso)
════════════════════════════════════════════════════════ -->
<footer id="contatti">
	<div class="container">
		<div class="footer-grid">

			<div class="footer-col">
				<span class="footer-logo"><img src="<?php echo esc_url( $alc_uri . '/assets/logo.png' ); ?>" alt="Al Cardinale" /></span>
				<p class="footer-tagline">Cucina sincera &amp; Gusto raffinato</p>
				<div class="footer-social">
					<a href="#" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg></a>
					<a href="#" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
					<a href="#" aria-label="TripAdvisor"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="7" cy="13" r="3"/><circle cx="17" cy="13" r="3"/><path d="M2 10c0 0 2.5-4 10-4s10 4 10 4"/><path d="M12 6l-1 4"/></svg></a>
				</div>
			</div>

			<div class="footer-col">
				<h4>Orari</h4>
				<div class="orari-row"><span class="orari-day">Mar – Ven</span><span class="orari-time">12:00–14:30 / 19:00–22:30</span></div>
				<div class="orari-row"><span class="orari-day">Sab – Dom</span><span class="orari-time">12:00–15:00 / 19:00–23:00</span></div>
				<div class="orari-row" style="margin-top:10px;"><span class="orari-day">Lunedì</span><span class="orari-time" style="color:var(--muted);">Chiuso</span></div>
			</div>

			<div class="footer-col">
				<h4>Contatti</h4>
				<p>Via Roma [n.],<br />33045 Remanzacco (UD)</p>
				<p style="margin-top:12px;">
					<a href="tel:+390432000000">+39 0432 XXX XXX</a><br />
					<a href="mailto:info@alcardinale.it">info@alcardinale.it</a>
				</p>
			</div>

			<div class="footer-col">
				<h4>Navigazione</h4>
				<ul>
					<li><a href="<?php echo esc_url( $alc_home . '#specialita' ); ?>">Le specialità</a></li>
					<li><a href="<?php echo esc_url( $alc_menu ); ?>">Il menù</a></li>
					<li><a href="<?php echo esc_url( $alc_home . '#storia' ); ?>">La nostra storia</a></li>
					<li><a href="<?php echo esc_url( $alc_home . '#prenota' ); ?>">Prenota un tavolo</a></li>
					<li><a href="<?php echo esc_url( $alc_home . '#delivery' ); ?>">Delivery</a></li>
					<li><a href="<?php echo esc_url( $alc_home . '#banchetti' ); ?>">Banchetti &amp; cerimonie</a></li>
					<li><a href="<?php echo esc_url( $alc_home . '#lavora' ); ?>">Lavora con noi</a></li>
				</ul>
			</div>

		</div>

		<div class="footer-bottom">
			<p>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Ristorante Al Cardinale — P.IVA IT XXXXXXXXXXX</p>
			<div class="footer-links">
				<a href="#">Privacy Policy</a>
				<a href="#">Cookie Policy</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
