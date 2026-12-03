<div class="modal fade" id="movimientos_dia_modal" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				<h4 class="modal-title">Historial del dia</h4>
			</div>
			<div class="modal-body">
				<p class="text-muted" id="movimientos_dia_fecha_label"></p>
				<div class="table-responsive">
					<table class="table table-striped table-hover" id="movimientos_dia_table">
						<thead>
							<tr>
								<th>Hora</th>
								<th>Tipo</th>
								<th>Detalle</th>
								<th class="text-right">Monto</th>
							</tr>
						</thead>
						<tbody></tbody>
					</table>
				</div>
				<div id="movimientos_dia_empty" class="text-center text-muted" style="display:none;">Sin movimientos en esta fecha.</div>
			</div>
		</div>
	</div>
</div>
