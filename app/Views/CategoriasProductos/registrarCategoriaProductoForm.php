<?= view('partials/header'); ?>

<section>
  <form action="registrar-categoria-producto" method="post">
    <label for="basic-url" class="form-label">Nombre de la categoria</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a]</span>
      <input type="text" class="form-control" name="nombre-categoria" aria-describedby="basic-addon3">
    </div>

    <div class="input-group mb-3">
      <button type="submit" class="btn btn-outline-success">Registrar categoria</button>
    </div>
  </form>
</section>

<?= view('partials/footer'); ?>