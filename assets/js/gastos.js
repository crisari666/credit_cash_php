	$(function(){
		add_gasto();
		cancel_edit();
		delete_gasto();
		edit_gasto();
		send_gasto();
		save_edit_gasto();
		change_month();
	});
	function add_gasto(){
		$('#add_gasto').click(function(){
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			$('#form_gasto').show('fast');
			//$('#fecha_gasto').datepicker({autoclose: true,startView: "days",minViewMode: "days",format:"yyyy-mm-dd"});
		});
	}
	function cancel_edit(){
		$('#table_gastos').on('click', '[id="cancel_edit"]',function(){
			var btn = $(this);
			$(btn).hide(0);
			var tr = $(btn).closest('tr');
			$(tr).find('#save_edit').hide();
			$(tr).find('#cancel_edit').hide();
			$(tr).find('#delete_gasto').show(0);
			$(tr).find('#edit_gasto').show(0);
			var td_title = $(tr).find('td#nombre');
			var td_monto = $(tr).find('td#monto');
			var td_descr = $(tr).find('td#descripcion');
			var title = $(td_title).attr('data-val');
			var monto = $(td_monto).attr('data-val');
			var descr = $(td_descr).attr('data-val');
			$(td_title).text(title);
			$(td_monto).text($.number(monto,0,'.',' '));
			$(td_descr).text(descr);
		});
	}
	function change_month(){
		$('#fecha').on('change',function(){
			var fecha = $(this).val();
			var datos = {fecha: fecha};
			if(level == 'admin'){
				var url =  base_url+'ajax/change_date_gasto_ventor/'+id_ventor;
			}else {
				var url =  base_url+'ajax/change_date_gasto';
			}
			$.ajax({
				url: url,
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$('tbody#body_gastos').html('<tr><td colspan="6" class="text-center"><h3><i class="fa fa-spin fa-spinner"></i></h3></td></tr>');
				},
				success: function(r){
				    var tr = '';
				    var total = 0;
				    if(r.length > 0){
				    	//console.log(r);
				    	$.each(r, function(index,el){
				    		tr +=
				    		'<tr data-id="'+el['id']+'">'+
								'<td id="id" class="text-center" data-val="'+el['id']+'">'+el['id']+'</td>'+
								'<td id="nombre" class="text-center" data-val="'+el['nombre']+'">'+el['nombre']+'</td>'+
								'<td id="monto" class="text-center" data-val="'+el['monto']+'">'+$.number(el['monto'],0,'.',' ')+'</td>'+
								'<td id="date" class="text-center" data-val="'+el['fecha']+'">'+el['fecha']+'</td>'+
								'<td id="descripcion" data-val="'+el['descripcion']+'">'+el['descripcion']+'</td>'+
								'<td class="text-center">'+
									'<button id="save_edit" style="display: none" class="btn btn-xs blue"><i class="fa fa-check"></i></button>'+
									'<button id="cancel_edit" style="display: none" class="btn btn-xs btn-danger"><i class="fa fa-close"></i></button>'+
									'<button id="edit_gasto" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></button>'+
									'<button id="delete_gasto" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>'+
								'</td>'+
							'</tr>';
				    	});
				    } else {
						tr += '<tr><td colspan="6"><h3>No existen gastos registrados</h3></td></tr>';
				    }
					$('tbody').html(tr);
				    total_gastos();
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function delete_gasto(){
		$('#table_gastos').on('click', '[id="delete_gasto"]',function(){
			var btn = $(this);
			var tr = $(btn).closest('tr');
			var id = $(tr).find('td#id').attr('data-val');
			var datos = {id: id};
			if(confirm('Estas seguro que deseas eliminar este gasto?')){
				$.ajax({
					url: base_url+'ajax/delete_gasto',
					type: 'POST',
					data: datos,
					beforeSend: function(){
				
					},
					success: function(r){
						if(r == '1'){
							$(tr).remove();
							 total_gastos();
						}
					},
					error: function(xhr, status, error){
					    console.log(xhr.responseText);
					},
				});
			}
		});
	}
	function edit_gasto(){
		$('#table_gastos').on('click', '[id="edit_gasto"]',function(){
			var btn = $(this);
			$(btn).hide(0);
			var tr = $(btn).closest('tr');
			var btn_save = $(tr).find('#save_edit').show();
			var btn_cancel = $(tr).find('#cancel_edit').show();
			var td_title = $(tr).find('td#nombre');
			var td_monto = $(tr).find('td#monto');
			var td_descr = $(tr).find('td#descripcion');
			var title = $(td_title).attr('data-val');
			var monto = $(td_monto).attr('data-val');
			var descr = $(td_descr).attr('data-val');
			$(tr).find('#delete_gasto').hide(0);
			$(td_title).html('<input id="title" type="text" class="form-control" value="'+title+'">');
			$(td_monto).html('<input id="monto" type="number" class="form-control" value="'+monto+'">');
			$(td_descr).html('<textarea id="descripcion" class="form-control">'+descr+'</textarea>');
		});
	}
	function reset_form(){
		$(form).find('#name_gasto').val('');
		$(form).find('#monto').val('');
		$(form).find('#descr_gasto').val('');
	}
	function send_gasto(){
		$('#form_gasto').on('submit',function(event){
			event.preventDefault();
			var form = $(this);
			var btn = $(this).find('button');
			var title = $(form).find('#name_gasto').val();
			var monto = $(form).find('#monto').val();
			var descr = $(form).find('#descr_gasto').val();
			var fecha = $(form).find('#fecha_gasto').val();
			var tbody = $('table#table_gastos').find('tbody');
			var id_user = level == 'admin' ? id_ventor: 0;
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			var datos = {nombre: title,monto:monto,descripcion:descr,date:fecha,id_user:id_user};
			$.ajax({
				url: base_url+'ajax/add_gasto',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$(btn).prop('disabled',true);
				},
				success: function(r){
					$(btn).removeAttr('disabled');
					if (window.CuadreLock && window.CuadreLock.handleAjaxError(r)) return;
					if (!r || !r[0]) return;
					var tr =
					'<tr data-id="'+r[0]['id']+'">'+
						'<td class="text-center" data-val="'+r[0]['id']+'">'+r[0]['id']+'</td>'+
						'<td class="text-center" data-val="'+r[0]['nombre']+'">'+r[0]['nombre']+'</td>'+
						'<td class="text-center" data-val="'+r[0]['monto']+'">'+$.number(r[0]['monto'], 0, '.', ' ')+'</td>'+
						'<td class="text-center" data-val="'+r[0]['fecha']+'">'+r[0]['fecha']+'</td>'+
						'<td>'+r[0]['descripcion']+'</td>'+
						'<td class="text-center">'+
							'<span class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></span>'+
							'<span class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></span>'+
						'</td>'+
					'</tr>';
					total_gastos();
					$(tbody).append(tr);
				    console.log(r);
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function save_edit_gasto(){
		$('#table_gastos').on('click', '[id="save_edit"]',function(){
			var btn = $(this);
			$(btn).hide(0);
			var tr = $(btn).closest('tr');
			$(tr).find('#save_edit').hide();
			$(tr).find('#cancel_edit').hide();
			$(tr).find('#delete_gasto').show(0);
			$(tr).find('#edit_gasto').show(0);
			var title = $(tr).find('input#title').val();
			var monto = $(tr).find('input#monto').val();
			var descr = $(tr).find('textarea#descripcion').val();
			var id = $(tr).find('td#id').attr('data-val');
			var datos = {id: id,nombre:title,monto:monto,descripcion:descr};
			$.ajax({
				url: base_url+'ajax/save_edit_gasto',
				type: 'POST',
				data: datos,
				beforeSend: function(){
			
				},
				success: function(r){
				    console.log(r);
				    $(tr).find('td#nombre').attr('data-val',title).html(title);;
					$(tr).find('td#monto').attr('data-val',monto).html($.number(monto,0,'.',' '));
					$(tr).find('td#descripcion').attr('data-val',descr).html(descr);
					 total_gastos();
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function total_gastos(){
		console.log(666);
		var total = 0;
		$('#body_gastos').find('td[id="monto"]').each(function(index,el){
			var monto = $(el).attr('data-val');
			console.log(monto);
			total = parseFloat(total) + parseFloat(monto);
		});
		$('#td_total').attr('data-total',total).text($.number(total,0,'.',' '));
	}