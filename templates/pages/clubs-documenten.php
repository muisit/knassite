<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/voor-clubs') ?>">Voor clubs</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Documenten en formulieren</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Documenten en formulieren</h1>
          <p class="k-lead k-page-header__intro">Reglementen, handleidingen en beleidsstukken voor verenigingen op één plek.</p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/epee/epee-1.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/foil/foil-3.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/sabre/sabre-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <div class="k-container k-section k-section--tight-top k-grid k-grid--2">
    <section aria-labelledby="docs-group-0">
      <h2 id="docs-group-0" class="k-block-title">Reglementen</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/policy/algemeen-reglement-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Algemeen Reglement 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= url('/wedstrijden/reglementen') ?>"><?= icon('arrow-right') ?><span>Wedstrijdreglement (samenvatting en FIE-regels)</span><span class="k-rule-documents__type">Pagina</span></a>
        </li>
      </ul>
    </section>
    <section aria-labelledby="docs-group-1">
      <h2 id="docs-group-1" class="k-block-title">Ledenadministratie en clubontwikkeling</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= url('/voor-clubs/ledenadministratie') ?>"><?= icon('arrow-right') ?><span>Leden overschrijven</span><span class="k-rule-documents__type">Pagina</span></a>
        </li>
        <li>
          <a href="<?= url('/voor-clubs/club-oprichten') ?>"><?= icon('arrow-right') ?><span>Witte Vlekkenplan</span><span class="k-rule-documents__type">Pagina</span></a>
        </li>
      </ul>
    </section>
    <section aria-labelledby="docs-group-2">
      <h2 id="docs-group-2" class="k-block-title">Opleidingen en wedstrijden</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/knas-opleidingen-tcs1-5.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Opleidingsgids Trainer-Coach Schermen (TCS1-5)</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Handleiding jeugdpuntentoernooi 2025-2026</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/handboek-schermer-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Handboek Schermer 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
      </ul>
    </section>
    <section aria-labelledby="docs-group-3">
      <h2 id="docs-group-3" class="k-block-title">Beleid</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/policy/meerjarenbeleidsplan-2025-2028.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Meerjarenbeleidsplan 2025-2028</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/policy/vog-beleid-2024.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>VOG-beleid KNAS (juli 2024)</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/vrijwilligersbeleid-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Vrijwilligersbeleid 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/beleid-diversiteit-inclusie-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Beleid diversiteit en inclusie 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/policy/privacyverklaring.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Privacyverklaring</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
      </ul>
    </section>
  </div>
</div>
