<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

    <div class="container mt-2">
      <h2 class="mb-3">Přehled zápasů</h2>

  <div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th style="width: 15%;">Datum</th>
          <th style="width: 35%;">Domácí</th>
          <th style="width: 35%;">Hosté</th>
          <th style="width: 15%;">Výsledek</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>23.6.2024</td>
          <td><span class="fi fi-cz me-2"></span>SK Sigma Olomouc</td>
          <td><span class="fi fi-pl me-2"></span>Pogoń Štětín</td>
          <td>1:1</td>
        </tr>
        <tr>
          <td>27.6.2024</td>
          <td><span class="fi fi-pl me-2"></span>Jagiellonia Białystok</td>
          <td><span class="fi fi-cz me-2"></span>SK Sigma Olomouc</td>
          <td>1:1</td>
        </tr>
        <tr>
          <td>3.7.2024</td>
          <td><span class="fi fi-cz me-2"></span>SK Sigma Olomouc</td>
          <td><span class="fi fi-sk me-2"></span>AŠ Trenčín</td>
          <td>3:0</td>
        </tr>
        <tr>
          <td>6.7.2024</td>
          <td><span class="fi fi-cz me-2"></span>SK Sigma Olomouc</td>
          <td><span class="fi fi-sk me-2"></span>MŠK Žilina</td>
          <td>2:0</td>
        </tr>
        <tr>
          <td>13.7.2024</td>
          <td><span class="fi fi-pl me-2"></span>Cracovia Kraków</td>
          <td><span class="fi fi-cz me-2"></span>SK Sigma Olomouc</td>
          <td>0:1</td>
        </tr>
      </tbody>
    </table>
  </div>
  </div>

  <?= $this->endSection() ?>