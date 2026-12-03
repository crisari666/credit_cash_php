 <div class="portlet box dark">
 	<div class="portlet-title">
		<div class="caption">
			Editar
		</div>
	</div>
	<div class="portlet-body">
		<div class="row">
			<form id="form_user" method="POST" role="form">
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon">Usuario</div>
						<input type="text" id="user" value="<? echo $user->user; ?>" class="form-control" id="" required="true" placeholder="">
						<div class="input-group-addon" id="status_user"><i class="fa fa-check"></i></div>
					</div>
				</div></div>
				<div class="col-md-3"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon">Contraseña</div>
						<input type="password" id="password" class="form-control" id="" placeholder="">
					</div>
				</div></div>
				<?php if (isset($user->level) && $user->level === 'ventor'): ?>
				<div class="col-md-4"><div class="form-group">
					<label class="mt-checkbox">
						<input type="checkbox" id="location_exempt" value="1" <?php echo !empty($user->location_exempt) ? 'checked' : ''; ?>>
						Eximir ubicacion GPS
						<span></span>
					</label>
					<span class="help-block">Si esta activo, no se exige GPS ni se muestra el dialogo.</span>
				</div></div>
				<div class="col-md-4">
					<a class="btn btn-info" href="<? echo base_url(); ?>admin/ubicaciones/<? echo $user->id; ?>">Ver historial en mapa</a>
				</div>
				<?php endif; ?>
				<div class="clearfix"></div>
				<div class="col-md-3">
					<button type="submit" class="btn btn-primary">Guardar</button>
				</div>
				<div class="col-md-12">
					<div class="alert alert-block alert-success" style="display:none" id="alert_success">
						<h4 class="alert-heading">Usuario Actualizado</h4>
					</div>
					<div class="alert alert-block alert-success" style="display:none" id="alert_error">
						<h4 class="alert-heading">Error</h4>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<script type="text/javascript">
	var id_ventor = '<?php echo $this->uri->segment(3); ?>';
</script>
<script src="<? echo base_url() ?>assets/js/user.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>