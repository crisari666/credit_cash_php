<?php if (!empty($cuadre_cerrado)): ?>
<div class="alert alert-warning" id="cuadre_lock_banner" style="margin-bottom:15px;">
	<strong>Cuadre cerrado.</strong> No se pueden crear tarjetas, registrar abonos ni gastos hasta que un administrador reabra el cuadre.
</div>
<script type="text/javascript">
	var cuadre_cerrado = 1;
</script>
<?php else: ?>
<script type="text/javascript">
	var cuadre_cerrado = typeof cuadre_cerrado !== 'undefined' ? cuadre_cerrado : 0;
</script>
<?php endif; ?>
