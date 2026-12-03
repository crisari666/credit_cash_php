
<h1>Contacto plataforma: <a href="https://wa.me/573108834323?text=<?echo urlencode('Mensaje de Hector') ?>"> <i class="fa fa-whatsapp"></i> +57 310 883 4323, hacer click enviar el mensaje directamente aqui</a></h1>
<div class="table-responsive">


	<table class="table table-bordered bg-white">
		<thead>
			<tr>
				<th class="bg-blue-ebonyclay bg-font-blue-ebonyclay">#</th>
				<th class="bg-blue-ebonyclay bg-font-blue-ebonyclay">Usuario</th>
				<th class="bg-blue-ebonyclay bg-font-blue-ebonyclay text-center" colspan="7">Opciones</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($clientes->result() as $key => $c): ?>
				<tr class="tr_user" data-id="<?php echo $c->id; ?>">
						<td><? echo $key+1; ?></td>
						<td class="text-center">
							<div class="group-btn group-btn-xs">
								<a href="<?php echo base_url() ?>admin/edit_ventor/<?php echo $c->id; ?>" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></a>
								<?php if ($c->level != 'admin'): ?>
									<span class="btn btn-xs btn-danger" id="delete_user"><i class="icon-trash"></i></span>
								<?php endif ?>
							</div>
						</td>
						<td class="bold"><? echo $c->user ?></td>
					<?php if ($c->level == 'admin'): ?>
						<td colspan="6"></td>
					<?php else: ?>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/lista_tarjetas/<?echo $c->id ?>"><span class="btn-xs bg-green font-dark bold text-uppercase">Lista</span></a></td>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/prestamos/<?echo $c->id ?>"><span class="btn-xs bg-dark font-white bold text-uppercase">Prestamos</span></a></td>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/gastos/<?echo $c->id ?>"><span class="btn-xs bg-green font-dark bold text-uppercase">Gastos</span></a></td>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/cuadre/<?echo $c->id ?>"><span class="btn-xs bg-dark font-white bold text-uppercase">Cuadre</span></a></td>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/tarjetas_terminadas/<?echo $c->id ?>"><span class="btn-xs bg-green font-dark bold text-uppercase">Terminadas</span></a></td>
						<td class="text-center"><a href="<? echo base_url(); ?>admin/ubicaciones/<?echo $c->id ?>"><span class="btn-xs bg-blue font-white bold text-uppercase">GPS</span></a></td>

						<!-- <td class="text-center"><a href="< ? ech o base_url(); ?>admin/capital/< ?echo $c->id ?>"><span class="btn-xs bg-dark font-white bold text-uppercase">Capitales</span></a></td> -->
						
					<?php endif ?>
					</tr>
			<?php endforeach ?>
		</tbody>
	</table>
</div>
<script type="text/javascript">
	$(function(){
		delete_user();
	});
	function delete_user(){
		$('[id="delete_user"]').click(function(event) {
			var btn = $(this);
			if(confirm('Estas seguro que deseas eliminar este usuario? \nTodas las tarjetas, gastos y cuadres seran borrados')){
				var tr = $(btn).closest('tr');
				var id = $(tr).attr('data-id');
				var datos = {id: id};
				$.ajax({
					url: base_url+'ajax/delete_user',
					type: 'POST',
					dataType: 'json',
					data: datos,
					beforeSend: function(){
				
					},
					success: function(r){
						if(r['response'] == 1){
							$(tr).remove();
						}
					    console.log(r);
					},
					error: function(xhr, status, error){
					    console.log(xhr.responseText);
					},
				});
			}
		});
	}

</script>