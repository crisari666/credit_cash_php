<?php include __DIR__.'/components/cuadre_lock_banner.php'; ?>
<div class="portlet box dark">
	<div class="portlet-title">
		<div class="caption">
			<i class="fa fa-plus"></i>Tarjeta Nueva </div>
	</div>
	<div class="portlet-body">
		<div class="row">
			<form id="form_tarjeta" method="POST" role="form" autocomplete="off">
				<input type="hidden" id="id_cliente" value="">
				<input type="hidden" id="cliente_existente" value="0">
				<div class="col-md-4"><div class="form-group">
					<div class="input-group ui-widget">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Fecha</div>
						<input type="text"  <?php echo $_SESSION['data_user']->level=='admin' ? '': 'disabled="true"' ?> data-date-end-date="0d" id="fecha" class="form-control" id="" required="true" value="<? echo date('Y-m-d'); ?>">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<label class="control-label bold" for="name" style="display:block;">Nombre</label>
					<div class="input-group ui-widget">
						<input type="text" id="name" class="form-control" required="true" placeholder="Escribir nombre" aria-label="Nombre del cliente">
						<span class="input-group-btn">
							<button type="button" class="btn btn-default" id="btn_cliente_existente" data-toggle="modal" data-target="#modalBuscarCliente" title="Buscar cliente existente" aria-label="Cliente existente">
								Cliente existente
							</button>
						</span>
					</div>
					<p id="cliente_existente_badge" class="help-block" style="display:none;margin-bottom:0;">
						<span class="label label-success">Cliente vinculado</span>
						<button type="button" class="btn btn-link btn-xs" id="btn_quitar_cliente" style="padding-left:6px;">Quitar</button>
					</p>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group ui-widget">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Documento</div>
						<input type="text" id="documento_id" class="form-control" placeholder="Cedula / ID">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group ui-widget">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Direccion</div>
						<input type="text" id="direccion" class="form-control" id="" required="true" placeholder="">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group ui-widget">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Telefono</div>
						<input type="text" id="tel" class="form-control" id="" required="true" placeholder="">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group ui-widget">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Ocupacion</div>
						<input type="text" id="ocupacion" class="form-control" required="true" placeholder="">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Porcentaje</div>
						<input type="number" <?php echo $_SESSION['data_user']->level=='admin' ? '': 'readonly="true"' ?> id="porcentaje" class="form-control" required="true" value="20" placeholder="">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">%</div>
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Prestamo</div>
						<input type="text" id="prestamo" value="0" class="form-control" required="true" placeholder="">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">USD</div>
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Total</div>
						<input type="text" disabled="true" value="0" readonly="true" id="total_pago" class="form-control" id="total_pago">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Diario:</div>
						<input type="text" id="diario" value="0" class="form-control" required="true" placeholder="">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">USD</div>
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Nro Cuotas</div>
						<input type="text" id="n_cuotas" class="form-control" value="24" required="true" placeholder="">
					</div>
				</div></div>
				<?php if ($level == 'admin'): ?>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Vendedor</div>
						<select id="id_ventor" class="form-control" required="true">
								<option value="">--Funcionario  --</option>
							<?php foreach ($clientes->result() as $k => $v): ?>
								<option value="<? echo $v->id; ?>"><? echo $v->user; ?></option>
							<?php endforeach ?>
						</select>
					</div>
				</div></div>

				<?php else: ?>
					<input type="hidden" id="id_ventor" value="<? echo $_SESSION['data_user']->id; ?>">
				<?php endif ?>
				<input type="hidden" id="latInput" value="null">
				<input type="hidden" id="lngInput" value="null">
				<div class="col-md-8"><div class="form-group">
					<label class="control-label bold" for="location_link">Link ubicacion</label>
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Link</div>
						<input type="url" id="location_link" name="location_link" class="form-control" placeholder="https://maps.google.com/..." autocomplete="off">
						<span class="input-group-btn">
							<button type="button" id="btn_set_position" data-toggle="modal" data-target="#myModal" class="btn btn-default font-red bold" title="Marcar en mapa" aria-label="Marcar ubicacion en mapa">
								Mapa
								<i class="fa fa-map-marker" aria-hidden="true"></i>
							</button>
						</span>
					</div>
					<span class="help-block">Pega el link de WhatsApp o Google Maps</span>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<label class="control-label bold">Imagenes <span class="font-red">*</span></label>
					<button type="button" id="btnOpenImagenes" class="btn btn-warning bold btn-block" data-toggle="modal" data-target="#modalAddCardImages" aria-label="Abrir imagenes del cliente">
						Imagenes (obligatorio)
						<i class="fa fa-image" aria-hidden="true"></i>
						<span class="badge" id="imagenesCountBadge" style="display:none;">0</span>
					</button>
					<span class="help-block">Documento, Casa y Trabajo son requeridos</span>
				</div></div>
				<div class="clearfix"></div>
				
				<hr>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Abonos</div>
						<input type="text" id="abonos"  readonly="true" class="form-control" required="true" placeholder="0">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">N° Cuota</div>
						<input type="text" id="cant_cuotas" readonly="true"  class="form-control" required="true" placeholder="0">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Saldo Pendiente</div>
						<input type="text" id="saldo_pendiente" readonly="true"  class="form-control" id="" required="true">
					</div>
				</div></div>
				<div class="col-md-4"><div class="form-group">
					<div class="input-group">
						<div class="input-group-addon bold bg-blue-ebonyclay bg-font-blue-ebonyclay">Cuotas Restantes</div>
						<input type="text" id="cuotas_restantes" readonly="true"  class="form-control" required="true" placeholder="">
					</div>
				</div></div>
				<div class="clearfix"></div>
				<div class="col-md-12">
					<div class="alert alert-block alert-success" style="display:none" id="alert_success" role="status">
						<h4 class="alert-heading">Tarjeta creada</h4>
					</div>
					<div class="alert alert-block alert-danger" style="display:none" id="alert_error" role="alert">
						<h4 class="alert-heading">No se pudo crear la tarjeta</h4>
					</div>
					<div class="alert alert-block alert-warning" style="display:none" id="alert_docs" role="alert">
						<h4 class="alert-heading">Faltan imagenes</h4>
						<p>Adjunta Documento, Casa y Trabajo antes de crear el credito.</p>
					</div>
				</div>
				<div class="col-md-3">
					<button type="submit" id="btn_submit" class="btn btn-default font-red bold js-cuadre-lock-disable">Crear Tarjeta</button>
				</div>
				
			</form>
		</div>
	</div>
</div>
<? include __DIR__."/modals/add_card_position_modal.php" ?>
<? include __DIR__."/modals/add_card_images_modal.php" ?>
<? include __DIR__."/modals/image_preview_modal.php" ?>
<? include __DIR__."/modals/buscar_cliente_modal.php" ?>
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
</script>
<?php include __DIR__.'/components/google_maps_script.php'; ?>
<script src="<? echo base_url() ?>assets/js/cuadre_lock.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
<script src="<? echo base_url() ?>assets/js/add_target.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>