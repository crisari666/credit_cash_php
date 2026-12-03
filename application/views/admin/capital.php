<?php if (!empty($show_admin_ventor_selector)): ?>
<div class="row" style="margin-bottom:12px;">
	<div class="col-md-4 col-sm-6">
		<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
	</div>
</div>
<?php endif ?>
<div class="row">
	<div class="col-md-12">
		<div class="portlet box green">
			<div class="portlet-title">
				<div class="caption">
					<a href="javascript:;" class="btn dark btn-default btn-sm bold">CAPITAL TARJETAS: <span class="bold font-red"><? echo number_format($capitalT, 2); ?></span></a>
				</div>
			</div>
			<div class="portlet-body">
				<table class="table table-bordered table-striped bg-white">
					<thead>
						<tr>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Fecha</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Aporte Capital</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">P%</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Gastos</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Capital Global</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Caja</th>
							<th class="text-center bold bg-blue-ebonyclay bg-font-blue-ebonyclay"><i class="fa fa-cog"></i></th>
						</tr>
					</thead>
					<tbody id="body_table">
						<?php 
						$last_c = 0;
						foreach ($capitales->result() as $key => $v): 
							$last_c = $v->capital_g;
						?>
							<tr>
								<td class="text-center"><? echo $v->fecha;  ?></td>
								<td class="text-center"><? echo $v->aporte_c;  ?></td>
								<td class="text-center" id="c_t" data-val="<? echo $v->porcentaje; ?>"><? echo $v->porcentaje; ?></td>
								<td id="p_" data-val="0" class="text-center"><? echo number_format($v->gastos,2); ?></td>
								<td class="text-center"><? echo number_format($v->capital_g,2); ?></td>
								<td class="text-center"><? echo number_format($v->caja,2); ?></td>
								<td></td>
							</tr>
						<?php endforeach ?>
						<tr id="">
							<td class="text-center"><? echo date('d/m/Y'); ?></td>
							<td class="text-center" id="a_c" data-val="<? echo $aportesC; ?>"><span id="ac"><? echo number_format($aportesC,2) ?></span></td>
							<td class="text-center" id="porcentaje" data-val="<? echo $porcentaje; ?>"><? echo number_format($porcentaje,2); ?></td>
							<td class="text-center" id="gastos" data-val="<? echo $gastos; ?>"><? echo number_format($gastos,2); ?></td>
							<? $capitalG = $aportesC+$porcentaje-$gastos + $last_c; 
							//$caja = $aportesC - $capitalT+ $abonoClavo;
							$caja = $capitalG - $capitalT + $abonoClavo - $gastos;
							?>
							<td class="text-center" id="capitalG" data-val="<? echo $capitalG ?>"><? echo number_format($capitalG,2); ?></td>
							<td class="text-center" id="caja" data-val="<? echo $caja; ?>"><? echo number_format($caja,2); ?></td>
							<td class="text-center"><span class="btn btn-xs btn-primary" id="add_capital"><i class="fa fa-check"></i></span></td>
						</tr>	
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	var id_ventor = '<? echo $id_ventor; ?>';
	var fecha = '<? echo date('Y-m-d') ?>';
</script>
<script type="text/javascript" src="<? echo base_url() ?>assets/js/capital.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>"></script>
