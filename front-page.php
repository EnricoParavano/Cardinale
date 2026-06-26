<?php
/**
 * Front page — Homepage Al Cardinale.
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$alc_uri  = get_template_directory_uri();
$alc_menu = alcardinale_menu_url();
$alc_logo = esc_url( $alc_uri . '/assets/logo.png' );
?>

<!-- INTRO SPLASH -->
<div id="intro-splash" aria-hidden="true">
	<img class="splash-logo" src="<?php echo $alc_logo; ?>" alt="Al Cardinale" />
	<div class="splash-line"></div>
</div>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section id="hero">
	<div class="hero-bg"></div>
	<div class="hero-content container">
		<span class="kicker hero-kicker">Remanzacco · Udine · Friuli</span>
		<img src="<?php echo $alc_logo; ?>" alt="Al Cardinale" class="hero-logo" />
		<p class="hero-tagline">Cucina sincera &amp; Gusto raffinato</p>
		<div class="hero-ctas">
			<a href="#menu" class="btn btn-primary">Scopri il menù</a>
			<a href="#prenota" class="btn btn-outline">Prenota ora</a>
		</div>
		<div class="hero-social">
			<a href="#" aria-label="Instagram">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg>
			</a>
			<a href="#" aria-label="Facebook">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
			</a>
			<a href="#" aria-label="TripAdvisor">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="7" cy="13" r="3"/><circle cx="17" cy="13" r="3"/><path d="M2 10c0 0 2.5-4 10-4s10 4 10 4"/><path d="M12 6l-1 4"/></svg>
			</a>
		</div>
	</div>
	<div class="hero-scroll">
		<span>Scorri</span>
		<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M8 3v9M4 8l4 4 4-4"/></svg>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     SPECIALITÀ
════════════════════════════════════════════════════════ -->
<section id="specialita" class="section-pad">
	<div class="watermark">raffinato</div>
	<div class="container">
		<div class="section-header" style="position:relative;z-index:1;">
			<span class="kicker" style="display:block;margin-bottom:14px;">Le Nostre Specialità</span>
			<h2 class="section-title">Materie prime eccellenti<br><em>valorizzate con semplicità</em></h2>
		</div>
		<div class="cards-grid">
			<div class="card">
				<img class="card-img" src="https://images.unsplash.com/photo-1559410545-0bdcd187e0a6?w=800&q=80" alt="Pesce fresco" />
				<div class="card-body">
					<h3 class="card-title">Pesce fresco</h3>
					<p class="card-desc">Dal mare alla tavola, ogni giorno: selezione freschissima di pesce dell'Adriatico, preparata con cura e semplicità per esaltarne il sapore autentico.</p>
				</div>
			</div>
			<div class="card">
				<img class="card-img" src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80" alt="Carne alla brace" />
				<div class="card-body">
					<h3 class="card-title">Carne alla brace</h3>
					<p class="card-desc">Tagli pregiati, braci ardenti, sapori profondi. La tradizione friulana nel piatto — carne selezionata e cotta con la pazienza di chi ama il proprio mestiere.</p>
				</div>
			</div>
			<div class="card">
				<img class="card-img" src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=800&q=80" alt="Pizza gourmet" />
				<div class="card-body">
					<h3 class="card-title">Pizza gourmet</h3>
					<p class="card-desc">Impasto a lunga lievitazione, ingredienti di eccellenza, fantasia del pizzaiolo. Un'esperienza che va oltre la pizza.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     MENU
════════════════════════════════════════════════════════ -->
<section id="menu">
	<div class="menu-bg"></div>
	<p class="menu-heading">Scopri il nostro menù</p>
	<div class="circles-row">
		<a href="<?php echo esc_url( $alc_menu . '#cucina' ); ?>" class="circle-item">
			<span class="circle-label">Piatti a base<br>di pesce</span>
		</a>
		<a href="<?php echo esc_url( $alc_menu . '#carne' ); ?>" class="circle-item">
			<span class="circle-label">Piatti a base<br>di carne</span>
		</a>
		<a href="<?php echo esc_url( $alc_menu . '#pizza' ); ?>" class="circle-item">
			<span class="circle-label">Pizze<br>gourmet</span>
		</a>
		<a href="<?php echo esc_url( $alc_menu . '#cucina' ); ?>" class="circle-item">
			<span class="circle-label">Piatti senza<br>glutine</span>
		</a>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     LA NOSTRA STORIA
════════════════════════════════════════════════════════ -->
<section id="storia" class="section-pad">
	<div class="watermark">gusto</div>
	<div class="container">
		<div class="storia-grid">
			<div class="storia-text">
				<span class="kicker">La Nostra Storia</span>
				<h2 class="section-title" style="margin-top:16px;">La nostra storia nasce<br><em>dall'amore per la buona cucina</em></h2>
				<p>Al Cardinale nasce dall'amore per la terra di Friuli e dalla convinzione che la cucina autentica non abbia bisogno di artifici. Solo ingredienti veri, trattati con rispetto e passione.</p>
				<p>Dal primo giorno, la nostra cucina è aperta a tutti coloro che cercano un pasto genuino in un ambiente caldo e accogliente. Remanzacco è la nostra casa, e ogni ospite che varca la soglia diventa parte di questa storia.</p>
				<p>La tradizione ci guida, la qualità ci distingue, la sincerità ci definisce.</p>
			</div>
			<div>
				<img class="storia-img" src="https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800&q=80" alt="La sala del ristorante Al Cardinale" />
			</div>
		</div>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     LAVORA CON NOI
════════════════════════════════════════════════════════ -->
<section id="lavora">
	<div class="lavora-grid">

		<div class="lavora-photos">
			<img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=800&q=80" alt="Cucina del ristorante" />
			<img src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=800&q=80" alt="Servizio in sala" />
		</div>

		<div class="lavora-right">
			<span class="kicker">Lavora con Noi</span>
			<h2 class="section-title">Entra a far parte<br><em>del nostro team</em></h2>
			<p>Siamo sempre alla ricerca di persone appassionate e orgogliose del proprio lavoro. Se condividi i nostri valori, vogliamo conoscerti.</p>

			<button class="btn-lav-toggle" id="lavToggle" onclick="toggleLavora()">
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="8" y1="2" x2="8" y2="14"/><line x1="2" y1="8" x2="14" y2="8"/></svg>
				Invia la tua candidatura
			</button>

			<div class="lavora-form-wrap" id="lavoraForm">
				<div class="lavora-form-inner">
					<form class="form-grid" style="max-width:100%;" action="#" method="post">
						<div class="form-grid-2">
							<div class="field">
								<label for="lav-nome">Nome</label>
								<input type="text" id="lav-nome" name="nome" placeholder="Il tuo nome" />
							</div>
							<div class="field">
								<label for="lav-cognome">Cognome</label>
								<input type="text" id="lav-cognome" name="cognome" placeholder="Il tuo cognome" />
							</div>
						</div>
						<div class="field">
							<label for="lav-email">Email</label>
							<input type="email" id="lav-email" name="email" placeholder="la.tua@email.it" />
						</div>
						<div class="field">
							<label for="lav-ruolo">Ruolo desiderato</label>
							<select id="lav-ruolo" name="ruolo">
								<option value="" disabled selected>Seleziona un ruolo</option>
								<option value="sala">Sala</option>
								<option value="cucina">Cucina</option>
								<option value="pizza">Pizzeria</option>
								<option value="altro">Altro</option>
							</select>
						</div>
						<div class="field">
							<label for="lav-msg">Presentazione</label>
							<textarea id="lav-msg" name="messaggio" placeholder="Raccontaci di te e della tua esperienza…"></textarea>
						</div>
						<div>
							<button type="submit" class="btn btn-primary">Invia Candidatura</button>
						</div>
					</form>
				</div>
			</div>
		</div>

	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     CUCINA SOSTENIBILE
════════════════════════════════════════════════════════ -->
<section id="sostenibile" class="section-pad">
	<div class="container">
		<div class="sost-inner">
			<span class="kicker">Cucina Sostenibile</span>
			<h2 class="section-title" style="margin-top:16px;margin-bottom:28px;">Il rispetto per<br><em>la nostra terra</em></h2>
			<p>Crediamo che prendersi cura del cibo significhi anche prendersi cura del pianeta. Per questo abbiamo scelto di investire in pannelli fotovoltaici che alimentano la cucina e la sala, riducendo il nostro impatto ambientale e restituendo qualcosa al territorio che ci ha dato tanto.</p>
			<p>Sostenibilità non è una moda — è una responsabilità che prendiamo sul serio ogni giorno, dalla scelta degli ingredienti alla gestione dell'energia.</p>
			<div class="sost-badges">
				<div class="sost-badge">
					<div class="sost-badge-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
					</div>
					<span>Energia solare</span>
				</div>
				<div class="sost-badge">
					<div class="sost-badge-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 6v6l4 2"/></svg>
					</div>
					<span>Filiera corta</span>
				</div>
				<div class="sost-badge">
					<div class="sost-badge-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"/></svg>
					</div>
					<span>Meno sprechi</span>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     PRENOTA UN TAVOLO
════════════════════════════════════════════════════════ -->
<section id="prenota" class="section-pad">
	<div class="container">
		<div class="section-header">
			<span class="kicker" style="display:block;margin-bottom:14px;">Prenota un Tavolo</span>
			<h2 class="section-title">Riserva il tuo<br><em>momento</em></h2>
			<p>Compila il modulo e ti ricontatteremo per confermare la prenotazione. Per prenotazioni urgenti chiama direttamente al +39 0432 XXX XXX.</p>
		</div>
		<form class="form-grid" style="max-width:640px;" action="#" method="post">
			<div class="form-grid-2">
				<div class="field">
					<label for="pr-nome">Nome</label>
					<input type="text" id="pr-nome" name="nome" placeholder="Il tuo nome" />
				</div>
				<div class="field">
					<label for="pr-cognome">Cognome</label>
					<input type="text" id="pr-cognome" name="cognome" placeholder="Il tuo cognome" />
				</div>
			</div>
			<div class="field">
				<label for="pr-tel">Telefono</label>
				<input type="tel" id="pr-tel" name="telefono" placeholder="+39 000 000 0000" />
			</div>
			<div class="form-grid-2">
				<div class="field">
					<label for="pr-data">Data</label>
					<input type="date" id="pr-data" name="data" />
				</div>
				<div class="field">
					<label for="pr-ora">Ora</label>
					<select id="pr-ora" name="ora">
						<option value="" disabled selected>Seleziona orario</option>
						<optgroup label="Pranzo">
							<option>12:00</option><option>12:30</option><option>13:00</option><option>13:30</option><option>14:00</option>
						</optgroup>
						<optgroup label="Cena">
							<option>19:00</option><option>19:30</option><option>20:00</option><option>20:30</option><option>21:00</option><option>21:30</option>
						</optgroup>
					</select>
				</div>
			</div>
			<div class="field">
				<label for="pr-ospiti">Numero ospiti</label>
				<select id="pr-ospiti" name="ospiti">
					<option value="" disabled selected>Quante persone?</option>
					<option>1</option><option>2</option><option>3</option><option>4</option>
					<option>5</option><option>6</option><option>7</option><option>8</option>
					<option>9</option><option>10</option><option>Più di 10</option>
				</select>
			</div>
			<div class="field">
				<label for="pr-note">Note / Richieste particolari</label>
				<textarea id="pr-note" name="note" placeholder="Allergie, occasioni speciali, seggiolone per bambini…"></textarea>
			</div>
			<div class="form-submit">
				<button type="submit" class="btn btn-primary">Prenota ora</button>
			</div>
		</form>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     DELIVERY
════════════════════════════════════════════════════════ -->
<section id="delivery" class="section-pad">
	<div class="watermark">delivery</div>
	<div class="container">
		<div class="delivery-inner">
			<span class="kicker">Delivery a Domicilio</span>
			<h2 class="section-title" style="margin-top:16px;">Al Cardinale<br><em>a casa tua</em></h2>
			<p>Porta il gusto raffinato del nostro ristorante direttamente a tavola tua. Consegniamo a Remanzacco e nei comuni limitrofi — ogni giorno a pranzo e a cena.</p>
			<p>Chiama o scrivi su WhatsApp per ordinare: i nostri piatti arrivano caldi, in packaging curato, pronti da gustare.</p>
			<div class="delivery-ctas">
				<a href="tel:+390432000000" class="btn btn-primary">Chiama per ordinare</a>
				<a href="#" class="btn btn-outline">Ordina su WhatsApp</a>
			</div>
			<div class="delivery-info">
				<div class="delivery-info-item">
					<span class="label">Zona coperta</span>
					<span class="value">Remanzacco &amp; dintorni</span>
				</div>
				<div class="delivery-info-item">
					<span class="label">Pranzo</span>
					<span class="value">12:00 – 14:00</span>
				</div>
				<div class="delivery-info-item">
					<span class="label">Cena</span>
					<span class="value">19:00 – 21:30</span>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     BANCHETTI & CERIMONIE
════════════════════════════════════════════════════════ -->
<section id="banchetti">
	<div class="banchetti-bg"></div>
	<div class="banchetti-content">
		<div class="container">
			<span class="kicker">Banchetti &amp; Cerimonie</span>
			<h2 class="section-title" style="margin-top:20px;">Il tuo giorno<br><em>più bello</em></h2>
			<p>Matrimoni, anniversari, compleanni, cene aziendali. Al Cardinale mette a disposizione la propria sala privata e la cura di un team esperto per rendere ogni evento indimenticabile.</p>
			<div class="banchetti-ctas">
				<a href="#contatti" class="btn btn-primary">Richiedi un preventivo</a>
				<a href="#prenota" class="btn btn-outline">Prenota ora</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
