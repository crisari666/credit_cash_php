
$(document).ready(function(){
	plugin_fecha();
	change_date();
});

	function plugin_fecha(){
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
	}
	function change_date(){
		$('#fecha').change(function(){
			var val = $(this).val();
			var datos = {fecha: val, id_user:id_ventor};
			var body =$('#body_list');
			$.ajax({
				url: base_url+'ajax/prestamos_ventor',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$(body).html('<tr><td colspan="3" class="text-center"><h4><i class="fa fa-spinner fa-spin"></i></h4></td></tr>');
				},
				success: function(r){
					console.log(r);
					var tr = '';
					if(r.length == 0){
						tr = '<tr><td colspan="3" class="text-center"><h4>Este dia no se realizo un prestamo nuevo</h4></td></tr>';
					} else {
						$.each(r,function(index,el){
							tr += 
							'<tr>'+
								'<td class="text-center">'+el['id']+'</td>'+
								'<td class="bold">'+el['nombre']+'</td>'+
								'<td class="text-center font-red">'+el['prestamo']+'</td>'+
							'</tr>';
						});
					}
					console.log(tr);
					$(body).html(tr);
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
