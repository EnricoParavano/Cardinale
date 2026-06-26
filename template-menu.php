<?php
/**
 * Template Name: Menù Al Cardinale
 *
 * Pagina del menù: Carne · Cucina & Pesce · Pizza.
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- PAGE HERO -->
<section id="page-hero">
	<div class="page-hero-bg"></div>
	<div class="page-hero-content container">
		<span class="kicker">Remanzacco · Udine · Friuli</span>
		<h1>Il nostro Menù</h1>
		<p class="hero-tagline">La cucina è una storia d'amore</p>
	</div>
</section>

<!-- SECTION NAV -->
<div id="section-nav">
	<div class="section-nav-inner">
		<a href="#carne"  class="sec-nav-link active" data-section="carne">Carne</a>
		<a href="#cucina" class="sec-nav-link"         data-section="cucina">Cucina &amp; Pesce</a>
		<a href="#pizza"  class="sec-nav-link"         data-section="pizza">Pizza</a>
	</div>
</div>

<!-- ═══════════════════════════════════════════════════════
     CARNE
════════════════════════════════════════════════════════ -->
<section id="carne" class="section-pad">
	<div class="watermark">brace</div>
	<div class="container menu-section-inner">

		<div class="menu-section-header">
			<div>
				<span class="kicker">La nostra Carne</span>
				<div class="accent-line"></div>
				<h2 class="section-title">Tagli pregiati,<br><em>braci ardenti</em></h2>
			</div>
			<p class="menu-section-intro">
				Selezioniamo le migliori razze bovine — Simmental IGP, Angus, Wagyu, Piemontese —
				da produttori di fiducia. La brace è accesa ogni giorno: il calore diretto e la mano
				esperta del cuoco esaltano ogni taglio nella sua semplicità autentica.
				Ogni grigliata è accompagnata da patate al forno o fritte.
			</p>
		</div>

		<div class="menu-img-strip">
			<img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80" alt="Carne alla brace" />
			<img src="https://images.unsplash.com/photo-1558030006-450675393462?w=600&q=80" alt="Tagliata di manzo" />
			<img src="https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=600&q=80" alt="Grigliata mista" />
		</div>

		<!-- Consiglio dello chef -->
		<div class="dish-block">
			<p class="dish-block-title">Consiglio dello Chef</p>
			<div class="dish-grid dish-grid-single">
				<div class="dish-item chef-rec">
					<div class="dish-header">
						<span class="dish-name">Tagliata di Suino Iberico Patanegra</span>
						<span class="dish-price">€ 19,00</span>
					</div>
					<span class="dish-desc">Abbalico, Pluma, Secreto, Filettino — con patatine fritte</span>
					<span class="dish-tag">Selezione del cuoco</span>
				</div>
			</div>
		</div>

		<!-- Grigliate -->
		<div class="dish-block">
			<p class="dish-block-title">Dalla Brace</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Fiorentina / Costata di Scottona</span>
						<span class="dish-price">€ 5,50 / etto</span>
					</div>
					<span class="dish-desc">Simmental IGP · Rosa Alpina · Angus Irlanda · La Nobile Selezione Serbia — con patate</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Fiorentina / Costata di Wagyu UK</span>
						<span class="dish-price">€ 9,00 / etto</span>
					</div>
					<span class="dish-desc">Con patate — eccellenza della marmorizzazione Wagyu</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Picanha di Angus — Scozia</span>
						<span class="dish-price">€ 6,00 / etto</span>
					</div>
					<span class="dish-desc">Con patate al forno</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Entrecôte di Scottona</span>
						<span class="dish-price">€ 22,00</span>
					</div>
					<span class="dish-desc">Selezionata e grigliata alla brace</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tagliata di Angus — Nebraska</span>
						<span class="dish-price">€ 17,00</span>
					</div>
					<span class="dish-desc">Su letto di rucola</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Filetto alla Griglia — Razza Piemontese</span>
						<span class="dish-price">€ 23,00</span>
					</div>
					<span class="dish-desc">Il taglio più nobile, cotto con precisione</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Roast-beef — Nebraska da Pascolo Libero</span>
						<span class="dish-price">€ 26,00</span>
					</div>
					<span class="dish-desc">Con patatine fritte</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Roast-beef — America Creekstone Prime</span>
						<span class="dish-price">€ 30,00</span>
					</div>
					<span class="dish-desc">Con patatine fritte — top selection</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Lombatino di Agnello</span>
						<span class="dish-price">€ 22,00</span>
					</div>
					<span class="dish-desc">Alla brace, tenero e aromatico</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tagliata di Anatra</span>
						<span class="dish-price">€ 17,00</span>
					</div>
					<span class="dish-desc">Alla griglia, sapore intenso e deciso</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Grigliata Mista</span>
						<span class="dish-price">€ 15,00</span>
					</div>
					<span class="dish-desc">Selezione del giorno dalla brace</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Salsiccia con Polenta</span>
						<span class="dish-price">€ 9,00</span>
					</div>
					<span class="dish-desc">Salsiccia friulana alla brace con polenta morbida</span>
				</div>
			</div>
		</div>

		<!-- Dalla cucina -->
		<div class="dish-block">
			<p class="dish-block-title">Dalla Cucina</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Scaloppina di Vitello ai Porcini</span>
						<span class="dish-price">€ 12,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Milanese di Pollo</span>
						<span class="dish-price">€ 11,00</span>
					</div>
					<span class="dish-desc">Con patatine fritte</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Braciola di Vitello</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Braciola di Maiale</span>
						<span class="dish-price">€ 9,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Petto di Pollo</span>
						<span class="dish-price">€ 9,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Verdure alla Griglia con Mozzarella</span>
						<span class="dish-price">€ 9,00</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Contorni -->
		<div class="dish-block">
			<p class="dish-block-title">Contorni</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Patate al Forno</span><span class="dish-price">€ 5,00</span></div>
				</div>
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Patate Fritte</span><span class="dish-price">€ 5,00</span></div>
				</div>
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Crocchette di Patate</span><span class="dish-price">€ 5,00</span></div>
				</div>
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Spinaci al Burro o all'Agro</span><span class="dish-price">€ 6,00</span></div>
				</div>
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Contorno Cotto o alla Griglia</span><span class="dish-price">€ 5,00</span></div>
				</div>
				<div class="dish-item">
					<div class="dish-header"><span class="dish-name">Insalata Mista</span><span class="dish-price">€ 5,00</span></div>
				</div>
			</div>
		</div>

		<div class="pdf-cta">
			<a href="<?php echo esc_url( get_template_directory_uri() . '/assets/menu-carne.pdf' ); ?>" class="btn btn-primary">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
				Scarica il menù Carne (PDF)
			</a>
			<span class="pdf-note">Aggiornato stagionalmente · Può contenere allergeni</span>
		</div>

		<div class="menu-note">
			*In mancanza di prodotti freschi possono essere utilizzati prodotti surgelati, congelati o crioconservati.
			Per informazioni sugli allergeni rivolgersi al personale in servizio (Reg. CE n. 1169/2011).
		</div>

	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     CUCINA & PESCE
════════════════════════════════════════════════════════ -->
<section id="cucina" class="section-pad">
	<div class="watermark">mare</div>
	<div class="container menu-section-inner">

		<div class="menu-section-header">
			<div>
				<span class="kicker">Cucina &amp; Pesce</span>
				<div class="accent-line"></div>
				<h2 class="section-title">Dal territorio<br><em>e dall'Adriatico</em></h2>
			</div>
			<p class="menu-section-intro">
				Il pesce arriva fresco ogni mattina dall'Adriatico — branzini, orate, rombi,
				seppie e crostacei selezionati con cura. Accanto ai piatti di mare, una proposta
				di cucina del territorio: pasta fatta in casa, risotti stagionali e antipasti
				che raccontano il Friuli autentico.
			</p>
		</div>

		<div class="menu-img-strip">
			<img src="https://images.unsplash.com/photo-1559410545-0bdcd187e0a6?w=600&q=80" alt="Pesce fresco" />
			<img src="https://images.unsplash.com/photo-1534482421-64566f976cfa?w=600&q=80" alt="Antipasto di mare" />
			<img src="https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=600&q=80" alt="Cucina di territorio" />
		</div>

		<!-- Antipasti -->
		<div class="dish-block">
			<p class="dish-block-title">Antipasti di Terra</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Antipasto Al Cardinale</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Tagliere salumi e formaggi</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Prosciutto San Daniele 30 Mesi</span>
						<span class="dish-price">€ 13,00</span>
					</div>
					<span class="dish-desc">Con mozzarella di bufala campana</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Burrata Pugliese</span>
						<span class="dish-price">€ 11,00</span>
					</div>
					<span class="dish-desc">Con rucola, fior di capperi e pomodorini</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Carpaccio di Angus</span>
						<span class="dish-price">€ 13,00</span>
					</div>
					<span class="dish-desc">Su letto di rucola con scaglie di parmigiano e pinoli</span>
				</div>
			</div>
		</div>

		<div class="dish-block">
			<p class="dish-block-title">Antipasti di Pesce</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Antipasto Misto Mare Freddo*</span>
						<span class="dish-price">€ 17,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Antipasto Misto Gratinato*</span>
						<span class="dish-price">€ 18,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Capasanta Gratinata*</span>
						<span class="dish-price">€ 14,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Insalata di Mare</span>
						<span class="dish-price">€ 16,00</span>
					</div>
					<span class="dish-desc">Con vongole, cozze e dadolata di verdure di stagione</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Carpaccio di Salmone</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Con crostini</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Sauté di Cozze e Vongole</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Pepata di Cozze</span>
						<span class="dish-price">€ 12,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Baccalà Mantecato</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Con crostini di pane, scaglie di mandorla e profumo di caffè</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Cocktail Salsa Rosa*</span>
						<span class="dish-price">€ 11,00</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Primi -->
		<div class="dish-block">
			<p class="dish-block-title">Primi Piatti</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Paccheri con Ragù di Astice*</span>
						<span class="dish-price">€ 19,00 / cad.</span>
					</div>
					<span class="dish-desc">Minimo 2 persone</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Spaghetti alla Scogliera*</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Spaghetti alle Vongole</span>
						<span class="dish-price">€ 14,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Risotto ai Frutti di Mare*</span>
						<span class="dish-price">€ 12,00 / cad.</span>
					</div>
					<span class="dish-desc">Minimo 2 persone</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Panciotti Ripieni*</span>
						<span class="dish-price">€ 14,00</span>
					</div>
					<span class="dish-desc">Con capesante, zucchine e gamberi</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Spaghetti di Gragnano Cacio e Pepe</span>
						<span class="dish-price">€ 11,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Paccheri Pomodoro Fresco e Burratina</span>
						<span class="dish-price">€ 11,00</span>
					</div>
					<span class="dish-desc">Con basilico</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Pennette alla Mediterranea</span>
						<span class="dish-price">€ 8,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tagliatelle ai Funghi Porcini</span>
						<span class="dish-price">€ 11,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tagliatelle San Daniele e Rucola</span>
						<span class="dish-price">€ 10,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Penne al Ragù</span>
						<span class="dish-price">€ 7,50</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Gnocchetti di Patate</span>
						<span class="dish-price">€ 8,00</span>
					</div>
					<span class="dish-desc">Con burro fuso e ricotta affumicata</span>
				</div>
			</div>
		</div>

		<!-- Secondi di pesce -->
		<div class="dish-block">
			<p class="dish-block-title">Secondi di Pesce</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Branzino al Forno con Patate</span>
						<span class="dish-price">€ 17,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Orata al Forno con Patate</span>
						<span class="dish-price">€ 17,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Branzino ai Ferri</span>
						<span class="dish-price">€ 17,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Orata ai Ferri</span>
						<span class="dish-price">€ 16,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Filetto di Rombo Fresco al Forno</span>
						<span class="dish-price">€ 20,00</span>
					</div>
					<span class="dish-desc">Con patate, olive taggiasche e pomodorini</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Filetto di Rombo Fresco alla Griglia</span>
						<span class="dish-price">€ 18,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Coda di Rospo al Forno</span>
						<span class="dish-price">€ 16,00</span>
					</div>
					<span class="dish-desc">Con patate</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Coda di Rospo ai Ferri</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tagliata di Tonno Fresco</span>
						<span class="dish-price">€ 18,00</span>
					</div>
					<span class="dish-desc">Su letto di misticanza e pomodorino datterino</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Costata di Pesce Spada alla Brace</span>
						<span class="dish-price">€ 17,00</span>
					</div>
					<span class="dish-desc">Con bruschettina al pomodoro datterino</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Seppie ai Ferri</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Sogliola ai Ferri</span>
						<span class="dish-price">€ 18,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Fritto Misto</span>
						<span class="dish-price">€ 17,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Calamari Fritti</span>
						<span class="dish-price">€ 15,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Calamari alla Griglia</span>
						<span class="dish-price">€ 16,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Scampi alla Griglia</span>
						<span class="dish-price">€ 20,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Gamberoni alla Griglia</span>
						<span class="dish-price">€ 18,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Grigliata di Pesce</span>
						<span class="dish-price">€ 20,00</span>
					</div>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Rombo al Forno — 1,2 kg ca.</span>
						<span class="dish-price">€ 48,00</span>
					</div>
					<span class="dish-desc">Consigliato per 2 persone · Con patate</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Branzino al Sale — 1,2 kg ca.</span>
						<span class="dish-price">€ 45,00</span>
					</div>
					<span class="dish-desc">Consigliato per 2 persone</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Branzino al Forno — 1,2 kg ca.</span>
						<span class="dish-price">€ 45,00</span>
					</div>
					<span class="dish-desc">Consigliato per 2 persone · Con patate</span>
				</div>
			</div>
		</div>

		<div class="pdf-cta">
			<a href="<?php echo esc_url( get_template_directory_uri() . '/assets/menu-cucina.pdf' ); ?>" class="btn btn-primary">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
				Scarica il menù Cucina &amp; Pesce (PDF)
			</a>
			<span class="pdf-note">Pesce fresco secondo disponibilità giornaliera</span>
		</div>

		<div class="menu-note">
			*In mancanza di prodotti freschi possono essere utilizzati prodotti surgelati, congelati o crioconservati.
		</div>

	</div>
</section>

<div class="divider"></div>

<!-- ═══════════════════════════════════════════════════════
     PIZZA
════════════════════════════════════════════════════════ -->
<section id="pizza" class="section-pad">
	<div class="watermark">impasto</div>
	<div class="container menu-section-inner">

		<div class="menu-section-header">
			<div>
				<span class="kicker">Le nostre Pizze</span>
				<div class="accent-line"></div>
				<h2 class="section-title">Lievitazione lenta,<br><em>gusto autentico</em></h2>
			</div>
			<p class="menu-section-intro">
				Il nostro impasto riposa a lungo prima di essere lavorato.
				Le Pizze d'Autore sono preparate con grano 100% italiano, farina macinata a pietra
				e alta digeribilità — per un'esperienza che va oltre la pizza tradizionale.
				Tutta la carta è disponibile anche in versione <strong>senza glutine</strong> (+€ 1,50).
			</p>
		</div>

		<div class="menu-img-strip">
			<img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600&q=80" alt="Pizza gourmet" />
			<img src="https://images.unsplash.com/photo-1593560708920-61dd98c46a4e?w=600&q=80" alt="Pizza napoletana" />
			<img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&q=80" alt="Ingredienti pizza" />
		</div>

		<!-- Tradizionali - selezione -->
		<div class="dish-block">
			<p class="dish-block-title">Pizze Tradizionali — Selezione</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Al Cardinale</span>
						<span class="dish-price">€ 11,00</span>
					</div>
					<span class="dish-desc">Fantasia del pizzaiolo</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">O' Scarpariello</span>
						<span class="dish-price">€ 13,50</span>
					</div>
					<span class="dish-desc">Straccetti di pomodori confit, fiordilatte di Agerola, pomodoro secco, acciughe del Cantabrico</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Tu sì una cosa grande</span>
						<span class="dish-price">€ 13,00</span>
					</div>
					<span class="dish-desc">Pomodoro, fiordilatte di Agerola, porcini, salsiccia, noci, gocce di gorgonzola</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Regina Margherita</span>
						<span class="dish-price">€ 9,00</span>
					</div>
					<span class="dish-desc">Pomodoro, bocconcini di bufala, grana, basilico</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Margherita</span>
						<span class="dish-price">€ 7,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella fiordilatte</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Bufala</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Pomodoro, pomodorini freschi, mozzarella di bufala</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">San Daniele</span>
						<span class="dish-price">€ 9,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, prosciutto crudo</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">4 Formaggi</span>
						<span class="dish-price">€ 9,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, gorgonzola, latteria, grana</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Capricciosa</span>
						<span class="dish-price">€ 9,50</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, prosciutto, funghi, carciofi, grana</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Valtellina</span>
						<span class="dish-price">€ 9,50</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, bresaola, rucola, grana a scaglie</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Salsiccia e Broccoli</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Mozzarella, salsiccia, broccoli "friarielli"</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Ai Frutti di Mare*</span>
						<span class="dish-price">€ 13,00</span>
					</div>
					<span class="dish-desc">Pomodoro, frutti di mare</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Calzone Napoletano</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, ricotta, salame, provola, pepe</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Udinese</span>
						<span class="dish-price">€ 8,50</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, olive</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Speck e Gorgonzola</span>
						<span class="dish-price">€ 11,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, gorgonzola, speck</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Funghi Porcini</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, funghi porcini, grana</span>
				</div>
			</div>
		</div>

		<!-- Pizze speciali -->
		<div class="dish-block">
			<p class="dish-block-title">Pizze Speciali</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Pizza alla Burrata</span>
						<span class="dish-price">€ 10,50</span>
					</div>
					<span class="dish-desc">Pomodoro, pomodorino datterino, grana — dopo cottura: rucola e burrata</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Nord e Sud</span>
						<span class="dish-price">€ 10,50</span>
					</div>
					<span class="dish-desc">Pomodoro, fiordilatte, basilico, spianata calabra, burrata, pomodori secchi, pesto</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Fattoria</span>
						<span class="dish-price">€ 10,00</span>
					</div>
					<span class="dish-desc">Pomodorini gialli e rossi confit, fiordilatte, acciughe, burrata pugliese</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Don Matteo</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Pomodorini confit, fiordilatte, pesto di pistacchio, mortadella, granella di pistacchio</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Sfizio</span>
						<span class="dish-price">€ 9,50</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella, patate al forno, porchetta</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Flaviute</span>
						<span class="dish-price">€ 10,50</span>
					</div>
					<span class="dish-desc">Pomodoro, fiordilatte, rucola, petto d'oca, grana</span>
				</div>
			</div>
		</div>

		<!-- Pizze d'autore -->
		<div class="dish-block">
			<p class="dish-block-title">Pizze d'Autore — Grano 100% Italiano · Farina Macinata a Pietra</p>
			<div class="dish-grid">
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">L'Emiliana</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, crema di pistacchio, pomodorini rossi semisecchi, mortadella IGP, glassa di aceto balsamico e parmigiano reggiano</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Arlecchino</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, carciofi millefoglie pugliesi, salame Felino IGP, pomodorini rossi e gialli semisecchi</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Basca</span>
						<span class="dish-price">€ 13,50</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, pomodorini rossi semisecchi, olive leccino, stracciatella di bufala e acciughe del Cantabrico</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Sibilla</span>
						<span class="dish-price">€ 13,50</span>
					</div>
					<span class="dish-desc">Mozzarella, salsa al pecorino, insalatina fresca, parmigiano reggiano e tartufo</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Valdostana</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, melanzane, zucchine e peperoni grigliati, rucola, lardo affumicato, olive verdi colossal</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Vruscente</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, 'nduja, spianata calabra, fagioli red kidney piccanti e peperoni grigliati</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La 5 Terre</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, pesto alla genovese, stracciatella di bufala, pomodoro lungo semisecco</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">La Costiera</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, scarola brasata, olive leccino, pesce spada affumicato e pepe bianco</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">San Martino</span>
						<span class="dish-price">€ 12,00</span>
					</div>
					<span class="dish-desc">Mozzarella fiordilatte, castagne, taleggio e pancetta affumicata</span>
				</div>
				<div class="dish-item">
					<div class="dish-header">
						<span class="dish-name">Mare e Monti</span>
						<span class="dish-price">€ 14,00</span>
					</div>
					<span class="dish-desc">Pomodoro, mozzarella fiordilatte, funghi porcini, salmone affumicato, sale di Thor, erba cipollina</span>
				</div>
			</div>
		</div>

		<div class="pdf-cta">
			<a href="<?php echo esc_url( get_template_directory_uri() . '/assets/menu-pizza.pdf' ); ?>" class="btn btn-primary">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
				Scarica il menù Pizza (PDF)
			</a>
			<span class="pdf-note">Carta completa delle pizze disponibile su richiesta</span>
		</div>

		<div class="menu-note">
			Senza glutine disponibile su tutta la carta (+€ 1,50) · Preparata in area dedicata.
			*In mancanza di prodotti freschi possono essere utilizzati prodotti surgelati, congelati o crioconservati.
		</div>

	</div>
</section>

<div class="divider"></div>

<?php
get_footer();
