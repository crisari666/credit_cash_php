var porcent;
var enable = 0;
$(document).ready(function(){
	change_val();
	//change_prestamo();
	//change_n_cuotas();
	//autocomplete_name();
	//change_diario();
	add_target();
	porcent = $('#porcentaje');
});
	function add_target(){
		var	cant_cash
		var diario
		$('#form_tarjeta').on('submit',function(event){
			event.preventDefault();
			var datos = {
				fecha: $('input#fecha').val(),
				name: $('#name').val(),
				direccion: $('#direccion').val(),
				porcentaje: $(porcent).val(),
				tel: $('#tel').val(),
				ocupacion: $('#ocupacion').val(),
				prestamo: $('#prestamo').val(),
				total: $('#total_pago').val(),
				diario: $('#diario').val(),
				n_cuotas: $('#n_cuotas').val(),
				id_ventor: $('#id_ventor').val()
			};
			$.ajax({
				url: base_url+'ajax/crear_tarjeta',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$('#btn_submit').prop('disabled',true);
			
				},
				success: function(r){
					if(r == '1'){
						if(level == 'admin'){
							window.location = base_url+level+'/list_ventors';
						}else {
							window.location = base_url+level+'/';
						}
						//$('#name,#direccion,#tel,#ocupacion,#prestamo,#total_pago,#diario,#n_cuotas,#cuotas_restantes,#saldo_pendiente').val('');
				    	console.log(r);
					}
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function change_val(){
		$('#prestamo,#porcentaje,#n_cuotas,#diario').on('change',function(){
			var id = $(this).attr('id');
			var porcentaje =  parseFloat(_porcentaje());
			var prestamo = parseFloat($('#prestamo').val());
			var interes = prestamo*porcentaje;
			var total = parseFloat(prestamo)+parseFloat(interes);
			var diario = parseFloat($('#diario').val());
			var n_cuotas = parseFloat($('#n_cuotas').val());
			if(id=='prestamo'||id=='porcentaje'){
				$('#n_cuotas, #cuotas_restantes').val(n_cuotas);
				$('#total_pago').val(total);
				$('#diario').val(total/n_cuotas);
			}
			if(id=='diario'){
				$('#n_cuotas, #cuotas_restantes').val(total/diario);
			}
			if(id=='n_cuotas'){
				$('#diario').val(total/n_cuotas);
			}
		});
	}
	

	function _porcentaje(){
		return parseFloat($(porcent).val())/100;
	}




