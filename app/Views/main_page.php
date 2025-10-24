<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <div id="customCarousel" class="carousel slide mt-4" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="row align-items-stretch"> 
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-2-1.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 1"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 1
            </p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row align-items-stretch">
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-3-7.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 2"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 2
            </p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row align-items-stretch">
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-4-5.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 3"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 3
            </p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row align-items-stretch">
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-4-8.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 3"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 4
            </p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row align-items-stretch">
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-53.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 3"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 5
            </p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row align-items-stretch">
          <div class="col-md-6">
            <img src="<?= base_url('images/matches/olo-mbl/sigma-boleslav-2425-6-1.jpg');?>" class="d-block w-100 h-100" alt="Obrázek 3"
              style="object-fit: cover;">
          </div>
          <div class="col-md-6 p-4 text-white text-box">
            <h3>Sigma - Mladá Boleslav</h3>
            <p>
              Foto 6
            </p>
          </div>
        </div>
      </div> 
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#customCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#customCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

    <div class="carousel-indicators position-static mt-3">
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="2"></button>
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="3"></button>
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="4"></button>
      <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="5"></button>
    </div>
  </div>

  <?= $this->endSection() ?>