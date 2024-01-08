<?php 
$total_abonos = 0;
if($casillas->num_rows() > 0){
	foreach ($casillas->result() as $key => $v) {
		$total_abonos = $total_abonos + (int)$v->val;
	}
	$n_abono = $total_abonos/$card->pago_diario;
	$pendiente = $card->total - $total_abonos;
	$restantes = $card->n_cuotas - $n_abono;
} else {
	$total_abonos = 0;
	$n_abono = 0;
	$pendiente = $card->total;
	$restantes = $card->n_cuotas;
}
$n_cuotas = $card->n_cuotas;
 ?>
 <style type="text/css" media="screen">
 	.list-group-item{
 		padding: 5px;
 	}
 </style>
 <div class="portlet box dark">
	<div class="portlet-title">
		<div class="caption">
			<span class="btn btn-warning" id="remove_card"><i class="fa fa-close"></i></span> Informacion Tarjeta </div>
	</div>
	<div class="portlet-body">
		<div class="row">
			<div class="col-md-6 col-xs-6">
				<ul class="list-group" id="inputs">
					<li class="list-group-item" id="date"> <b style="vertical-align: top;">Fecha: </b> <span id="val" class="bold font-red"> <? echo date('y/m/d H:i',strtotime($card->date)); ?></span><span class="pull-right" id="icon" style="display: none;"><i class="fa fa-edit"></i></span></li>
					<li class="list-group-item hidden-sm" id="edit" data-val="nombre"> <b>Nombre: </b> <span id="val"><? echo $card->nombre ?></span></li>
					<li class="list-group-item hidden-sm" id="edit" data-val="direccion"> <b>Direccion: </b> <span id="val"><? echo $card->direccion ?></span></li>
					<li class="list-group-item hidden-sm" id="edit" data-val="tel"> <b>Telefono: </b> <a href="tel:<? echo $card->tel ?>"> <span id="val"><? echo $card->tel ?></span></a></li>
					<li class="list-group-item hidden-xs hidden-sm" id="edit" data-val="ocupacion"> <b>Ocupacion: </b> <span id="val"><? echo $card->ocupacion ?></span></li>
					<li class="list-group-item" id="userPos" data-val="latLng"> <b>Ubicacion: </b>  <button id="showModalCardPosition" class="btn btn-info btn-xs" data-lat="<?echo $card->lat?>" data-lng="<?echo $card->lng?>" ><i class="fa fa-map-marker"></i></button> </li>
					<li class="list-group-item"> <b>Prestamo: </b> <? echo $card->prestamo; ?> <i class="fa fa-angle-double-right"></i><br>  <b>Total:</b> <? echo $card->total ?></li>
				</ul>
			</div>
			<div class="col-md-6 col-xs-6">
				<ul class="list-group">
					<li class="list-group-item"> <b>Diario:</b> <? echo $card->pago_diario ?></li>
					<li class="list-group-item"> <b>Nro Cuotas:</b> <? echo $n_cuotas; ?></li>
					<li class="list-group-item"> <b>Abonos:</b> <? echo $total_abonos; ?></li>
					<li class="list-group-item"> <b>N° Cuota:</b> <? echo $n_abono; ?></li>
					<li class="list-group-item"> <b>Saldo:</b> <? echo $pendiente ?></li>
					<li class="list-group-item"> <b>Cuotas Restantes:</b> <? echo $restantes ?></li>
				</ul>
			</div>
		</div>
	</div>
</div>
<div class="form-group" id="input_date" style="max-width: 200px; margin: 0 auto; display: none"><div class="input-group">
	<input type="text" id="fecha_edit" readonly="true" value="<? echo date('Y-m-d'); ?>" class="form-control" />
	<span class="input-group-btn"><span class="btn btn-success" id="confirm_date"><i class="fa fa-check"></i></span></span>
</div></div>
<div class="form-group" id="input_edit" style="max-width: 200px; margin: 0 auto; display: none"><div class="input-group">
	<input type="text" class="form-control" />
	<span class="input-group-btn"><span class="btn btn-success" id="confirm"><i class="fa fa-check"></i></span></span>
</div></div>
<div class="row bg-white">
	<div class="col-md-12"><h4 class="bold">Cuotas <? echo $card->nombre; ?></h4>

		<div class="row" style="padding-left: 15px; padding-right: 15px;">
			<?php 
			$salto = round($n_cuotas/4);
			$cuota_actual = floor($n_abono);
			$porcentaje_c = ($n_abono-$cuota_actual)*100;
			for($i=1;$i<=$n_cuotas;$i++): 
			$bg = '';
			if($i<=$n_abono){
				$bg = 'bg-green-jungle';
			}else {
				$bg = '';
			}
			if($i == $cuota_actual+1){
				$bg = 'bg-green-jungle';
				$w = $porcentaje_c;
			} else {
				$w = 100;
			}
			?>
			<?php if (($i == 1) || ($i%$salto==1) ): ?>
				<div class="col-md-3 col-xs-3" style="margin:0; padding: 0">
			<?php endif ?>
				<div class="casilla_tarjeta " style="height: 80px; font-size: 10px; margin:0; padding: 0;">
					<div class="text-center bold <? echo $bg ?>" style=" height: <?echo $w ?>%"><? echo $i; ?></div>
				</div>
			<?php if ($i%$salto==0): ?>
				</div>
			<?php endif ?>
			<?php endfor ?>
		</div>
	</div>
</div>
<hr>
<?php if ($casillas->num_rows() > 0): ?>
<div class="row">
	<div class="col-md-12 bg-white">
		<h4 class="bold">Historial de Pagos</h4>
		<div class="row" style="padding-left: 15px; padding-right: 15px;" id="historial_pagos">
			<?php foreach ($casillas->result() as $key => $v): 
			$fecha = explode(' ', $v->date);
			$f = explode('-',$fecha[0]);
			$date = $f[2].'/'.$f[1].'/'.$f[0].' '.$fecha[1];
			?>
				<div class="col-md-3 col-xs-3 casilla_tarjeta" id="over_card" data-id="<? echo $v->id; ?>" data-fecha="<? echo $fecha[0]; ?>" style="font-size: 10px; margin:0; ">
					<b>Fecha:</b><br> <? echo $date ?> <br>
					<b>Monto:</b> <? echo $v->val; ?>
				</div>
		<?php endforeach ?>
		</div>
	</div>
<?php endif ?>
</div>
<hr/>
<div class="row">
	<div class="col-md-12 bg-white">
		<h4 class="bold">Historial pago no realizado</h4>
		<div class="row" id="history-unpaids" style="padding-left: 15px; padding-right: 15px;">

		</div>
	</div>
</div>
<? include __DIR__.'/modals/update_card_position_modal.php' ?>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB42KE_SyTx0mvEWe1Z4EU9ramLWn4JBF4&v=weekly" defer></script>
<script type="text/javascript">var id_card = '<? echo $this->uri->segment(3); ?>';</script>
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="text/javascript"></script>
<script type="text/javascript">
	$.fn.datepicker.dates['en'] = {
		days: ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"],
		daysShort: ["Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"],
		daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
		months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
		monthsShort: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
		today: "Today",
		clear: "Clear",
		titleFormat: "yyyy MM dd", /* Leverages same syntax as 'format' */
		weekStart: 0,
		orientation: 'bottom',
		autoclose: true
	};
	var hoy = '<? echo date('Y-m-d'); ?>';
	var level_user = '<? echo $_SESSION['data_user']->level ?>';
</script>
<script src="<? echo base_url() ?>assets/js/manage_card.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>