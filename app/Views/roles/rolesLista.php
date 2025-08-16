<?= view('partials/header') ?>
<section>
  <div class="d-grid gap-2 col-6 mx-auto">
    <a class="btn btn-primary" href="<?=route_to('registro-rol') ?>" type="button" name="">Nuevo rol</a>
  </div>
  <br>

  <?php if(isset($mensaje)){?>
    <div class="alert alert-<?= $alerta ?> alert-dismissible fade show" role="alert">
      <strong><?= $mensaje ?></strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php
    } else {
      $mensaje = '';
    } 
    
    if(empty($roles)){?>
    <h1 class="alert alert-warning" role="alert">
      No hay roles creados.
    </h1>
  <?php 
    }else{
  ?>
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
  <?php
      $count = 0;
      foreach($roles as $rol) {
        $count++;
  ?>
      <tbody>
          <tr>
              <th scope="row"><?=$count?></th>
              <td><?= $rol['nombre']?></td>
              <td><?= $rol['fecha_creacion']?></td>
              <td><?= $rol['fecha_modificacion']?></td>
              <td>
                  <a class="btn btn-warning" href="actualizar-rol/<?=$rol['id']?>" type="button" name="">Editar</a>
                  <a class="btn btn-danger" href="eliminar-rol/<?=$rol['id']?>" type="button" name="">Eliminar</a>
              </td>
          </tr>
      </tbody>
  <?php
      }
  ?>
    
  </table>
  <?php
    }
  ?>
</section>
<?= view('partials/footer') ?>