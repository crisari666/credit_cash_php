$(document).ready(function(){
	login();
});
	function login(){
		$('#form_login').on('submit',function(event){
			event.preventDefault();
			var user = $('#user').val();
			var pass = $('#pass').val();
			var datos = {usuario: user, contra: pass};
			$.ajax({
				url: base_url+'login/validate_login',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$('#alert_load').show();
				},
				success: function(r){
					console.log(r)
					$('#alert_load').hide();
					if(r['response'] == 1){
						var level = r['level'];
						$('#alert_ok').show();
						console.log('redireccion');
						window.location = base_url+level;
					} else {
						$('#alert_error').show();
						setTimeout(function(){
							$('#alert_error').hide();
						}, 2500);
					}
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}