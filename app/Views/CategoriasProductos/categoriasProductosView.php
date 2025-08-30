<?= view('partials/header'); ?>
<section>
  <div class="d-grid gap-2 col-6 mx-auto">
    <a class="btn btn-primary" href="<?= route_to('registrar-categoria-producto') ?>" type="button" name="">Nueva categoría</a>
  </div>
  <br>

  <?php if (isset($mensaje)) { ?>
    <div class="alert alert-<?= $alerta ?> alert-dismissible fade show" role="alert">
      <strong><?= $mensaje ?></strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php } else {
    $mensaje = '';
  } ?>

  <?php if (empty($categorias)) { ?>
    <h1 class="alert alert-warning" role="alert">
      No hay categorías creadas.
    </h1>
  <?php } else { ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">#id</th>
          <th scope="col">Nombre</th>
          <th scope="col">Fecha Creación</th>
          <th scope="col">Fecha Actualización</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>

      <?php foreach ($categorias as $categoria) { ?>
        <tbody>
          <tr>
            <th scope="row"><?= $categoria['id'] ?></th>
            <td><?= $categoria['nombre'] ?></td>
            <td><?= $categoria['fecha_creacion'] ?></td>
            <td><?= $categoria['fecha_modificacion'] ?></td>
            <td>
              <a class="btn btn-warning" href="editar-categoria-producto/<?= $categoria['id'] ?>" type="button" name="">Editar</a>
              <a class="btn btn-danger" href="eliminar-categoria-producto/<?= $categoria['id'] ?>" type="button" name="">Eliminar</a>
            </td>         
          </tr>
        </tbody>
      <?php } ?>    
    </table>
  <?php } ?>

<?= view('partials/footer'); ?>