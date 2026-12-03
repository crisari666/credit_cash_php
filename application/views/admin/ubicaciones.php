<div class="portlet box dark">
	<div class="portlet-title">
		<div class="caption">
			<i class="fa fa-map-marker"></i> Seguir ruta
			<?php if (!empty($ventor) && !empty($ventor->user)): ?>
			<small><? echo htmlspecialchars($ventor->user); ?></small>
			<?php endif ?>
		</div>
	</div>
	<div class="portlet-body">
		<div class="row" style="margin-bottom:12px;">
			<div class="col-md-4 col-sm-6">
				<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
			</div>
			<div class="col-md-3 col-sm-6">
				<div class="form-group" style="margin-bottom:0;">
					<label for="ubicaciones_fecha">Fecha</label>
					<input type="text" class="form-control" id="ubicaciones_fecha" readonly value="<? echo date('Y-m-d'); ?>" aria-label="Fecha de la ruta">
				</div>
			</div>
			<div class="col-md-5 col-sm-12" style="padding-top:24px;">
				<button type="button" class="btn btn-primary" id="btn_load_ubicaciones">Cargar ruta</button>
				<a href="<? echo base_url(); ?>admin/edit_ventor/<? echo (int)$id_ventor; ?>" class="btn btn-default">Editar usuario</a>
			</div>
		</div>
		<div style="position:relative;">
			<div id="map_ubicaciones" style="height:520px;width:100%;background:#e9eef2;"></div>
			<div id="map_ubicaciones_empty" class="text-center" style="display:none;position:absolute;left:0;right:0;top:0;bottom:0;padding:48px 24px;z-index:2;background:rgba(233,238,242,0.92);">
				<p class="bold" style="margin-bottom:8px;">Sin puntos GPS este dia</p>
				<p class="text-muted" style="margin:0;">Cambia la fecha o el funcionario y vuelve a cargar la ruta.</p>
			</div>
		</div>
		<p class="text-muted" id="ubicaciones_count" style="margin-top:10px;margin-bottom:0;"></p>
	</div>
</div>
<script type="text/javascript">
	var id_ventor = '<? echo (int)$id_ventor; ?>';
	var mapbox_token = <?php echo json_encode($mapbox_token); ?>;
	var hoy = '<? echo date('Y-m-d'); ?>';
</script>
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/ubicaciones.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
