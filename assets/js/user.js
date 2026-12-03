var enable = 0;
$(document).ready(function(){
	check_user();
	save_user();
	hide_alert();
});
	function save_user(){
		$('#form_user').on('submit',function(event){
			event.preventDefault();
			console.log(666);
			var form = $(this);
			if(enable == 0){
				var usuario = $(form).find('input#user').val();
				var pass = $(form).find('input#password').val();
				var datos = {
					user: usuario,
					password: pass,
					id_user: id_ventor,
					location_exempt: $('#location_exempt').is(':checked') ? 1 : 0
				};
				$.ajax({
					url: base_url+'ajax/update_user',
					type: 'POST',
					data: datos,
					beforeSend: function(){
				
					},
					success: function(r){
						if(r=='1'){
							$('#alert_success').show();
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
	function check_user(){
		$('#user').on('change',function(){
			var val = $(this).val();
			var datos = {user: val};
			$.ajax({
				url: base_url+'ajax/check_user',
				type: 'POST',
				data: datos,
				beforeSend: function(){
					$('#status_user').addClass('bg-yellow-saffron').removeClass('bg-green-jungle bg-red').html('<i class="fa fa-spin fa-spinner"></i>');
				},
				success: function(r){
					if(r == '1'){
						$('#status_user').removeClass('bg-yellow-saffron').addClass('bg-red').html('<i class="fa fa-close"></i>');
						enable = 1;
					}else {
						$('#status_user').removeClass('bg-yellow-saffron').addClass('bg-green-jungle').html('<i class="fa fa-check"></i>');
						enable = 0;
					}
				    //console.log(r);
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function hide_alert(){
		$('.alert').click(function(){
			$(this).hide();
		});
	}


