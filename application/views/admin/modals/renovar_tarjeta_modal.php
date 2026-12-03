<div class="modal fade" id="renovar_tarjeta_modal" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				<h4 class="modal-title">Renovar credito</h4>
			</div>
			<div class="modal-body">
				<input type="hidden" id="renovar_id_cliente" value="">
				<input type="hidden" id="renovar_id_card_origen" value="">
				<input type="hidden" id="renovar_id_ventor" value="">
				<div class="form-group">
					<label>Cliente</label>
					<input type="text" class="form-control" id="renovar_nombre" readonly>
				</div>
				<div class="form-group">
					<label>Documento</label>
					<input type="text" class="form-control" id="renovar_documento" placeholder="Cedula / documento">
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Prestamo</label>
							<input type="number" class="form-control" id="renovar_prestamo">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Total</label>
							<input type="number" class="form-control" id="renovar_total">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Pago diario</label>
							<input type="number" class="form-control" id="renovar_diario">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>N cuotas</label>
							<input type="number" class="form-control" id="renovar_cuotas">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Telefono</label>
					<input type="text" class="form-control" id="renovar_tel">
				</div>
				<div class="form-group">
					<label>Direccion</label>
					<input type="text" class="form-control" id="renovar_direccion">
				</div>
				<div class="form-group">
					<label>Ocupacion</label>
					<input type="text" class="form-control" id="renovar_ocupacion">
				</div>
				<div id="renovar_docs_section" style="display:none;">
					<hr>
					<p class="text-warning bold" id="renovar_docs_msg">Este cliente no tiene las fotos requeridas. Adjunta Documento, Casa y Trabajo.</p>
					<?php
					$slots = array('documento' => 'Documento', 'casa' => 'Casa', 'trabajo' => 'Trabajo');
					foreach ($slots as $key => $label): ?>
					<div class="form-group renovar-foto-slot" data-tipo="<? echo $key; ?>">
						<label class="control-label" for="renovar_foto_<? echo $key; ?>"><? echo $label; ?> <span class="font-red js-renovar-req" data-tipo="<? echo $key; ?>">*</span></label>
						<input type="file" id="renovar_foto_<? echo $key; ?>" class="form-control js-renovar-foto" data-tipo="<? echo $key; ?>" accept="image/*">
						<small class="text-success js-renovar-ok" data-tipo="<? echo $key; ?>" style="display:none;">Ya en archivo</small>
					</div>
					<?php endforeach ?>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
				<button type="button" class="btn btn-primary" id="btn_confirmar_renovacion">Crear nuevo credito</button>
			</div>
		</div>
	</div>
</div>
