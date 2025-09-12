<?= view('partials/header'); ?>

<div class="container py-4">
    <h2 class="mb-4 text-center"><?= $titulo ?></h2>
    <div class="row g-4">
        <?php foreach($productos as $producto): ?>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="<?= base_url('uploads/' .$producto['imagen']); ?>" class="card-img-top" alt="<?= $producto['nombre']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $producto['nombre']; ?></h5>
                        <p class="card-text text-success fw-bold">$ <?= number_format($producto['precio_venta'], 0, ',', '.'); ?></p>
                        <a href="#" class="btn btn-primary w-100">Comprar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>


</body>
</html>

<?= view('partials/footer'); ?>