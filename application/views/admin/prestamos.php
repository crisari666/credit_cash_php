<?php include __DIR__.'/components/cuadre_lock_banner.php'; ?>
<?php if (!empty($show_admin_ventor_selector)): ?>
<div class="row" style="margin-bottom:12px;">
	<div class="col-md-4 col-sm-6">
		<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
	</div>
</div>
<?php endif ?>
<div class="row">
	<div class="col-md-3">
		<div class="form-group">
			<div class="input-group">
				<input type="text" id="fecha" readonly="true" class="form-control" value="<? echo date('Y-m-d'); ?>" placeholder="">
				<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
			</div>
		</div>
	</div>
</div>
<div class="table-responsive">
	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">#</th>
				<th class=" bg-blue-ebonyclay bg-font-blue-ebonyclay">Nombre</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Prestamo</th>
			</tr>
		</thead>
		<tbody id="body_list">
			<?php foreach ($clientes->result() as $key => $c): ?>
			<tr id="tarjeta" data-id="<? echo $c->id ?>">
				<td class="text-center"><? echo $c->id ?></td>
				<td class="bold"><? echo $c->nombre ?></td>
				<td class="text-center font-red bold" id="td_abono"><span id="add_abono"><? echo $c->prestamo; ?></span></td>
			</tr>
			<?php endforeach ?>
		</tbody>
	</table>
</div>
<script type="text/javascript">
	if(level == 'admin'){
		var id_ventor = '<? echo !empty($id_ventor) ? (int)$id_ventor : (int)$this->uri->segment(3); ?>';
	} else {
		var id_ventor = '<? echo $_SESSION['data_user']->id ?>';
	}
</script>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
<script src="<? echo base_url() ?>assets/js/cuadre_lock.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/prestamos.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>