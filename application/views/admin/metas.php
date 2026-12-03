<p class="text-muted">Metas globales para todos los funcionarios. Se otorga el mayor nivel alcanzado (no se acumulan).</p>
<?php foreach ($metas as $m): ?>
<div class="portlet box dark meta-card" data-tipo="<? echo htmlspecialchars($m->tipo); ?>" data-id="<? echo (int)$m->id; ?>">
	<div class="portlet-title">
		<div class="caption"><? echo htmlspecialchars($m->nombre); ?> <small>(<? echo htmlspecialchars($m->tipo); ?>)</small></div>
	</div>
	<div class="portlet-body">
		<div class="form-group">
			<label>Nombre visible</label>
			<input type="text" class="form-control meta-nombre" value="<? echo htmlspecialchars($m->nombre); ?>">
		</div>
		<table class="table table-bordered meta-niveles">
			<thead>
				<tr>
					<th>Umbral</th>
					<th>Puntos</th>
					<th width="80"></th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($m->niveles)): foreach ($m->niveles as $n): ?>
				<tr>
					<td><input type="number" class="form-control nivel-umbral" value="<? echo (float)$n->umbral; ?>"></td>
					<td><input type="number" class="form-control nivel-puntos" value="<? echo (int)$n->puntos; ?>"></td>
					<td><button type="button" class="btn btn-xs btn-danger btn-remove-nivel">Quitar</button></td>
				</tr>
				<?php endforeach; else: ?>
				<tr>
					<td><input type="number" class="form-control nivel-umbral" value="50"></td>
					<td><input type="number" class="form-control nivel-puntos" value="1"></td>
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
