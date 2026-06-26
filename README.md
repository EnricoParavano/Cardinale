# Al Cardinale — Tema WordPress

Tema su misura per il sito del Ristorante **Al Cardinale** (Remanzacco, Udine).
La radice di questo repository **è** la cartella del tema: va clonata direttamente
dentro `wp-content/themes/`.

## Contenuto

```
alcardinale/
├── style.css            intestazione del tema
├── functions.php        carica CSS/JS, crea la pagina "Menù" all'attivazione
├── header.php           header condiviso (navigazione)
├── footer.php           footer condiviso (contatti)
├── front-page.php       Homepage
├── template-menu.php    Pagina Menù (Carne · Cucina & Pesce · Pizza)
├── index.php            fallback
└── assets/
    ├── css/  base.css · home.css · menu.css
    ├── js/   main.js · home.js · menu.js
    └── logo.png
```

## Installazione (prima volta)

```bash
cd /percorso/al/sito/wp-content/themes
git clone https://github.com/EnricoParavano/Cardinale.git alcardinale
```

Poi in WordPress:

1. **Aspetto → Temi → Al Cardinale → Attiva**
2. All'attivazione il tema crea automaticamente la pagina **Menù** (`/menu/`)
   e imposta il sottotitolo del sito. La homepage usa `front-page.php`.
3. Se i link interni non funzionano, vai in **Impostazioni → Permalink** e
   clicca **Salva** per rigenerare le regole di rewrite.

## Aggiornare il sito (workflow team)

La cartella del tema è il working tree git. Per ricevere gli aggiornamenti:

```bash
cd wp-content/themes/alcardinale
git pull
```

Per pubblicare modifiche:

```bash
git add -A
git commit -m "Descrizione modifica"
git push
```

## Note

- Le immagini delle sezioni usano Unsplash (URL remoti): serve connessione internet.
- I pulsanti "Scarica PDF" nel menù puntano a `assets/menu-*.pdf`: aggiungere i
  file PDF in `assets/` per attivarli.
- Requisiti: WordPress 6.0+, PHP 7.4+.
