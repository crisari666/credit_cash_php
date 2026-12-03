<?php include __DIR__.'/components/cuadre_lock_banner.php'; ?>
<?php if (!empty($show_admin_ventor_selector)): ?>
<div class="row" style="margin-bottom:12px;">
	<div class="col-md-4 col-sm-6">
		<?php include __DIR__.'/components/admin_ventor_selector.php'; ?>
	</div>
</div>
<?php endif ?>
<div class="portlet box blue-hoki">
	<div class="portlet-title">
		<div class="caption"><i class="fa fa-edit"></i>Informe de Gastos </div>
		<div class="actions">
			<a href="javascript:;" class="btn btn-default btn-sm js-cuadre-lock-disable" id="add_gasto"><i class="fa fa-plus"></i> Añadir </a>
		</div>
	</div>
	<div class="portlet-body">
		<form action="" method="POST" class="form-inline">
			<div class="form-group">
				<div class="input-group">
					<div class="input-group-btn"><span class="btn blue"><i class="fa fa-calendar"></i></span></div>
					<input  readonly="true" type="text" class="form-control text-center" id="fecha" value="<? echo date('Y-m-d'); ?>" placeholder="Fecha">
				</div>
			</div>
		</form>
		<div class="table-responsive">
			<table class="table table-bordered bg-white" id="table_gastos">
				<thead>
					<tr>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">ID</th>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Nombre</th>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Monto</th>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" width="150px">Fecha</th>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay">Descripcion</th>
						<th class="text-center bg-blue-ebonyclay bg-font-blue-ebonyclay" width="100px"><i class="fa fa-cog"></i></th>
					</tr>
				</thead>
				<tbody id="body_gastos">
					<?php 
					$total = 0;
					foreach ($gastos as $key => $g): 
						$total = $total + $g->monto;
						?>
						<tr data-id="<? echo $g->id; ?>">
							<td id="id" class="text-center" data-val="<? echo $g->id; ?>"><? echo $g->id; ?></td>
							<td id="nombre" class="text-center bold" data-val="<? echo $g->nombre; ?>"><? echo $g->nombre; ?></td>
							<td id="monto" class="text-center font-red bold" data-val="<? echo $g->monto; ?>"><? echo number_format($g->monto,0,'.',' '); ?></td>
							<td id="date" class="text-center" data-val="<? echo $g->fecha; ?>"><? echo $g->fecha; ?></td>
							<td id="descripcion" data-val="<? echo $g->descripcion; ?>"><? echo $g->descripcion; ?></td>
							<td class="text-center">
								<button id="save_edit" style="display: none" class="btn btn-xs blue"><i class="fa fa-check"></i></button>
								<button id="cancel_edit" style="display: none" class="btn btn-xs btn-danger"><i class="fa fa-close"></i></button>
								<button id="edit_gasto" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></button>
								<button id="delete_gasto" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
							</td>
						</tr>
					<?php endforeach ?>
				</tbody>
				<tfoot>
					<tr id="tr_total">
						<td colspan="2" class="bold text-center">Total:</td>
						<td class="text-center bold" id="td_total" data-total="<? echo $total; ?>"><? echo number_format($total,0,'.',' '); ?></td>
						<td colspan="3"></td>
					</tr>
				</tfoot>
			</table>
		</div>
		<hr>
		<form id="form_gasto" style="display: none" method="get" accept-charset="utf-8">
			<div class="col-md-3"><div class="form-group">
				<input type="text" readonly="true" id="fecha_gasto" class="form-control" value="<? echo date('Y-m-d'); ?>" >
			</div></div>
			<div class="col-md-3"><div class="form-group">
				<input type="text" id="name_gasto" class="form-control" placeholder="Nombre Gasto">
			</div></div>
			<div class="col-md-3"><div class="form-group">
				<input type="number" min="0" class="form-control" id="monto" value="" placeholder="Valor">
			</div></div>
			<div class="col-md-6"><div class="form-group">
				<textarea id="descr_gasto" class="form-control" placeholder="Descripcion"></textarea>
			</div></div>
			<div class="col-md-3">
				<button type="submit" class="btn btn-block blue">Añadir</button>
			</div>
			<div class="clearfix"></div>
		</form>
	</div>
</div>
<script type="text/javascript">
	
</script>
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
	$(function(){
		$('#fecha').datepicker({
			startView: "days", 
			minViewMode: "days",
			autoclose: true,
			format: "yyyy-mm-dd",
			titleFormat: "yyyy MM DD",
		});
	});
	if(level == 'admin'){
		var id_ventor = '<? echo !empty($id_ventor) ? (int)$id_ventor : (int)$this->uri->segment(3); ?>';
	}
</script>
<script src="<? echo base_url(); ?>assets/js/cuadre_lock.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url(); ?>assets/js/gastos.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>