<?php 
    if(isset($mensaje) && isset($alerta)) {
?>
    <div class=" text-center"></div>
    <div class=" col-12  alert alert-<?= $alerta ?> alert-dismissible fade show" role="alert">
      <strong><?= $mensaje ?></strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
 <?php
    } else {
        $mensaje = '';
    }
?>