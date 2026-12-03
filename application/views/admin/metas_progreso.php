<div class="row" style="margin-bottom:15px;">
	<div class="col-md-4">
		<div class="form-group">
			<label>Tipo de meta</label>
			<select id="meta_tipo" class="form-control">
				<option value="clientes_dia">Clientes cobrados / dia</option>
				<option value="prestamos_semana">Monto prestado / semana</option>
			</select>
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label>Funcionario</label>
			<select id="meta_user" class="form-control">
				<option value="0">Todos</option>
				<?php foreach ($ventors as $v): ?>
				<option value="<? echo (int)$v->id; ?>"><? echo htmlspecialchars($v->user); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<div class="col-md-4" style="padding-top:24px;">
		<button type="button" class="btn btn-primary" id="btn_load_progreso">Actualizar</button>
	</div>
</div>
<div id="chart_metas" style="min-height:320px;margin-bottom:20px;"></div>
<div class="table-responsive">
	<table class="table table-bordered bg-white" id="table_progreso">
		<thead>
			<tr>
				<th>Periodo</th>
				<th>Usuario</th>
				<th class="text-right" id="th_valor_meta">Valor (N)</th>
				<th class="text-right">Puntos</th>
			</tr>
		</thead>
		<tbody></tbody>
	</table>
</div>
<script src="<? echo base_url(); ?>assets/global/plugins/highcharts/js/highcharts.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/metas_progreso.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
