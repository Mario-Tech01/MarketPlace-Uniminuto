<?= view('partials/header') ?>
<section>
  <form action="registrar-producto" method="post" enctype="multipart/form-data" >
    <label for="basic-url" class="form-label">Nombre del Producto</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a]</span>
      <input type="text" class="form-control" name="nombre_producto" aria-describedby="basic-addon3">
    </div>

    <label for="basic-url" class="form-label">Descripción del Producto</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a]</span>
      <input type="text" class="form-control" name="descripcion" aria-describedby="basic-addon3">
    </div>

    <label for="basic-url" class="form-label">Precio de Venta</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[$]</span>
      <input type="number" step="0.01" class="form-control" name="precio_venta" aria-describedby="basic-addon3">
    </div>


    <label for="basic-url" class="form-label">Categoría</label>
    <div class="input-group mb-3">
      <span class="input-group-text" id="basic-addon3">[A-a]</span>
      <select class="form-select" name="categoria_id" aria-label="Default select example">
        <option selected>Selecciona una categoría</option>
        <?php foreach ($categoriasProductos as $categoria) : ?>
          <option value="<?= $categoria['id'] ?>"><?= $categoria['nombre'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <label for="basic-url" class="form-label">Imagen del Producto</label>
    <div class="input-group mb-3">
      <input type="file" class="form-control" name="imagen" aria-describedby="basic-addon3">
      <span class="input-group-text" id="basic-addon3">[.jpg, .png]</span>
    </div>

    <div class="input-group mb-3">
      <button type="submit" class="btn btn-outline-success">Registrar Producto</button>
    </div>
  </form>
</section>
<?= view('partials/footer') ?>