<div class="row" style="margin-bottom:15px;">
	<div class="col-md-4">
		<div class="form-group">
			<label>Fecha</label>
			<input type="text" class="form-control" id="ubicaciones_fecha" readonly value="<? echo date('Y-m-d'); ?>">
		</div>
	</div>
	<div class="col-md-4" style="padding-top:24px;">
		<button type="button" class="btn btn-primary" id="btn_load_ubicaciones">Cargar ruta</button>
		<a href="<? echo base_url(); ?>admin/edit_ventor/<? echo (int)$id_ventor; ?>" class="btn btn-default">Editar usuario</a>
	</div>
</div>
<div id="map_ubicaciones" style="height:480px;width:100%;background:#e9eef2;"></div>
<p class="text-muted" id="ubicaciones_count" style="margin-top:10px;"></p>
<script type="text/javascript">
	var id_ventor = '<? echo (int)$id_ventor; ?>';
	var mapbox_token = <?php echo json_encode($mapbox_token); ?>;
	var hoy = '<? echo date('Y-m-d'); ?>';
</script>
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/ubicaciones.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
