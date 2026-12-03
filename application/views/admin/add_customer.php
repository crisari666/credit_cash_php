<div class="row">
	<form id="form_user" method="POST" role="form">
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Nombre</div>
				<input type="text" id="name" class="form-control" required="true" placeholder="">
			</div>
		</div></div>
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Documento</div>
				<input type="text" id="documento_id" class="form-control" placeholder="Cedula / ID">
			</div>
		</div></div>
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Direccion</div>
				<input type="text" id="direccion" class="form-control" required="true" placeholder="">
			</div>
		</div></div>
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Ocupacion</div>
				<input type="text" id="ocupacion" class="form-control" required="true" placeholder="">
			</div>
		</div></div>
		<div class="col-md-4"><div class="form-group">
			<div class="input-group">
				<div class="input-group-addon">Telefono</div>
				<input type="text" id="telefono" class="form-control" required="true" placeholder="">
			</div>
		</div></div>
		<div class="clearfix"></div>
		<div class="col-md-3">
			<button type="submit" class="btn btn-primary">Agregar Cliente</button>
		</div>
		<div class="col-md-12">
			<div class="alert alert-block alert-success" style="display:none" id="alert_success">
				<h4 class="alert-heading">Cliente creado</h4>
			</div>
			<div class="alert alert-block alert-danger" style="display:none" id="alert_error">
				<h4 class="alert-heading">No se pudo crear el cliente</h4>
			</div>
		</div>
	</form>
</div>
<script src="<? echo base_url() ?>assets/js/add_customer.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
