<?= view('partials/header'); ?>

<section>
  <form action="<?=  $valoracion['id'] ?>" method="post">
    <h4>Valoraciones del producto: <?= esc($valoracion['id']) ?></h4>
    <label for="basic-url" class="form-label">Nombre de la categoria</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a]</span>
      <input type="text" class="form-control" name="nombre-categoria" aria-describedby="basic-addon3" value="<?= $valoracion['descripcion'] ?>">
    </div>
    
    <label for="basic-url" class="form-label">Valoración</label>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon3">[1-5]</span>
        <input type="number" class="form-control" name="valoracion_valor" aria-describedby="basic-addon3" placeholder="Valoración del producto (1-5)" min="1" max="5">
    </div>

    <div class="input-group mb-3">
      <button type="submit" class="btn btn-outline-success">Actualizar categoria</button>
    </div>
  </form>
</section>

<?= view('partials/footer'); ?>