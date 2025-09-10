<?= view('partials/header'); ?>

<section class="border-right-2 border-left-2">
  <div class="d-grid gap-2 col-6 mx-auto">
    <a class="btn btn-primary" href="<?= route_to('registro-producto') ?>" type="button" name="">Nuevo producto</a>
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

  <?php if (empty($productos)) { ?>
    <h1 class="alert alert-warning" role="alert">
      No hay productos creados.
    </h1>
  <?php } else { ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">#id</th>
          <th scope="col">Nombre</th>
          <th scope="col">Descripción</th>
          <th scope="col">Precio Venta</th>
          <th scope="col">Categoría ID</th>
          <th scope="col">Usuario ID</th>
          <th scope="col">Fecha Creación</th>
          <th scope="col">Fecha Actualización</th>
          <th scope="col">Acciones</th>
          <th scope="col">Foto</th>
        </tr>
      </thead>

      <?php foreach ($productos as $producto) { ?>
        <tbody>
          <tr>
            <th scope="row"><?= $producto['id'] ?></th>
            <td><?= $producto['nombre'] ?></td>
            <td><?= $producto['descripcion'] ?></td>
            <td><?= $producto['precio_venta'] ?></td>
            <td><?= $producto['categoria_id'] ?></td>
            <td><?= $producto['usuario_id'] ?></td>
            <td><?= $producto['fecha_creacion'] ?></td>
            <td><?= $producto['fecha_modificacion'] ?></td>
            <td>
                <a class="btn btn-warning" href="actualizar-producto/<?= $producto['id'] ?>" type="button" name="">Editar</a>
                <a class="btn btn-secondary" href="valorar-producto/<?= $producto['id'] ?>" type="button" name="">Valorar</a>
                <a class="btn btn-danger" href="eliminar-producto/<?= $producto['id'] ?>" type="button" name="">Eliminar</a>
                
            </td>
            <td>
              <?php if (!empty($producto['imagen'])) { ?>
                <img src="<?= base_url('uploads/' . $producto['imagen']) ?>" alt="Foto del producto" width="100">
              <?php } else { ?>
                No hay foto
              <?php } ?>
          </tr>
        </tbody>
      <?php } ?>    
    </table>
  <?php } ?>    
</section>  
<?= view('partials/footer'); ?>
</body>
</html>
<?php   
// End of file: app/Views/Productos/productosView.php