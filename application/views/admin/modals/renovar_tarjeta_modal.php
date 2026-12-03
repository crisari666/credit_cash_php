<style type="text/css">
	#renovar_tarjeta_modal.renovar-compact .modal-body { padding: 10px 12px; }
	#renovar_tarjeta_modal.renovar-compact .form-group { margin-bottom: 8px; }
	#renovar_tarjeta_modal.renovar-compact .form-group > label { margin-bottom: 2px; font-size: 12px; }
	#renovar_tarjeta_modal.renovar-compact .form-control { height: 32px; padding: 4px 8px; font-size: 13px; }
	#renovar_tarjeta_modal.renovar-compact .modal-header { padding: 10px 12px; }
	#renovar_tarjeta_modal.renovar-compact .modal-footer { padding: 8px 12px; }
	#renovar_tarjeta_modal.renovar-compact hr { margin: 8px 0; }
	#renovar_tarjeta_modal .renovar-cliente-locked-view {
		display: none;
		margin-bottom: 8px;
		padding: 8px 10px;
		border: 1px solid #e5e7eb;
		border-radius: 6px;
		background: #f8fafc;
	}
	#renovar_tarjeta_modal.renovar-cliente-locked .renovar-cliente-locked-view { display: block; }
	#renovar_tarjeta_modal.renovar-cliente-locked .renovar-cliente-edit { display: none; }
	#renovar_tarjeta_modal .renovar-cliente-locked-view .renovar-locked-name {
		margin: 0;
		font-size: 14px;
		font-weight: 700;
	}
	#renovar_tarjeta_modal .renovar-cliente-locked-view .renovar-locked-tel {
		margin: 2px 0 0;
		font-size: 13px;
		color: #64748b;
	}
	#renovar_tarjeta_modal .renovar-cliente-locked-view .renovar-locked-label {
		margin: 0 0 4px;
		font-size: 11px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.02em;
		color: #94a3b8;
	}
</style>
<div class="modal fade renovar-compact" id="renovar_tarjeta_modal" tabindex="-1" role="dialog">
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

				<div class="renovar-cliente-locked-view" aria-live="polite">
					<p class="renovar-locked-label">Cliente (archivo)</p>
					<p class="renovar-locked-name" id="renovar_locked_nombre">—</p>
					<p class="renovar-locked-tel" id="renovar_locked_tel">—</p>
				</div>

				<div class="renovar-cliente-edit">
					<div class="form-group">
						<label for="renovar_nombre">Cliente</label>
						<input type="text" class="form-control" id="renovar_nombre" placeholder="Nombre">
					</div>
					<div class="row">
						<div class="col-xs-6">
							<div class="form-group">
								<label for="renovar_documento">Documento</label>
								<input type="text" class="form-control" id="renovar_documento" placeholder="Cedula">
							</div>
						</div>
						<div class="col-xs-6">
							<div class="form-group">
								<label for="renovar_tel">Telefono</label>
								<input type="text" class="form-control" id="renovar_tel" placeholder="Telefono">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-xs-6">
							<div class="form-group">
								<label for="renovar_direccion">Direccion</label>
								<input type="text" class="form-control" id="renovar_direccion" placeholder="Direccion">
							</div>
						</div>
						<div class="col-xs-6">
							<div class="form-group">
								<label for="renovar_ocupacion">Ocupacion</label>
								<input type="text" class="form-control" id="renovar_ocupacion" placeholder="Ocupacion">
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-xs-6">
						<div class="form-group">
							<label for="renovar_prestamo">Prestamo</label>
							<input type="number" class="form-control" id="renovar_prestamo">
						</div>
					</div>
					<div class="col-xs-6">
						<div class="form-group">
							<label for="renovar_total">Total</label>
							<input type="number" class="form-control" id="renovar_total">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-6">
						<div class="form-group">
							<label for="renovar_diario">Pago diario</label>
							<input type="number" class="form-control" id="renovar_diario">
						</div>
					</div>
					<div class="col-xs-6">
						<div class="form-group">
							<label for="renovar_cuotas">N cuotas</label>
							<input type="number" class="form-control" id="renovar_cuotas">
						</div>
					</div>
				</div>

				<div id="renovar_docs_section" style="display:none;">
					<hr>
					<p class="text-warning bold" id="renovar_docs_msg" style="margin:0 0 8px; font-size:12px;">Este cliente no tiene las fotos requeridas. Adjunta Documento, Casa y Trabajo.</p>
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
