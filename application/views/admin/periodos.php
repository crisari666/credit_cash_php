<div class="row" style="margin-bottom:15px;">
	<div class="col-md-8">
		<p class="text-muted">Define periodos con rango de fechas para reportes de corte y metas.</p>
	</div>
	<div class="col-md-4 text-right">
		<button type="button" class="btn btn-primary" id="btn_nuevo_periodo"><i class="fa fa-plus"></i> Nuevo corte</button>
	</div>
</div>
<div class="table-responsive">
	<table class="table table-bordered bg-white" id="table_periodos">
		<thead>
			<tr>
				<th>#</th>
				<th>Nombre</th>
				<th>Inicio</th>
				<th>Fin</th>
				<th>Estado</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($periodos as $p): ?>
			<tr data-id="<? echo (int)$p->id; ?>">
				<td><? echo (int)$p->id; ?></td>
				<td><? echo htmlspecialchars($p->nombre); ?></td>
				<td><? echo htmlspecialchars($p->fecha_inicio); ?></td>
				<td><? echo htmlspecialchars($p->fecha_fin); ?></td>
				<td><? echo ((int)$p->status === 1) ? 'Abierto' : 'Cerrado'; ?></td>
				<td class="text-center">
					<a class="btn btn-xs btn-info" href="<? echo base_url(); ?>admin/periodo_detalle/<? echo (int)$p->id; ?>">Ver</a>
					<button type="button" class="btn btn-xs btn-danger btn-delete-periodo">Eliminar</button>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<div class="modal fade" id="modal_periodo" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Nuevo corte</h4>
			</div>
			<div class="modal-body">
				<input type="hidden" id="periodo_id" value="0">
				<div class="form-group">
					<label>Nombre</label>
					<input type="text" class="form-control" id="periodo_nombre" placeholder="Ej. Marzo 2026">
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Fecha inicio</label>
							<input type="text" class="form-control" id="periodo_inicio" readonly value="<? echo date('Y-m-01'); ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Fecha fin</label>
							<input type="text" class="form-control" id="periodo_fin" readonly value="<? echo date('Y-m-t'); ?>">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Estado</label>
					<select class="form-control" id="periodo_status">
						<option value="1">Abierto</option>
						<option value="0">Cerrado</option>
					</select>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
				<button type="button" class="btn btn-primary" id="btn_save_periodo">Guardar</button>
			</div>
		</div>
	</div>
</div>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/periodos.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
