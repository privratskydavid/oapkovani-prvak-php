<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container-fluid m-2">
      <a class="navbar-brand" href="<?= base_url() ?>"><img src="images/olomouclogo.png" alt="Avatar Logo" style="width:60px;"
          class="rounded-pill"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01"
        aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarColor01">
        <ul class="navbar-nav me-auto gap-1">
          <li class="nav-item">
            <a class="nav-link active fs-3" href="<?= base_url() ?>">Domů
              <span class="visually-hidden">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-3" href="<?= base_url('page2') ?>">Novinky</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-3" href="<?= base_url('page3') ?>">Zápasy</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-3" href="<?= base_url('page4') ?>">O nás</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>