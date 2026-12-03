<div class="row" style="margin-bottom:15px;">
	<div class="col-md-12 text-right">
		<a href="<? echo base_url(); ?>admin/add_customer" class="btn btn-primary"><i class="fa fa-plus"></i> Nuevo cliente</a>
	</div>
</div>
<div class="table-responsive">
	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th>#</th>
				<th>Nombre</th>
				<th>Documento</th>
				<th>Telefono</th>
				<th>Direccion</th>
				<th>Ocupacion</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($borrowers)): ?>
			<tr><td colspan="6" class="text-center text-muted">Aun no hay clientes guardados. Se crean al registrar tarjetas o desde Añadir Cliente.</td></tr>
			<?php else: foreach ($borrowers as $b): ?>
			<tr>
				<td><? echo (int)$b->id; ?></td>
				<td><? echo htmlspecialchars($b->nombre); ?></td>
				<td><? echo htmlspecialchars($b->documento_id); ?></td>
				<td><? echo htmlspecialchars($b->tel); ?></td>
				<td><? echo htmlspecialchars($b->direccion); ?></td>
				<td><? echo htmlspecialchars($b->ocupacion); ?></td>
			</tr>
			<?php endforeach; endif; ?>
		</tbody>
	</table>
</div>
