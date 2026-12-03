<?php
$metas_fixed_user_id = isset($metas_fixed_user_id) ? (int)$metas_fixed_user_id : (isset($_SESSION['data_user']->id) ? (int)$_SESSION['data_user']->id : 0);
$metas_auto_open = !empty($metas_auto_open);
?>
<link href="<? echo base_url(); ?>assets/css/metas_progreso.css?<? echo strtotime(date('Y-m-d H:i:s')); ?>" rel="stylesheet" type="text/css"/>
<div class="modal fade" id="modal_metas_progreso" tabindex="-1" role="dialog" aria-labelledby="modal_metas_progreso_title">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="modal_metas_progreso_title"><i class="fa fa-trophy" aria-hidden="true"></i> Mis metas</h4>
			</div>
			<div class="modal-body" style="padding:12px;">
				<div class="meta-card">
					<h5 class="meta-card-title" id="title_meta_clientes">Clientes cobrados / dia</h5>
					<p class="bold" id="kpi_meta_clientes">—</p>
					<div id="chart_meta_clientes"></div>
					<p class="text-muted" id="empty_meta_clientes" style="display:none;">Sin datos en este periodo. Sigue cobrando.</p>
				</div>
				<div class="meta-card" style="margin-bottom:0;">
					<h5 class="meta-card-title" id="title_meta_prestamos">Monto prestado / semana</h5>
					<p class="bold" id="kpi_meta_prestamos">—</p>
					<div id="chart_meta_prestamos"></div>
					<p class="text-muted" id="empty_meta_prestamos" style="display:none;">Sin datos en este periodo. Sigue prestando.</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn default" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	var metasProgresoConfig = {
		isVentor: true,
		fixedUserId: <? echo (int)$metas_fixed_user_id; ?>,
		modalMode: true,
		autoOpen: <? echo $metas_auto_open ? 'true' : 'false'; ?>,
		showHistory: false
	};
</script>
<script src="<? echo base_url(); ?>assets/js/metas_progreso.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
