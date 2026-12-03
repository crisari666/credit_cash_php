<p class="text-muted">Metas globales para todos los funcionarios. Se otorga el mayor nivel alcanzado (no se acumulan).</p>
<?php foreach ($metas as $m):
	$is_monto = ($m->tipo === 'prestamos_semana');
	$display_nombre = $m->nombre;
	if ($is_monto && in_array($m->nombre, array('Prestamos creados por semana', 'Prestamos / semana'), true)) {
		$display_nombre = 'Monto prestado por semana';
	}
	$umbral_hint = $is_monto
		? 'Umbral en USD: suma de prestamo (cards.prestamo) creados en la semana. No es cantidad de tarjetas.'
		: 'Umbral en N: clientes cobrados (DISTINCT) en el dia.';
	$umbral_label = $is_monto ? 'Umbral (USD)' : 'Umbral (N)';
	$umbral_step = $is_monto ? '0.01' : '1';
	$default_umbral = $is_monto ? '1000' : '50';
?>
<div class="portlet box dark meta-card" data-tipo="<? echo htmlspecialchars($m->tipo); ?>" data-id="<? echo (int)$m->id; ?>">
	<div class="portlet-title">
		<div class="caption"><? echo htmlspecialchars($display_nombre); ?> <small>(<? echo htmlspecialchars($m->tipo); ?>)</small></div>
	</div>
	<div class="portlet-body">
		<p class="help-block"><? echo htmlspecialchars($umbral_hint); ?></p>
		<div class="form-group">
			<label>Nombre visible</label>
			<input type="text" class="form-control meta-nombre" value="<? echo htmlspecialchars($display_nombre); ?>">
		</div>
		<table class="table table-bordered meta-niveles">
			<thead>
				<tr>
					<th><? echo htmlspecialchars($umbral_label); ?></th>
					<th>Puntos</th>
					<th width="80"></th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($m->niveles)): foreach ($m->niveles as $n): ?>
				<tr>
					<td><input type="number" class="form-control nivel-umbral" min="0" step="<? echo $umbral_step; ?>" value="<? echo (float)$n->umbral; ?>"></td>
					<td><input type="number" class="form-control nivel-puntos" min="0" step="1" value="<? echo (int)$n->puntos; ?>"></td>
					<td><button type="button" class="btn btn-xs btn-danger btn-remove-nivel">Quitar</button></td>
				</tr>
				<?php endforeach; else: ?>
				<tr>
					<td><input type="number" class="form-control nivel-umbral" min="0" step="<? echo $umbral_step; ?>" value="<? echo $default_umbral; ?>"></td>
					<td><input type="number" class="form-control nivel-puntos" min="0" step="1" value="1"></td>
					<td><button type="button" class="btn btn-xs btn-danger btn-remove-nivel">Quitar</button></td>
				</tr>
				<?php endif; ?>
			</tbody>
		</table>
		<button type="button" class="btn btn-default btn-add-nivel">Agregar nivel</button>
		<button type="button" class="btn btn-primary btn-save-meta">Guardar meta</button>
	</div>
</div>
<?php endforeach; ?>
<script src="<? echo base_url(); ?>assets/js/metas.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
