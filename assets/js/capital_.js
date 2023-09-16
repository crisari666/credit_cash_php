$(document).ready(function(){
	add_capital();
	add_aporte_capital();
	save_ac();
});
	function add_capital(){
		$('.btn[id="add_capital"]').on('click',function(){
			var btn = $(this);
			var td = $(btn).closest('td');
			var datos = {
				capitalT: parseInt($('#capitalT').attr('data-val')),
				prestamos_p: parseInt($('#prestamos_p').attr('data-val')),
				global: parseInt($('#global').attr('data-val')),
				caja: parseInt($('#caja').attr('data-val')),
				id_ventor: id_ventor
			};
			$.ajax({
				url: base_url+'ajax/add_capital',
				type: 'POST',
				data: datos,
				beforeSend: function(){
					$(btn).removeClass('btn-primary').addClass('btn-warning').html('<i class="fa fa-spin fa-spinner"></i>');
				},
				success: function(r){
					$(td).html('<i class="fa fa-check"></i>');
				    //console.log(r);
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function add_aporte_capital(){
		$('[id="ac"]').on('click',function(){
			console.log(666);
			var td = $(this).closest('td');
			var input = 
			'<div class="form-group" style="width: 150px; margin: 0 auto"><div class="input-group">'+
				'<input type="number" min="0" class="form-control" />'+
				'<span class="input-group-btn">'+
					'<span class="btn btn-primary" id="confirm_ac"><i class="fa fa-check"></i></span>'+
					'<span class="btn btn-danger" id="cancel_ac"><i class="fa fa-cancel"></i></span>'+
				'</span>'+
			'</div></div>';
			$(td).html(input);
		});
	}
	function save_ac(){
		$('#body_table').on('click','.btn#confirm_ac',function(){
			var val = $(this).closest('.form-group').find('input[type="number"]').val();
			var td = $(this).closest('td');
			var a_c = parseFloat($(td).attr('data-val'));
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
						$(td).text(Number(val).toFixed(2));
					}
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function cancel_ac(){
		$('#body_table').on('click','.btn#confirm_ac',function(){
			var val = $(this).closest('.form-group').find('span#ac').attr('data-val');
			$(this).closest('.form-group').find('span#ac').text(Number(val).toFixed(2));
		});
	}
