<?= view('partials/header'); ?>

<section>
    <form action="<?= $categoria['id'] ?>" method="post">
        <label for="basic-url" class="form-label">Nombre de la Categoría</label>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon3">[A-a]</span>
            <input type="text" class="form-control" name="nombre-categoria" aria-describedby="basic-addon3" value="<?= $categoria['nombre'] ?>">
        </div>
        <div class="input-group mb-3">
            <button type="submit" class="btn btn-outline-success">Actualizar Categoría</button>
        </div>
    </form>
</section>

<?= view('partials/footer'); ?>