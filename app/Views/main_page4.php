<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

    
      <div class="container mt-2">
      <h2 class="mb-4">Hráči</h2>

  <div class="row g-4">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/stoppen-tadeas.png')?>" class="img-fluid rounded-start" alt="David Tkáč">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Tadeáš Stoppen</h5>
              <p class="card-text small flex-grow-1">Aktuálně jednička v brance Sigmy</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/hadas-matej.png')?>" class="img-fluid rounded-start" alt="Janotka">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Matěj Hadaš</h5>
              <p class="card-text small flex-grow-1">Nováček na pozici pravého obránce</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/dohnalek-adam.png')?>" class="img-fluid rounded-start" alt="Janošek">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Adam Dohnálek</h5>
              <p class="card-text small flex-grow-1">Mladší z dvojice stoperů v základní sestavě</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/slama-jiri.png')?>" class="img-fluid rounded-start" alt="Janošek">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Jiří Sláma</h5>
              <p class="card-text small flex-grow-1">Levý obránce se skvělou kopací technikou a výbornými centry</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/breite-radim.png')?>" class="img-fluid rounded-start" alt="Janošek">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Radim Breite</h5>
              <p class="card-text small flex-grow-1">Kapitán a neuvěřitelný bojovník. Nikdy nechce prohrát</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="row g-0 h-100">
          <div class="col-6 position-relative">
            <div class="ratio ratio-1x1">
              <img src="<?= base_url('images/players/kliment-jan.png')?>" class="img-fluid rounded-start" alt="Janošek">
            </div>
            <span class="fi fi-cz position-absolute top-0 start-0 m-2 fs-2"></span>
          </div>
          <div class="col-6 d-flex y">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Jan Kliment</h5>
              <p class="card-text small flex-grow-1">Útočník, střelec, bůh</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>

  <?= $this->endSection() ?>