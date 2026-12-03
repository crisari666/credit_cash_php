var enable = 0;
$(document).ready(function(){
	add_cliente();
	hide_alert();
});
function add_cliente (){
	$('#form_user').on('submit',function(event){
		event.preventDefault();
		var form = $(this);
		if(enable == 0){
			var datos = {
				nombre: $(form).find('input#name').val(),
				ocupacion: $(form).find('input#ocupacion').val(),
				tel: $(form).find('input#telefono').val(),
				direccion: $(form).find('input#direccion').val(),
				documento_id: $(form).find('input#documento_id').val()
			};
			$.ajax({
				url: base_url+'ajax/save_cliente',
				type: 'POST',
				dataType: 'json',
				data: datos,
				success: function(r){
					if(r && r.ok == 1){
						$('#alert_success').show();
						$(form).find('input').val('');
					} else {
						$('#alert_error').show();
					}
				},
				error: function(){
					$('#alert_error').show();
				}
			});
		}else {
			alert('Corrige los errores');
		}
	});
}
function hide_alert(){
	$('.alert').click(function(){
		$(this).hide();
	});
}
