<?= view('partials/header') ?>
<section>
  <form action="<?=$usuario['id']?>" method="post">
    <label for="basic-url" class="form-label">Nombre Completo</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-Z/a-z]</span>
      <input type="text" class="form-control" name="nombre_completo" aria-describedby="basic-addon3" value="<?= $usuario['nombre_completo']?>">
    </div>

    <label for="basic-url" class="form-label">Correo</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">ejemplo@ejemplo.com</span>
      <input type="email" class="form-control" name="correo" aria-describedby="basic-addon3" value="<?= $usuario['correo']?>" disabled>
    </div>

    <label for="basic-url" class="form-label">Numero Telefónico</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[0-9]</span>
      <input type="number" class="form-control" name="telefono" aria-describedby="basic-addon3" value="<?= $usuario['telefono']?>">
    </div>

    <label for="basic-url" class="form-label">Fecha de Nacimiento</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">DD/MM/AAAA</span>
      <input type="date" class="form-control" name="fecha_nacimiento" aria-describedby="basic-addon3" value="<?= $usuario['fecha_nacimiento']?>" disabled>
    </div>

    <label for="basic-url" class="form-label">Password</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a-#-1]</span>
      <input type="password" class="form-control" name="contrasena" aria-describedby="basic-addon3">
    </div>


    <div class="input-group mb-3">
      <button type="submit" class="btn btn-outline-success">Actualizar</button>
    </div>
  </form>
</section>
<?= view('partials/footer') ?>


