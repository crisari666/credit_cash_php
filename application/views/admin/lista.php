
<script src="<? echo base_url() ?>assets/js/jquery.ui.touch-punch.min.js" type="text/javascript"></script>
<div class="form-group">
	<div class="input-group">
		<label class="control-label">
			<h3 class="bold" style="display: inline-block">Organizar Lista: </h3>
			<input type="checkbox" val="off" id="order_list">
		</label>
		
	</div>
</div>

<div class="table-responsive" id="table-responsive">
	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th class="text-center" style="width:15px"></th>
				<th class="text-center" style="width:50px"><i class="fa fa-cog"></i></th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Nombre</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" style="min-width:130px">Abono Dia</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" style="min-width:130px">Saldo por pagar</th>
				<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Ultimo Pago</th>
			</tr>
		</thead>
		<tbody id="body_list">
			<?php
			$bg_ = '';
			$_1 = 60*60*24;
			$_3 = $_1*3;
			$_5 = $_1*5;
			$_7 = $_1*7;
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
			$last_ = strtotime($c->last_pay);
			$dife = $hoy_ - $last_;
			if($c->status == 1){
				$bg_ = 'bg-dark bg-font-dark';
			}else if($c->last_pay == '0000-00-00 00:00:00'){
				$bg_ = 'bg-green-jungle';
			}else if($dife >= $_7){
				$bg_ = 'bg-red-soft';
			}else if($dife >= $_5){
				$bg_ = 'bg-yellow-gold';
			}else if($dife >= $_3){
				$bg_ = 'bg-yellow-crusta';
			}else{
				$bg_ = 'bg-green-jungle';
			}
			$uri = $this->uri->segment(2);
			if($pendiente==0 && $dife>=$_1 && $uri == 'lista_tarjetas'){$show=false;}
			if ($show == true): 
				$n_++;
				?>
				<tr class="<? echo $bg; ?>" id="tarjeta" data-id="<? echo $c->id ?>" data-pos="<? echo $c->pos; ?>">
					<td class="<? echo $bg_; ?> text-center" style="width:15px" id="color"></td>
					<td class="text-center">
						<div class="btn-group btn-group-justified btn-group-xs">
							<a href="<? echo base_url().$_SESSION['data_user']->level; ?>/manage_card/<? echo $c->id; ?>" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i></a>
							<?php if ($level == 'admin'): ?>
								<span class="btn btn-xs dark" id="mora" data-status="<? echo $c->status; ?>"><i class="fa fa-exclamation"></i></span>
								<span class="btn btn-xs btn-danger" id="dele"><i class="fa fa-bomb"></i></span>
							<?php endif ?>
							
						</div>
					</td>
					<td class="bg-grey-cararra bold bg-font-grey-cararrai"><? echo $c->nombre ?></td>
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
					<td class="text-center"><? echo $c->last_pay; ?></td>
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
<script src="<? echo base_url() ?>assets/global/plugins/datatables/datatables.min.js" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/lista_tarjeta.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>