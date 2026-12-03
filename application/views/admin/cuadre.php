<?php 
$uri = $this->uri->segment(3);
if(!empty($id_ventor)){
	// from Admin::_admin_ventor_context
} else if(isset($uri) && $uri !== ''){
	$id_ventor = $uri;
} else {
	$id_ventor = $_SESSION['data_user']->id;
}
$session_level = $_SESSION['data_user']->level;
if (!isset($cobrados)) { $cobrados = 0; }
 ?>
<?php if (!empty($show_admin_ventor_selector)): ?>
<div class="row" style="margin-bottom:12px;">
	<div class="col-md-4 col-sm-6">
		<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
	</div>
</div>
<?php endif ?>
<div class="row">
	<div class="col-md-4">
		<div class="form-group">
			<div class="input-group">
				<input type="text" id="fecha" readonly="true" class="form-control text-center" data-date-end-date="0d" name="" value="<? echo date('Y-m-d'); ?>">
				<div class="input-group-addon bg-blue font-white"><i class="fa fa-calendar-check-o"></i></div>
			</div>
		</div>
		<div class="form-group">
			<div class="input-group">
				<div class="input-group-addon bg-blue font-white"><i class="fa fa-calendar-check-o"></i></div>
				<input type="text" id="fecha_2" readonly="true" class="form-control text-center" data-date-end-date="0d" name="" value="<? echo date('Y-m-d'); ?>">
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-4 col-xs-12">
		<ul class="list-group" id="body_cuadre">
			<?php if ($session_level == 'admin'){
				$uri = $this->uri->segment(3);
				if(!$uri && !empty($id_ventor)){ $uri = $id_ventor; }
			}else{
				$uri = '';
			}
			?>
			<li class="list-group-item font-red bold" width="150px">
				AC: 
				<span class="font-dark pull-right clearfix" data-val="<? echo $ac; ?>" id="ac"><? echo number_format((int)$ac,2); ?></span>
			</li>
			<li class="list-group-item font-red bold">
				CI: 
				<span class="font-dark pull-right clearfix" id="caja_ini"><? echo number_format((int)$caja_inicial,2); ?></span>
			</li>
			<li class="list-group-item font-red bold">
				<a href="<? echo base_url() ?>admin/lista_tarjetas/<? echo $uri ?>">Recogida: </a>
				<span class="font-dark pull-right clearfix" id="recogida"><? echo number_format((int)$recogida,2); ?></span>
			</li>
			<li class="list-group-item font-red bold">
				Cobrados:
				<span class="font-dark pull-right clearfix" id="cobrados"><? echo (int)$cobrados; ?></span>
			</li>
			<li class="list-group-item font-red bold">
				<a href="<? echo base_url() ?>admin/prestamos/<? echo $uri ?>">Prestamos: </a>
				<span class="font-dark pull-right clearfix" id="total_prestamos"><? echo number_format((int)$total_prestamos,2); ?></span>
			</li>
			<li class="list-group-item font-red bold">
				<a href="<? echo base_url() ?>admin/gastos/<? echo $uri ?>">Gastos: </a>
				<span class="font-dark pull-right clearfix" id="gastos"><? echo number_format((int)$gastos,2); ?></span>
			</li>
			<li class="list-group-item font-red bold">
				Caja: 
				<span class="font-dark pull-right clearfix" id="caja"><? echo number_format((int)$caja,2); ?></span>
			</li>
		</ul>
	</div>
	<div class="clearfix"></div>
	<div class="col-md-4 col-xs-12">
		<div class="form-group">
			<?php if ($status==0): ?>
				<div class="btn btn-block btn-primary" id="confirmar_cuadre">CONFIRMAR CUADRE</div>
			<?php else: ?>
				<div class="btn btn-block bg-green-jungle" id="cuadre_confirmado_btn" disabled="true">CUADRE CONFIRMADO</div>
			<?php endif ?>
		</div>
		<?php if ($session_level == 'admin'): ?>
		<div class="form-group">
			<button type="button" class="btn btn-block btn-default" id="btn_historial_dia">Historial del dia</button>
		</div>
		<?php if ($status!=0): ?>
		<div class="form-group">
			<button type="button" class="btn btn-block btn-warning" id="btn_reabrir_cuadre">Reabrir cuadre</button>
		</div>
		<?php endif; ?>
		<?php endif; ?>
	</div>
</div>
<?php if ($session_level == 'admin') {
	include __DIR__.'/modals/movimientos_dia_modal.php';
} ?>
<script type="text/javascript">
	var id_ventor = '<? echo $id_ventor; ?>';
	var caja = parseInt('<? echo $caja ?>');
	var hoy = '<? echo date('Y-m-d'); ?>';
	var $status = '<? echo $status; ?>';
	var cuadre_cerrado = <? echo ((string)$status === '1') ? 1 : 0; ?>;
</script>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
<script src="<? echo base_url(); ?>assets/js/cuadre_lock.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/cuadre.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<?php if ($session_level == 'admin'): ?>
<script src="<? echo base_url(); ?>assets/js/cuadre_movimientos.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<?php endif; ?>
