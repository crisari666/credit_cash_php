<div class="row" style="margin-bottom:15px;">
	<div class="col-md-8">
		<p><strong><? echo htmlspecialchars($periodo->nombre); ?></strong>
			— <? echo htmlspecialchars($periodo->fecha_inicio); ?> a <? echo htmlspecialchars($periodo->fecha_fin); ?>
		</p>
	</div>
	<div class="col-md-4 text-right">
		<a href="<? echo base_url(); ?>admin/periodos" class="btn btn-default">Volver</a>
	</div>
</div>
<div class="table-responsive">
	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th>Funcionario</th>
				<th class="text-right">Recogida</th>
				<th class="text-right">Prestamos</th>
				<th class="text-right">Gastos</th>
				<th class="text-right">Cobrados</th>
				<th class="text-right">Puntos metas</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($aggregates)): ?>
			<tr><td colspan="6" class="text-center text-muted">Sin datos en este periodo.</td></tr>
			<?php else: foreach ($aggregates as $a): ?>
			<tr>
				<td><? echo htmlspecialchars($a['user']); ?></td>
				<td class="text-right"><? echo number_format($a['recogida'], 2); ?></td>
				<td class="text-right"><? echo number_format($a['prestamos'], 2); ?></td>
				<td class="text-right"><? echo number_format($a['gastos'], 2); ?></td>
				<td class="text-right"><? echo (int)$a['cobrados']; ?></td>
				<td class="text-right"><? echo (int)$a['puntos']; ?></td>
			</tr>
			<?php endforeach; endif; ?>
		</tbody>
	</table>
</div>
