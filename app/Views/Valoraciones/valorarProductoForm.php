<?= view('partials/header'); ?>
<section>

    <?php ?>
    <?php if (!empty($valoracionProducto)): ?>
    <h4>Valoraciones del producto: <?= esc($productoDatos['producto_nombre']) ?></h4>
    <ul>
        <?php foreach ($valoracionProducto as $valoracion): ?>
            <?php if ($valoracion['producto_id'] == $productoDatos): ?>
                <li><?= esc($valoracion['descripcion']) ?> (ID: <?= esc($valoracion['id']) ?>)</li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
        <p>No hay valoraciones para este producto.</p>
    <?php endif; ?>

    <form action="<?=$productoDatos['producto_id']?>" method="post">
        <label for="basic-url" class="form-label">Valorar Producto</label>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon3">[A-a]</span>
            <input type="text" class="form-control" name="valoracion_descripcion" aria-describedby="basic-addon3" placeholder="Descripción de la valoración">
        </div>
        <label for="basic-url" class="form-label">Valoración</label>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon3">[1-5]</span>
            <input type="number" class="form-control" name="valoracion_valor" aria-describedby="basic-addon3" placeholder="Valoración del producto (1-5)" min="1" max="5">
        </div>



        <div class="input-group mb-3">
            <button type="submit" class="btn btn-outline-success">Registrar Valoración</button>
        </div>

    </form>
</section>
<?= view('partials/footer'); ?>