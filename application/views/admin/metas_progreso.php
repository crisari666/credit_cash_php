<?php
$is_ventor_view = !empty($is_ventor_view);
$fixed_user_id = isset($fixed_user_id) ? (int)$fixed_user_id : 0;
if (!isset($ventors) || !is_array($ventors)) { $ventors = array(); }
$selected_user_id = isset($selected_user_id) ? (int)$selected_user_id : 0;
if ($selected_user_id <= 0 && !empty($ventors)) {
	$selected_user_id = (int)$ventors[0]->id;
}
?>
<div class="row" style="margin-bottom:16px;">
	<div class="col-md-4 col-sm-6 col-xs-12">
		<div class="form-group" style="margin-bottom:0;">
			<label for="meta_user">Funcionario</label>
			<?php if ($is_ventor_view): ?>
			<select id="meta_user" class="form-control" disabled aria-label="Funcionario">
				<?php foreach ($ventors as $v): ?>
				<option value="<? echo (int)$v->id; ?>" selected><? echo htmlspecialchars($v->user); ?></option>
				<?php endforeach; ?>
			</select>
			<?php else: ?>
			<select id="meta_user" class="form-control" aria-label="Seleccionar funcionario">
				<?php if (empty($ventors)): ?>
				<option value="0">Sin funcionarios</option>
				<?php else: foreach ($ventors as $v): ?>
				<option value="<? echo (int)$v->id; ?>"<? echo ((int)$v->id === $selected_user_id) ? ' selected' : ''; ?>><? echo htmlspecialchars($v->user); ?></option>
				<?php endforeach; endif; ?>
			</select>
			<?php endif; ?>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-6 col-xs-12">
		<div class="portlet box dark">
			<div class="portlet-title">
				<div class="caption" id="title_meta_clientes">Clientes cobrados / dia</div>
			</div>
			<div class="portlet-body">
				<p class="bold" id="kpi_meta_clientes" style="margin-top:0;">—</p>
				<div id="chart_meta_clientes" style="min-height:280px;"></div>
				<p class="text-muted" id="empty_meta_clientes" style="display:none;">Sin datos en este periodo. Sigue cobrando.</p>
			</div>
		</div>
	</div>
	<div class="col-md-6 col-xs-12">
		<div class="portlet box dark">
			<div class="portlet-title">
				<div class="caption" id="title_meta_prestamos">Monto prestado / semana</div>
			</div>
			<div class="portlet-body">
				<p class="bold" id="kpi_meta_prestamos" style="margin-top:0;">—</p>
				<div id="chart_meta_prestamos" style="min-height:280px;"></div>
				<p class="text-muted" id="empty_meta_prestamos" style="display:none;">Sin datos en este periodo. Sigue prestando.</p>
			</div>
		</div>
	</div>
</div>

<div class="portlet box dark">
	<div class="portlet-title">
		<div class="caption">Historial</div>
	</div>
	<div class="portlet-body">
		<div class="table-responsive">
			<table class="table table-bordered bg-white" id="table_progreso">
				<thead>
					<tr>
						<th>Periodo</th>
						<th>Meta</th>
						<th>Usuario</th>
						<th class="text-right">Valor</th>
						<th class="text-right">Puntos</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	var metasProgresoConfig = {
		isVentor: <? echo $is_ventor_view ? 'true' : 'false'; ?>,
		fixedUserId: <? echo (int)$fixed_user_id; ?>,
		modalMode: false,
		autoOpen: false
	};
</script>
<script src="<? echo base_url(); ?>assets/global/plugins/highcharts/js/highcharts.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/metas_progreso.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
