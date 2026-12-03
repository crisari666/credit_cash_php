
<?php include __DIR__.'/components/cuadre_lock_banner.php'; ?>
<?php include __DIR__.'/modals/renovar_tarjeta_modal.php'; ?>
<script src="<? echo base_url() ?>assets/js/jquery.ui.touch-punch.min.js" type="text/javascript"></script>
<style type="text/css" media="screen">
	.ui-state-highlight{
		background-color: yellow;
	}
	.ui-state-highlight td{
		background-color: yellow;
	}
</style>
<?php if (!empty($show_admin_ventor_selector)): ?>
<div class="row" style="margin-bottom:12px;">
	<div class="col-md-4 col-sm-6">
		<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
	</div>
</div>
<?php endif ?>
<div class="form-group">
	<div class="input-group">
		<label class="control-label">
			<h3 class="bold" style="display: inline-block">Organizar Lista: </h3>
			<input type="checkbox" val="off" id="order_list">
		</label>
		
	</div>
</div>
<!-- <div class="alert alert-danger"><h1>Debe renovar creditcash para evitar suspencion <h1>Contacto plataforma: <a href="https://wa.me/573108834323?text=<?echo urlencode('Mensaje de Hector') ?>"> <i class="fa fa-whatsapp"></i> +57 310 883 4323, hacer click enviar el mensaje directamente aqui</a></h1></h1></div> -->
<div class="table-responsive" id="table-responsive">
	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th class="text-center" style="width:15px"></th>
				<th class="text-center" style="width:35px"><i class="fa fa-cog"></i></th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Nombre</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" style="min-width:110px">Abono</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" style="min-width:80px">Saldo</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Ultimo</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay"> <i class="fa fa-marker"></i> </th>
			</tr>
		</thead>
		<tbody id="body_list">
			<?php
			$bg_ = '';
			$_1 = 60*60*24;
			$_3 = $_1*3;
			$_5 = $_1*5;
			$_7 = $_1*7;
			$_30 = $_1*30;
			$hoy_ = strtotime(date('Y-m-d H:i:s'));
			$hoy_r = strtotime(date('Y-m-d 00:00:00'));
			$n = 0; $n_ = 0;
			$total_cobros = 0;
			$total_saldos = 0;
			foreach ($clientes->result() as $key => $c): 
			$show = true;
			$bg = '';
			$pendiente = (int)$c->saldo_pendiente;
			if($pendiente == 0){
				$bg = 'bg-green-jungle';
			}
			$date_create = strtotime($c->date);
			$dife_create = floor($hoy_ -  $date_create);
			$last_ =  strtotime($c->last_pay == "0000-00-00 00:00:00" ? $c->date : $c->last_pay);
			$dife = $hoy_ - $last_;
			// if($c->id == 39642){
			// 	var_dump($hoy_);
			// 	echo "<br />";
			// 	var_dump($dife);
			// 	echo "<br />";
			// 	var_dump($dife_create);
			// 	echo "<br />";
			// 	var_dump($c->date);
			// 	echo "<br />";
			// 	var_dump($c->last_pay);
			// 	echo "<br />";
			// 	var_dump($nUnpaid);
			// }
			$nUnpaid = $c->delayed_payments;
			if($c->status == 1){
				$bg_ = 'bg-dark bg-font-dark';
			}else if($nUnpaid >= 30 || $dife_create >= $_30){
				$bg_ = 'bg-purple';
			}else if($c->last_pay == '0000-00-00 00:00:00'){
				$bg_ = 'bg-green-jungle';
			}else if($nUnpaid >= 7 || $dife >= $_7){
				$bg_ = 'bg-red-soft';
			}else if($nUnpaid >= 5 || $dife >= $_5){
				$bg_ = 'bg-yellow-gold';
			}else if($nUnpaid >= 3 || $dife >= $_3){
				$bg_ = 'bg-yellow-crusta';
			}else{
				$bg_ = 'bg-green-jungle';
			}
			$uri = $this->uri->segment(2);
			if($pendiente==0 && $dife>=$_1 && $uri == 'lista_tarjetas'){$show=false;}
			if ($show == true): 
				$n_++;
				?>
				<tr class="<? echo $bg; ?>" id="tarjeta" data-id="<? echo $c->id ?>" data-pos="<? echo $c->pos; ?>"
					data-nombre="<? echo htmlspecialchars($c->nombre, ENT_QUOTES); ?>"
					data-direccion="<? echo htmlspecialchars($c->direccion, ENT_QUOTES); ?>"
					data-tel="<? echo htmlspecialchars($c->tel, ENT_QUOTES); ?>"
					data-ocupacion="<? echo htmlspecialchars($c->ocupacion, ENT_QUOTES); ?>"
					data-prestamo="<? echo $c->prestamo; ?>"
					data-total="<? echo $c->total; ?>"
					data-diario="<? echo $c->pago_diario; ?>"
					data-cuotas="<? echo $c->n_cuotas; ?>"
					data-ventor="<? echo $c->id_ventor; ?>"
					data-cliente="<? echo isset($c->id_cliente) ? (int)$c->id_cliente : 0; ?>">
					<td class="<? echo $bg_; ?> text-center" style="width:15px" id="color"></td>
					<td class="text-center" style="width:80px">
						<div class="btn-group btn-group-justified btn-group-block btn-group-xs">
							<a href="<? echo base_url().$_SESSION['data_user']->level; ?>/manage_card/<? echo $c->id; ?>" id="link_card" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i></a>
							<?php if ($pendiente == 0): ?>
							<button type="button" class="btn btn-xs btn-success btn-renovar-tarjeta" title="Renovar credito"><i class="fa fa-refresh"></i></button>
							<?php endif; ?>
							<?php if ($level == 'admin'): ?>
								<span class="btn btn-xs dark" id="mora" data-status="<? echo $c->status; ?>"><i class="fa fa-exclamation"></i></span>
								<span class="btn btn-xs btn-danger" id="dele"><i class="fa fa-bomb"></i></span>
							<?php endif ?>
							
						</div>
					</td>
					<td class="bg-grey-cararra bold bg-font-grey-cararrai"><? echo $c->nombre ?> Atraso(<? echo $c->delayed_payments?>) </td>
					<?php 
					$hoy = date('Y-m-d');
					$last_pago = explode(' ', $c->last_pay)[0];
					if ($hoy <= $last_pago) {
						$val = $c->val_last_pay;
						$n++;
					}else {
						$val = 0.00;
					}
					$total_cobros = $total_cobros + $val;
					if($c->status == 0){
						$total_saldos = $total_saldos + $c->saldo_pendiente;
					}
					 ?>
					<td class="text-center" id="td_abono" data-last-payment="<? echo $val; ?>" data-max="<? echo $c->saldo_pendiente; ?>"><span id="add_abono"><? echo $val; ?></span></td>
					<td class="text-center" id="saldo" data-val="<? echo $c->saldo_pendiente; ?>"><? echo $c->saldo_pendiente; ?></td>
					<td class="text-center"><? echo $c->last_pay=='0000-00-00 00:00:00' ? '00/00/00 00:00' : date('y/m/d H:i',strtotime($c->last_pay)); ?></td>
					<td class="text-center" id="cardPosition"> 
						<?php if($c->lat != null): ?>
							<button type="button" id="btnInfoCard" data-lat="<?echo $c->lat ?>" data-lng="<?echo $c->lng ?>" class="btn btn-info btn-xs"> <i class="fa fa-map-marker"></i> 
							<?php else: ?>
								<button type="button" class="disabled btn btn-info btn-xs"> <i class="fa fa-map-marker"></i> 
						<?php endif ?>
					</button> </td>
				</tr>
			<?php endif ?>
			<?php endforeach ?>
		</tbody>
		<tfoot>
			<tr>
				<td class="text-center"><div>N <? echo $n_; ?></div></td>
				<td class="text-center">Pagos: <? echo $n; ?></td>
				<td class="text-center"></td>
				<td class="text-center" id="">Total: <span id="total_pagos"><? echo number_format($total_cobros,2); ?></span></td>
				<td class="text-center" id="total_saldos" data-total="<? echo $total_saldos; ?>"><? if($level=='admin') echo 'Total: '.number_format($total_saldos,2); ?></td>
				<td class="text-center"></td>
				
			</tr>
		</tfoot>
	</table>
</div>
<? include __DIR__.'/modals/card_position_modal.php' ?>
<section class="hide" id="content_tr">
	
</section>
<?php
$is_ventor_session = isset($_SESSION['data_user']) && $_SESSION['data_user']->level === 'ventor';
if ($is_ventor_session):
	$metas_fixed_user_id = (int)$_SESSION['data_user']->id;
	$metas_auto_open = (isset($_GET['metas']) && (string)$_GET['metas'] === '1');
	include __DIR__.'/modals/metas_progreso_modal.php';
endif;
?>
<?php include __DIR__.'/components/google_maps_script.php'; ?>
<script src="<? echo base_url() ?>assets/global/plugins/datatables/datatables.min.js" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/cuadre_lock.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/renovar_tarjeta.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/lista_tarjeta.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript" defer></script>