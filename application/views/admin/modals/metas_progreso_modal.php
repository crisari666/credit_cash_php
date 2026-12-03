<?php
$metas_fixed_user_id = isset($metas_fixed_user_id) ? (int)$metas_fixed_user_id : (isset($_SESSION['data_user']->id) ? (int)$_SESSION['data_user']->id : 0);
$metas_auto_open = !empty($metas_auto_open);
?>
<div class="modal fade" id="modal_metas_progreso" tabindex="-1" role="dialog" aria-labelledby="modal_metas_progreso_title">
	<div class="modal-dialog modal-lg" role="document" style="margin:10px auto; width:auto; max-width:96%;">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="modal_metas_progreso_title"><i class="fa fa-trophy"></i> Mis metas</h4>
			</div>
			<div class="modal-body" style="padding:12px;">
				<div class="row">
					<div class="col-xs-12 col-sm-6" style="margin-bottom:12px;">
						<h5 class="bold" id="title_meta_clientes" style="margin-top:0;">Clientes cobrados / dia</h5>
						<p class="bold" id="kpi_meta_clientes" style="margin:0 0 8px;">—</p>
						<div id="chart_meta_clientes" style="min-height:220px;"></div>
						<p class="text-muted" id="empty_meta_clientes" style="display:none;">Sin datos en este periodo. Sigue cobrando.</p>
					</div>
					<div class="col-xs-12 col-sm-6" style="margin-bottom:12px;">
						<h5 class="bold" id="title_meta_prestamos" style="margin-top:0;">Monto prestado / semana</h5>
						<p class="bold" id="kpi_meta_prestamos" style="margin:0 0 8px;">—</p>
						<div id="chart_meta_prestamos" style="min-height:220px;"></div>
						<p class="text-muted" id="empty_meta_prestamos" style="display:none;">Sin datos en este periodo. Sigue prestando.</p>
					</div>
				</div>
				<h5 class="bold">Historial</h5>
				<div class="table-responsive">
					<table class="table table-bordered table-condensed bg-white" id="table_progreso">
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
			<div class="modal-footer">
				<button type="button" class="btn default btn-block-xs" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	var metasProgresoConfig = {
		isVentor: true,
		fixedUserId: <? echo (int)$metas_fixed_user_id; ?>,
		modalMode: true,
		autoOpen: <? echo $metas_auto_open ? 'true' : 'false'; ?>
	};
</script>
<script src="<? echo base_url(); ?>assets/global/plugins/highcharts/js/highcharts.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/metas_progreso.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
