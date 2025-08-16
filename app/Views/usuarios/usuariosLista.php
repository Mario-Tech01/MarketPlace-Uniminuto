<?= view('partials/header') ?>
<section class=" border-right-2 border-left-2 ">
  <div class="d-grid gap-2 col-6 mx-auto">
    <a class="btn btn-primary" href="<?=route_to('registro-usuario') ?>" type="button" name="">Nuevo usuario</a>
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
    
    if(empty($usuarios)){?>
    <h1 class="alert alert-warning" role="alert">
      No hay usuarios creados.
    </h1>
  <?php 
    }else{
  ?>

  <table class="table">
    <thead>
      <tr>
        <th scope="col">#id</th>
        <th scope="col">Nombre</th>
        <th scope="col">Correo</th>
        <th scope="col">Contraseña</th>
        <th scope="col">telefono</th>
        <th scope="col">Fecha Nacimiento</th>
        <th scope="col">Estado</th>
        <th scope="col">Fecha Creación</th>
        <th scope="col">Fecha Actualización</th>
        <th scope="col">Acciones</th>
      </tr>
    </thead>
  <?php
      foreach($usuarios as $usuario) {
  ?>
      <tbody>
          <tr>
              <th scope="row">1</th>
              <td><?= $usuario['nombre_completo']?></td>
              <td><?= $usuario['correo']?></td>
              <td>*******</td>
              <td><?= $usuario['telefono']?></td>
              <td><?= $usuario['fecha_nacimiento']?></td>
              <td><?= $usuario['estado']?></td>
              <td><?= $usuario['fecha_creacion']?></td>
              <td><?= $usuario['fecha_modificacion']?></td>
              <td>
                <a class="btn btn-warning" href="actualizar-usuario/<?=$usuario['id']?>" type="button" name="">Editar</a>
                <a class="btn btn-danger" href="eliminar-usuario/<?=$usuario['id']?>" type="button" name="">Eliminar</a>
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