<?= view('partials/header'); ?>

  <section class="border-right-2 border-left-2">
    
    <?php if (empty($valoracionProducto)) { ?>
      <h1 class="alert alert-warning" role="alert">
        No hay valoraciones creadas.
      </h1>
    <?php } else { ?>

    <?php if (isset($mensaje)) { ?>
      <div class="alert alert-<?= $alerta ?> alert-dismissible fade show" role="alert">
        <strong><?= $mensaje ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php } else {
      $mensaje = '';        
    } ?>
    <?php } ?>
     
    <table class="table">
      <thead>
        <tr>
          <th scope="col">#id</th>
          <th scope="col">Producto</th>
          <th scope="col">Valoración</th>
          <th scope="col">Fecha Creación</th>
          <th scope="col">Fecha Actualización</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>
        <?php foreach ($valoracionProducto as $valoracion) { ?>
          <tbody>
            <tr>
              <th scope="row"><?= $valoracion['id'] ?></th>
              <td><?= $valoracion['producto_nombre'] ?></td>
              <td><?= $valoracion['valoracion_descripcion'] ?></td>
              <td><?= $valoracion['fecha_creacion'] ?></td>
              <td><?= $valoracion['fecha_modificacion'] ?></td>
              <td>
                  <a class="btn btn-warning" href="actualizar-valoracion-producto/<?= $valoracion['id'] ?>" type="button" name="">Editar</a>
                  <a class="btn btn-danger" href="eliminar-valoracion-producto/<?= $valoracion['id'] ?>" type="button" name="">Eliminar</a>
              </td>
            </tr>
          </tbody>
        <?php } ?>
    </table>
  </section>

<?= view('partials/footer'); ?>