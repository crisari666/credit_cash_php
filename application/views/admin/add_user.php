<div class="row">
	<form id="form_user" method="POST" role="form">
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Usuario</div>
				<input type="text" id="user" class="form-control" id="" required="true" placeholder="">
				<div class="input-group-addon" id="status_user"><i class="fa fa-check"></i></div>
			</div>
		</div></div>
		<div class="col-md-3"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Contraseña</div>
				<input type="text" id="password" class="form-control" id="" required="true" placeholder="">
			</div>
		</div></div>
		<div class="clearfix"></div>
		<div class="col-md-3">
			<button type="submit" class="btn btn-primary">Crear</button>
		</div>
		<div class="col-md-12">
			<div class="alert alert-block alert-success" style="display:none" id="alert_success">
				<h4 class="alert-heading">Usuario creado</h4>
			</div>
			<div class="alert alert-block alert-success" style="display:none" id="alert_error">
				<h4 class="alert-heading">Usuario creado</h4>
			</div>
		</div>
	</form>
</div>
<script src="<? echo base_url() ?>assets/js/add_user.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>