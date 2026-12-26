<div class="k-ds k-reglement-page">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-07.jpg') ?>" alt="Degenschermers in een partij"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/wedstrijden') ?>">Wedstrijden</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Wedstrijdreglement</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Wedstrijdreglement</h1>
      <p class="k-lead k-page-header__intro">De regels op de loper. Van de eerste groet tot de beslissende treffer.</p>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#partij" data-id="partij" class="k-sectionnav__link">Wedstrijdverloop</a></li>
        <li><a href="#wapens" data-id="wapens" class="k-sectionnav__link">Treffers</a></li>
        <li><a href="#kaarten" data-id="kaarten" class="k-sectionnav__link">Kaarten</a></li>
        <li><a href="#passiviteit" data-id="passiviteit" class="k-sectionnav__link">Passiviteit</a></li>
        <li><a href="#categorieen" data-id="categorieen" class="k-sectionnav__link">Categorieën</a></li>
        <li><a href="#materiaal" data-id="materiaal" class="k-sectionnav__link">Materiaal</a></li>
        <li><a href="#documenten" data-id="documenten" class="k-sectionnav__link">Documenten</a></li>
      </ol>
    </div>
  </nav>
  <section id="partij" class="k-reglement-band" aria-labelledby="partij-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">01 / Op de loper</p>
        <h2 id="partij-title">De partij in het kort</h2>
      </div>
      <div class="k-reglement-body">
        <h3 class="k-rule-subhead">Partijduur</h3>
        <dl class="k-rule-metrics">
          <div>
            <dt>Poule</dt>
            <dd><strong>5</strong> treffers<span>Max. 3 minuten</span></dd>
          </div>
          <div>
            <dt>Directe eliminatie</dt>
            <dd><strong>15</strong> treffers<span>3 × 3 minuten, 1 minuut pauze</span></dd>
          </div>
          <div>
            <dt>Veteranen (eliminatie)</dt>
            <dd><strong>10</strong> treffers<span>2 × 3 minuten, 1 minuut pauze</span></dd>
          </div>
          <div>
            <dt>Gelijke eindstand</dt>
            <dd><strong>+1</strong> minuut<span>Met vooraf gelote voorrang</span></dd>
          </div>
        </dl>
        <p class="k-rule-note">
          <strong>Sabel:</strong> in de eliminatie stopt de eerste periode ook bij 8 treffers (veteranen: 5). Jeugdwedstrijden kunnen afwijken; kijk in de uitnodiging.
        </p>
        <ol class="k-rule-sequence">
          <li>
            <span>1</span>
            <div>
              <strong>Groet</strong>
              <p>Materiaalcontrole en groet aan tegenstander, scheidsrechter en publiek.</p>
            </div>
          </li>
          <li>
            <span>2</span>
            <div>
              <strong>Scherm</strong>
              <p>Start bij “Allez”. Stop meteen bij “Halte”.</p>
            </div>
          </li>
          <li>
            <span>3</span>
            <div>
              <strong>Sluit af</strong>
              <p>Wacht op de beslissing en eindig met de schermgroet.</p>
            </div>
          </li>
        </ol>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Hoe werken poule en eliminatie?</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>
                <strong>Poule.</strong> Je schermt tegen iedereen in je groep. Daarna volgt een tussenstand: eerst telt het percentage gewonnen partijen, dan het treffersverschil (gegeven min ontvangen treffers) en dan het aantal gegeven treffers. Die stand bepaalt je plaats in het afvalschema. Bij sommige wedstrijden valt na de poules al een deel van de schermers af.
              </p>
              <p>
                <strong>Directe eliminatie.</strong> De hoogst geplaatste schermer treft de laagst geplaatste. Wie wint, gaat door naar de volgende ronde; wie verliest, ligt eruit.
              </p>
              <p>
                <strong>Tijd op?</strong> Dan wint wie de meeste treffers heeft. Staat het gelijk, dan wordt eerst geloot wie voorrang krijgt en volgt een extra minuut. De eerste treffer beslist; valt er geen treffer, dan wint de schermer met voorrang. Dit geldt in de poule en in de eliminatie.
              </p>
            </div>
          </details>
        </div>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf#page=14" target="_blank" rel="noopener noreferrer">FIE Technical Rules t.38–t.42</a>
        </p>
      </div>
    </div>
  </section>
  <section id="wapens" class="k-reglement-band k-reglement-band--subtle" aria-labelledby="wapens-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">02 / Wat telt?</p>
        <h2 id="wapens-title">Treffers per wapen</h2>
        <p>Het apparaat registreert. De scheidsrechter beslist.</p>
      </div>
      <div class="k-reglement-body">
        <div class="k-rule-weapons" role="group" aria-label="Wapenregels">
          <button data-toggle="rules" data-value="floret" type="button" aria-pressed="true">Floret</button><button data-toggle="rules" data-value="degen" type="button" aria-pressed="false">Degen</button><button data-toggle="rules" data-value="sabel" type="button" aria-pressed="false">Sabel</button>
        </div>
        <dl data-panel="rules" data-value="floret" class="k-rule-weapon-facts" aria-live="polite">
          <div>
            <dt>Trefvlak</dt>
            <dd>De romp, inclusief het geleidende deel van de maskerbaard</dd>
          </div>
          <div>
            <dt>Hoe raak je?</dt>
            <dd>Met de punt</dd>
          </div>
          <div>
            <dt>Twee lampen</dt>
            <dd>
              De scheidsrechter bepaalt wie voorrang had. Een correct uitgevoerde aanval gaat voor een tegenaanval; na een geslaagde parade heeft de riposte voorrang. Vallen twee aanvallen echt tegelijk, dan telt geen van beide.
            </dd>
          </div>
          <div>
            <dt>Buiten het trefvlak</dt>
            <dd>
              Het witte lampje gaat aan. De actie stopt en er valt geen punt. Raakt de schermer met voorrang buiten het trefvlak, dan telt ook de geldige treffer van de tegenstander niet.
            </dd>
          </div>
        </dl>
        <dl data-panel="rules" data-value="degen" hidden="" class="k-rule-weapon-facts" aria-live="polite">
          <div>
            <dt>Trefvlak</dt>
            <dd>Het hele lichaam, van masker tot voet</dd>
          </div>
          <div>
            <dt>Hoe raak je?</dt>
            <dd>Met de punt</dd>
          </div>
          <div>
            <dt>Twee lampen</dt>
            <dd>
              Er is geen voorrang: alleen de tijd telt. Raken beide schermers binnen 40 tot 50 milliseconden, dan krijgen ze allebei een punt. Is het verschil groter, dan gaat alleen de lamp van de eerste treffer aan.
            </dd>
          </div>
          <div>
            <dt>Buiten het trefvlak</dt>
            <dd>Bestaat bij degen niet, want het hele lichaam telt. Een treffer op de geaarde loper of op de kom van het wapen registreert het apparaat niet.</dd>
          </div>
        </dl>
        <dl data-panel="rules" data-value="sabel" hidden="" class="k-rule-weapon-facts" aria-live="polite">
          <div>
            <dt>Trefvlak</dt>
            <dd>Boven de heuplijn, inclusief hoofd en armen, maar niet de handen</dd>
          </div>
          <div>
            <dt>Hoe raak je?</dt>
            <dd>Met de punt en de snijkanten</dd>
          </div>
          <div>
            <dt>Twee lampen</dt>
            <dd>
              Net als bij floret bepaalt de scheidsrechter wie voorrang had: een aanval gaat voor een tegenaanval, na een parade heeft de riposte voorrang. Vallen twee aanvallen echt tegelijk, dan telt geen van beide.
            </dd>
          </div>
          <div>
            <dt>Buiten het trefvlak</dt>
            <dd>Er is geen wit lampje: het apparaat registreert alleen geldige treffers. Een treffer buiten het trefvlak telt niet en de partij gaat gewoon door.</dd>
          </div>
        </dl>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer">FIE Technical Rules t.76–t.106 (conventies per wapen)</a>
        </p>
      </div>
    </div>
  </section>
  <section id="kaarten" class="k-reglement-band" aria-labelledby="kaarten-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">03 / Overtredingen</p>
        <h2 id="kaarten-title">Drie kleuren,<br/>drie gevolgen</h2>
        <p>Niet elke overtreding begint met geel.</p>
      </div>
      <div class="k-reglement-body">
        <ul class="k-rule-card-comparison">
          <li>
            <span class="k-penalty-card__swatch k-penalty-card__swatch--yellow" aria-hidden="true"></span>
            <h3>Waarschuwing</h3>
            <p>Bij bepaalde overtredingen krijg je eerst geel. Herhaling kan rood opleveren.</p>
          </li>
          <li>
            <span class="k-penalty-card__swatch k-penalty-card__swatch--red" aria-hidden="true"></span>
            <h3>Straftreffer</h3>
            <p>Je tegenstander krijgt een punt. Soms volgt direct rood, zonder waarschuwing.</p>
          </li>
          <li>
            <span class="k-penalty-card__swatch k-penalty-card__swatch--black" aria-hidden="true"></span>
            <h3>Uitsluiting</h3>
            <p>Bij ernstige overtredingen: uitsluiting van de competitie en mogelijk verdere sancties.</p>
          </li>
        </ul>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Gedrag, masker en grenzen van de loper</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <ul>
                <li>Houd je masker op tot “Halte” en vraag daarna om uitleg.</li>
                <li>Gevaarlijk schermen, opzettelijke botsingen en onsportief gedrag kunnen worden bestraft.</li>
                <li>Met beide voeten over de achterlijn? Je tegenstander krijgt een treffer. Voor de zijlijn gelden andere regels.</li>
              </ul>
            </div>
          </details>
        </div>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf#page=49" target="_blank" rel="noopener noreferrer">FIE Technical Rules t.158–t.170 (sanctietabel)</a>
        </p>
      </div>
    </div>
  </section>
  <section id="passiviteit" class="k-reglement-band k-reglement-band--subtle" aria-labelledby="passiviteit-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">04 / Actief blijven</p>
        <h2 id="passiviteit-title">Passiviteit</h2>
        <p>Individuele directe eliminatie en equipewedstrijden. Niet in de poule.</p>
      </div>
      <div class="k-reglement-body">
        <div class="k-rule-clock">
          <?= icon('clock3') ?><strong>60<span>seconden</span></strong>
          <p>Schermtijd zonder treffer of treffer buiten het trefvlak?<br/><b>De scheidsrechter roept “Halte”.</b></p>
        </div>
        <ol class="k-rule-passivity">
          <li>
            <span class="k-penalty-card__swatch k-penalty-card__swatch--red" aria-hidden="true"></span>
            <div>
              <span class="k-rule-passivity__moment">Eerste keer</span>
              <h3>P-rood voor beide schermers</h3>
              <p>Beide tegenstanders krijgen een straftreffer. De partij gaat verder.</p>
            </div>
          </li>
          <li>
            <span class="k-penalty-card__swatch k-penalty-card__swatch--black" aria-hidden="true"></span>
            <div>
              <span class="k-rule-passivity__moment">Tweede keer in dezelfde partij</span>
              <h3>P-zwart voor één schermer</h3>
              <p>
                Wie achterstaat, verliest de partij. Bij gelijke stand beslist de oorspronkelijke startplaatsing, niet de plaatsing na de poules. Volgens de FIE volgt die uit de FIE-ranglijst; niet-gerangschikte schermers worden onderling ingeloot.
              </p>
            </div>
          </li>
        </ol>
        <div class="k-rule-score">
          <span>Voorbeeld · eerste P-rood</span><strong>6–4</strong><?= icon('arrow-right') ?><strong>7–5</strong><span>Beiden krijgen een straftreffer.</span>
        </div>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Wanneer begint de minuut opnieuw?</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <ul>
                <li>Na elke treffer, ook een treffer buiten het trefvlak.</li>
                <li>Na elke geannuleerde treffer en elke straftreffer, dus ook na P-rood.</li>
                <li>Aan het begin van elke periode, en bij equipes aan het begin van elke estafettebeurt.</li>
                <li>
                  Het gaat om schermtijd: de klok loopt alleen tussen “Allez” en “Halte”. Alleen bewegen, aanvallen of een gewone onderbreking zonder zo’n gebeurtenis zet de minuut niet opnieuw op nul.
                </li>
              </ul>
              <p class="k-rule-ref">
                <?= icon('file-text') ?><span>Bron:</span><a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf#page=41" target="_blank" rel="noopener noreferrer">FIE t.124.3.d: herstart van de minuut</a>
              </p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Uitzonderingen en equipewedstrijden</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <ul>
                <li>Bij 14–14 (individueel) en 44–44 (equipe) worden geen P-kaarten gegeven.</li>
                <li>In de extra minuut na een gelijke eindstand geldt de regel niet.</li>
                <li>P-kaarten staan los van gewone kaarten. P-zwart betekent verlies van de partij, niet de disciplinaire uitsluiting van een gewone zwarte kaart.</li>
                <li>
                  Equipes: eerst P-rood voor beide teams, bij herhaling P-zwart voor het team dat achterstaat. Bij gelijke stand verliest het team met de lagere startplaatsing op de ranglijst.
                </li>
                <li>Nationale en jeugdwedstrijden kunnen een eerdere FIE-versie of eigen afwijkingen hanteren. Kijk in de uitnodiging.</li>
              </ul>
            </div>
          </details>
        </div>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf#page=39" target="_blank" rel="noopener noreferrer">FIE Technical Rules t.124 (augustus 2026)</a>
        </p>
      </div>
    </div>
  </section>
  <section id="categorieen" class="k-reglement-band" aria-labelledby="categorieen-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">05 / Inschrijven</p>
        <h2 id="categorieen-title">Leeftijds­categorieën</h2>
        <p>U staat voor “under”: jonger dan.</p>
      </div>
      <div class="k-reglement-body">
        <ul class="k-rule-ages">
          <li>
            <strong>U10</strong>
            <h3>Kuikens</h3>
            <p>7–9 jaar</p>
          </li>
          <li>
            <strong>U12</strong>
            <h3>Benjamins</h3>
            <p>10–11 jaar</p>
          </li>
          <li>
            <strong>U14</strong>
            <h3>Pupillen</h3>
            <p>12–13 jaar</p>
          </li>
          <li>
            <strong>U17</strong>
            <h3>Cadetten</h3>
            <p>Jonger dan 17 op de peildatum</p>
          </li>
          <li>
            <strong>U20</strong>
            <h3>Junioren</h3>
            <p>Jonger dan 20 op de peildatum</p>
          </li>
          <li>
            <strong>U23</strong>
            <h3>Onder 23</h3>
            <p>Apart circuit, bijvoorbeeld FFE: maximaal 22 jaar</p>
          </li>
          <li>
            <strong>Open</strong>
            <h3>Senioren</h3>
            <p>Geen maximumleeftijd</p>
          </li>
          <li>
            <strong>40+</strong>
            <h3>Veteranen</h3>
            <p>Groepen 40–49 · 50–59 · 60–69 · 70+</p>
          </li>
        </ul>
        <p class="k-rule-note">
          Bij het JPT blijf je in principe het hele seizoen in dezelfde categorie. Voor FIE-cadetten en -junioren geldt 31 december van het seizoen als peildatum; veteranen worden ingedeeld naar hun leeftijd in het wedstrijdjaar. U23-circuits kunnen eigen toelatingsregels hanteren. Controleer de geboortejaren en deelname aan oudere categorieën in de uitnodiging.
        </p>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf#page=7') ?>" target="_blank" rel="noopener noreferrer">Handleiding JPT (leeftijdscategorieën)</a><a href="https://static.fie.org/uploads/40/204282-Organisation%20rules%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer">FIE Organisation Rules o.29 / o.114</a><a href="<?= asset('docs/source/handboek-schermer-2025.pdf') ?>" target="_blank" rel="noopener noreferrer">Handboek Schermer 2025</a>
        </p>
      </div>
    </div>
  </section>
  <section id="materiaal" class="k-reglement-band k-reglement-band--subtle" aria-labelledby="materiaal-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">06 / Veiligheid</p>
        <h2 id="materiaal-title">Materiaaleisen</h2>
        <p>KNAS-basistabel uit 2010 voor wedstrijdsport. Controleer ook de actuele wedstrijdvoorwaarden.</p>
      </div>
      <div class="k-reglement-body">
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-visually-hidden">Minimale beschermingswaarden per categorie (in newton)</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Categorie</th>
                <th role="columnheader" scope="col">Vest en broek</th>
                <th role="columnheader" scope="col">Ondervest</th>
                <th role="columnheader" scope="col">Masker</th>
                <th role="columnheader" scope="col">Kling</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Kuikens en benjamins</td>
                <td role="cell" data-label="Vest en broek">350 N</td>
                <td role="cell" data-label="Ondervest">800 N</td>
                <td role="cell" data-label="Masker">350 N</td>
                <td role="cell" data-label="Kling">Normaal (maat 0)</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Pupillen</td>
                <td role="cell" data-label="Vest en broek">800 N</td>
                <td role="cell" data-label="Ondervest">800 N</td>
                <td role="cell" data-label="Masker">1600 N</td>
                <td role="cell" data-label="Kling">Normaal (maat 5) · sabel S2000+</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Cadetten, junioren en senioren</td>
                <td role="cell" data-label="Vest en broek">800 N</td>
                <td role="cell" data-label="Ondervest">800 N</td>
                <td role="cell" data-label="Masker">1600 N</td>
                <td role="cell" data-label="Kling">FIE-keurmerk (floret/degen) · sabel S2000+</td>
              </tr>
            </tbody>
          </table>
        </div>
        <ul class="k-rule-facts">
          <li><strong>Floret</strong> Lamé (elektrisch vest), masker met geleidende keellap en fil de masque (maskerkabel).</li>
          <li><strong>Degen</strong> Geen geleidende kleding nodig. Wel een elektrische degen en fil de corps (lichaamskabel).</li>
          <li><strong>Sabel</strong> Lamé, elektrisch masker met fil de masque en een geleidende manchet of sabelhandschoen.</li>
        </ul>
        <p class="k-rule-note">
          Bij alle wapens heb je een elektrisch wapen en een fil de corps nodig; neem van beide een reserve mee. <strong>Jeugdpuntentoernooi:</strong> voor alle leeftijden een ondervest van 800 N. Andere recreatieve wedstrijden kunnen afwijken.
        </p>
        <p class="k-rule-note">De scheidsrechter kan materiaal afkeuren. Bij internationale wedstrijden gelden de FIE-eisen.</p>
        <p class="k-rule-ref">
          <?= icon('file-text') ?><span>Bron:</span><a href="https://www.knas.nl/sites/www.knas.nl/files/file/487/Veiligheids-%20en%20Materiaaleisen%202010.pdf" target="_blank" rel="noopener noreferrer">Veiligheids- en materiaaleisen KNAS 2010 (pdf)</a><a href="https://static.fie.org/uploads/40/204156-book%20material%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer">FIE Material Rules augustus 2026 (pdf)</a><a href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf#page=6') ?>" target="_blank" rel="noopener noreferrer">Handleiding JPT (materiaal)</a>
        </p>
      </div>
    </div>
  </section>
  <section id="documenten" class="k-reglement-band" aria-labelledby="documenten-title">
    <div class="k-container k-reglement-layout">
      <div class="k-reglement-heading">
        <p class="k-eyebrow">De officiële basis</p>
        <h2 id="documenten-title">Documenten</h2>
        <p>Deze pagina vat de regels samen. Bij twijfel gelden de officiële documenten.</p>
      </div>
      <div class="k-reglement-body">
        <div class="k-grid k-grid--2">
          <div>
            <h3 class="k-rule-subhead">KNAS</h3>
            <ul class="k-rule-documents">
              <li>
                <a href="<?= asset('docs/policy/algemeen-reglement-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Algemeen Reglement</span><span class="k-rule-documents__type">2025 · PDF</span></a>
              </li>
              <li>
                <a href="https://www.knas.nl/sites/www.knas.nl/files/file/487/Veiligheids-%20en%20Materiaaleisen%202010.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Veiligheids- en materiaaleisen</span><span class="k-rule-documents__type">2010 · PDF</span></a>
              </li>
              <li>
                <a href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Handleiding jeugdpuntentoernooi</span><span class="k-rule-documents__type">2025–2026 · PDF</span></a>
              </li>
              <li>
                <a href="https://www.knas.nl/sites/www.knas.nl/files/file/207/Handboek%20voor%20de%20Scheidsrechter.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Handboek voor de scheidsrechter</span><span class="k-rule-documents__type">PDF</span></a>
              </li>
              <li>
                <a href="https://www.knas.nl/sites/www.knas.nl/files/file/213/Wedstrijd%20Reglement%20-%20Reclame.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Wedstrijdreglement reclame</span><span class="k-rule-documents__type">PDF</span></a>
              </li>
            </ul>
          </div>
          <div>
            <h3 class="k-rule-subhead">FIE (Engelstalig)</h3>
            <ul class="k-rule-documents">
              <li>
                <a href="https://static.fie.org/uploads/40/204126-Technical%20rules%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Technical Rules</span><span class="k-rule-documents__type">aug. 2026 · PDF</span></a>
              </li>
              <li>
                <a href="https://static.fie.org/uploads/40/204156-book%20material%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Material Rules</span><span class="k-rule-documents__type">aug. 2026 · PDF</span></a>
              </li>
              <li>
                <a href="https://static.fie.org/uploads/40/204282-Organisation%20rules%20August%202026%20ang.pdf" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Organisation Rules</span><span class="k-rule-documents__type">aug. 2026 · PDF</span></a>
              </li>
              <li>
                <a href="https://fie.org/fie/documents/rules" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Alle actuele FIE-regels</span><span class="k-rule-documents__type">fie.org</span></a>
              </li>
            </ul>
          </div>
        </div>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/scheidsrechters') ?>"><span>Scheidsrechters</span></a>
        </div>
      </div>
    </div>
  </section>
</div>
