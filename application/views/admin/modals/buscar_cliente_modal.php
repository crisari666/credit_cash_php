<div class="modal fade" id="modalBuscarCliente" tabindex="-1" role="dialog" aria-labelledby="modalBuscarClienteLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="modalBuscarClienteLabel">Cliente existente</h4>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="buscar_cliente_q">Buscar por nombre o telefono</label>
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-search" aria-hidden="true"></i></span>
						<input type="search" id="buscar_cliente_q" class="form-control" placeholder="Nombre o telefono" autocomplete="off" aria-describedby="buscar_cliente_help">
					</div>
					<span id="buscar_cliente_help" class="help-block">Escribe al menos 2 caracteres</span>
				</div>
				<div id="buscar_cliente_loading" class="text-muted" style="display:none;margin-bottom:8px;">
					<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Buscando…
				</div>
				<div class="table-responsive" style="max-height:280px;overflow:auto;">
					<table class="table table-bordered table-hover bg-white" style="margin-bottom:0;">
						<thead>
							<tr>
								<th>Nombre</th>
								<th>Telefono</th>
								<th>Documento</th>
								<th style="width:90px;"></th>
							</tr>
						</thead>
						<tbody id="buscar_cliente_results">
							<tr class="js-buscar-empty">
								<td colspan="4" class="text-muted text-center">Escribe para buscar clientes.</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
			</div>
		</div>
	</div>
</div>
