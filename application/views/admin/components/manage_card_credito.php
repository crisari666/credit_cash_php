<div class="col-md-6 col-xs-12">
	<h4 class="bold" style="margin-top:0;">Credito</h4>
	<ul class="list-group">
		<li class="list-group-item" id="date"> <b style="vertical-align: top;">Fecha: </b> <span id="val" class="bold font-red"> <? echo date('y/m/d H:i',strtotime($card->date)); ?></span><span class="pull-right" id="icon" style="display: none;"><i class="fa fa-edit"></i></span></li>
		<li class="list-group-item"> <b>Prestamo: </b> <? echo $card->prestamo; ?></li>
		<li class="list-group-item"> <b>Total:</b> <? echo $card->total ?></li>
		<li class="list-group-item"> <b>Diario:</b> <? echo $card->pago_diario ?></li>
		<li class="list-group-item"> <b>Nro Cuotas:</b> <? echo $n_cuotas; ?></li>
		<li class="list-group-item"> <b>Abonos:</b> <? echo $total_abonos; ?></li>
		<li class="list-group-item"> <b>N° Cuota:</b> <? echo $n_abono; ?></li>
		<li class="list-group-item"> <b>Saldo:</b> <? echo $pendiente ?></li>
		<li class="list-group-item"> <b>Cuotas Restantes:</b> <? echo $restantes ?></li>
	</ul>
</div>
