var enable = 0;
$(document).ready(function(){
	add_cliente();
	hide_alert();
});
	function add_cliente (){
		$('#form_user').on('submit',function(event){
			event.preventDefault();
			console.log(666);
			var form = $(this);
			if(enable == 0){
				var name = $(form).find('input#name').val();
				var adress = $(form).find('input#direccion').val();
				var ocupacion = $(form).find('input#ocupacion').val();
				var telefono = $(form).find('input#telefono').val();
				var datos = {name: name,ocupacion:ocupacion,telefono:telefono,direccion:adress};
				$.ajax({
					url: base_url+'ajax/add_cobrador',
					type: 'POST',
					data: datos,
					beforeSend: function(){
				
					},
					success: function(r){
						if(r=='1'){
							$('#alert_success').show();
							$(form).find('input#name').val('');
							$(form).find('input#direccion').val('');
							$(form).find('input#ocupacion').val('');
							$(form).find('input#telefono').val('');
						}
					    console.log(r);
					},
					error: function(xhr, status, error){
					    console.log(xhr.responseText);
					},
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


