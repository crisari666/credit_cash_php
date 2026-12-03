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
	if(level == 'admin'){
		$('#fecha,#fecha_2').datepicker({
			startView: "days", 
			minViewMode: "days",
			autoclose: true,
			format: "yyyy-mm-dd",
			titleFormat: "yyyy MM DD",
		});
		$('#fecha_2').datepicker('setStartDate',hoy);
	}
});
$(document).ready(function(){
	handle_dates();
	change_day();
	add_aporte_capital();
	cancel_ac();
	save_ac();
	confirmar();
	if($status == 1){
		$('.list-group-item').addClass('bg-green-jungle')
	}
});
var check = true;
function handle_dates(){
	$('#fecha,#fecha_2').change(function(){
		var id = $(this).attr('id');
		var f1 = $('#fecha').val();
		var f2 = $('#fecha_2').val();
		var d1 = new Date(f1).getTime();
		var d2 = new Date(f2).getTime();
		console.log(d1);
		console.log(d2);
		if(id=="fecha"){
			if(d1 > d2){
				$('#fecha_2').datepicker('update',f1);
			}
			$('#fecha_2').datepicker('setStartDate',f1);
		}else if(id=="fecha_2"){

		}
	});
}
function change_day(){
	$('#fecha,#fecha_2').change(function(){
		var val = $('#fecha').val();
		var datos = {fecha: val, fecha_2:$('#fecha_2').val(), id_user: id_ventor};
		$.ajax({
			url: base_url+'ajax/change_day_cuadre',
			type: 'POST',
			dataType: 'json',
			data: datos,
			beforeSend: function(){
				var i = '<i class="fa fa-spin fa-spinner"></i>';
				$('.list-group').find('#ac').html(i);
				$('.list-group').find('#caja_ini').html(i);
				$('.list-group').find('#recogida').html(i);
				$('.list-group').find('#cobrados').html(i);
				$('.list-group').find('#total_prestamos').html(i);
				$('.list-group').find('#gastos').html(i);
				$('.list-group').find('#caja').html(i);
			},
			success: function(r){
				console.log(r);
				caja = parseInt(r['cobros']) + parseInt(r['ac']) - parseInt(r['prestamos']) - parseInt(r['gastos']) + parseInt(r['ci']);
				r['caja'] = caja;
				$('.list-group').find('#ac').text(r['ac']);
				$('.list-group').find('#caja_ini').text(r['ci']);
				$('.list-group').find('#recogida').text(r['cobros']);
				$('.list-group').find('#cobrados').text(r['cobrados'] || 0);
				$('.list-group').find('#total_prestamos').text(r['prestamos']);
				$('.list-group').find('#gastos').text(r['gastos']);
				$('.list-group').find('#caja').text(caja);
					//update_cuadre_ventor(r);
			},
			error: function(xhr, status, error){
					console.log(xhr.responseText);
			},
		});
	});
}
function update_cuadre_ventor(r){
	var fecha = $('#fecha').val();
	r['caja'] = caja;
	var datos = {datos: r, id_user: id_ventor, fecha:fecha};
	$.ajax({
		url: base_url+'ajax/update_cuadre_ventor',
		type: 'POST',
		dataType: 'json',
		data: datos,
		beforeSend: function(){
	
		},
		success: function(r){
				console.log(r);
		},
		error: function(xhr, status, error){
				console.log(xhr.responseText);
		},
	});
}
function add_aporte_capital(){
	$('#body_cuadre').on('click','#ac',function(){
		var n = $(this).find('input').length;
		if(n == 0 && check == true){
			check = false;
			var td = $(this);
			var fecha = $('#fecha').val();
			if(fecha == hoy){
				var input = 
				'<div class="form-group" style="width: 200px; margin: 0 auto"><div class="input-group">'+
					'<input type="number" min="0" class="form-control" />'+
					'<span class="input-group-btn">'+
						'<span class="btn btn-primary" id="confirm_ac"><i class="fa fa-check"></i></span>'+
						'<span class="btn btn-danger" id="cancel_ac"><i class="fa fa-close"></i></span>'+
					'</span>'+
				'</div></div>';
				$(td).html(input);
			}
		}
	});
}
function save_ac(){
	$('#body_cuadre').on('click','.btn#confirm_ac',function(){
		var val = $(this).closest('.form-group').find('input[type="number"]').val();
		var td = $(this).closest('#ac');
		var ac = parseFloat($(td).attr('data-val'));
		var fecha = $('#fecha').val();
		var datos = {monto: val,fecha: fecha, id_user: id_ventor};
		$.ajax({
			url: base_url+'ajax/add_aporte_capital',
			type: 'POST',
			dataType: 'json',
			data: datos,
			beforeSend: function(){
		
			},
			success: function(r){
				if(r=='1'){
					$(td).attr('data-val',val);
					$(td).text(Number(val).toFixed(2));
					check = true;
				}
			},
			error: function(xhr, status, error){
					console.log(xhr.responseText);
			},
		});
	});
}
function cancel_ac(){
	$('#body_cuadre').on('click','span#cancel_ac',function(){
		var span = $(this).closest('span#ac');
		var ac = $(span).attr('data-val');
		$(span).html(Number(ac).toFixed(2));
		setTimeout(function () {
			check = true;
		}, 500);
	});
}
function confirmar(){
	$('#confirmar_cuadre').click(function(){
		var datos = {id_ventor: id_ventor};
		var btn = $(this);
		$.ajax({
			url: base_url+'ajax/confirmar_cuadre',
			type: 'POST',
			dataType: 'json',
			data: datos,
			beforeSend: function(){
				$(btn).html('<i class="fa fa-spin fa-spinner"></i>')
			},
			success: function(r){
				$(btn).removeClass('btn-primary').addClass('bg-green-jungle').html('CUADRE CONFIRMADO <i class="fa fa-check"></i>');
				$('.list-group-item').addClass('bg-green-jungle');
				window.cuadre_cerrado = 1;
				updateUnpaidsCards();
					console.log(r);
			},
			error: function(xhr, status, error){
					console.log(xhr.responseText);
			},
		});
	});
	$('#btn_reabrir_cuadre').click(function(){
		if(!confirm('Reabrir el cuadre de hoy? Se permitiran movimientos otra vez.')) return;
		var btn = $(this);
		$.ajax({
			url: base_url+'ajax/reabrir_cuadre',
			type: 'POST',
			dataType: 'json',
			data: {id_ventor: id_ventor},
			beforeSend: function(){ $(btn).prop('disabled', true); },
			success: function(r){
				if(r && r.ok == 1){
					window.location.reload();
				} else {
					alert((r && r.msg) || 'No se pudo reabrir');
					$(btn).prop('disabled', false);
				}
			}
		});
	});
}
function updateUnpaidsCards(){
	const data = {id_ventor}
	$.ajax({
		type: "POST",
		url: base_url+"api/cuadre/updateUnpaidCardsp",
		data,
		dataType: "json",
		success: function (response) {
			console.log({response});
		},
		error: function(xhr, status, error){
			console.error(xhr.responseText);
	},
	});
}
