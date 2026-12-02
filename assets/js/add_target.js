var porcent;
var enable = 0;
var selectedFotos = [];
$(document).ready(function(){
	change_val();
	add_target();
	getUserPosition();
	setupFotoPreview();
	porcent = $('#porcentaje');
});
	function add_target(){
		$('#form_tarjeta').on('submit',function(event){
			event.preventDefault();
			$('#alert_error').hide();
			if(selectedFotos.length > 5){
				$('#fotos_limit_msg').show();
				return;
			}
			var fd = new FormData();
			fd.append('fecha', $('input#fecha').val());
			fd.append('name', $('#name').val());
			fd.append('direccion', $('#direccion').val());
			fd.append('porcentaje', $(porcent).val());
			fd.append('tel', $('#tel').val());
			fd.append('ocupacion', $('#ocupacion').val());
			fd.append('prestamo', $('#prestamo').val());
			fd.append('total', $('#total_pago').val());
			fd.append('diario', $('#diario').val());
			fd.append('n_cuotas', $('#n_cuotas').val());
			fd.append('id_ventor', $('#id_ventor').val());
			fd.append('lat', $('#latInput').val());
			fd.append('lng', $('#lngInput').val());
			fd.append('location_link', $('#location_link').val());
			for(var i = 0; i < selectedFotos.length; i++){
				fd.append('fotos[]', selectedFotos[i]);
			}
			$.ajax({
				url: base_url+'ajax/crear_tarjeta',
				type: 'POST',
				dataType: 'json',
				data: fd,
				processData: false,
				contentType: false,
				beforeSend: function(){
					$('#btn_submit').prop('disabled',true).attr('aria-busy','true');
				},
				success: function(r){
					$('#btn_submit').prop('disabled',false).attr('aria-busy','false');
					if(r == '1' || (r && r.response != undefined && r.response == '1')){
						$('#alert_success').show();
						if(level == 'admin'){
							window.location = base_url+level+'/list_ventors';
						}else {
							window.location = base_url+level+'/';
						}
					} else {
						$('#alert_error').show();
					}
				},
				error: function(xhr, status, error){
					$('#btn_submit').prop('disabled',false).attr('aria-busy','false');
					$('#alert_error').show();
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function setupFotoPreview(){
		$('#fotos').on('change', function(){
			var files = Array.prototype.slice.call(this.files || []);
			$('#fotos_limit_msg').hide();
			if(files.length > 5){
				$('#fotos_limit_msg').show();
				files = files.slice(0, 5);
			}
			selectedFotos = files;
			var $preview = $('#fotos_preview').empty();
			selectedFotos.forEach(function(file){
				if(!file.type || file.type.indexOf('image/') !== 0){ return; }
				var reader = new FileReader();
				reader.onload = function(e){
					var col = $('<div class="col-xs-4 col-md-4" style="margin-bottom:8px;"></div>');
					col.append($('<img>').attr({
						src: e.target.result,
						alt: file.name,
						style: 'max-width:100%;height:auto;border:1px solid #ddd;border-radius:4px;'
					}));
					$preview.append(col);
				};
				reader.readAsDataURL(file);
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

	let map;

async function initMap({lat=8.081246, lng=-77.794209 }) {
  const position = { lng, lat  };

  const map = new google.maps.Map(document.getElementById("map"), {
    zoom: 12,
    center: position,
  });

  const marker = new google.maps.Marker({
    position: position,
    map,
    title: "Hello World!",
  });

	map.addListener('click',(el) => {
		const pos = el.latLng;
		const lat = pos.lat();
		const lng = pos.lng();
		setInfoPosUser({lat, lng})
		marker.setPosition({lat, lng})
		$('#btnSetMapModal').removeClass('disabled');
	})
}

async function getUserPosition(){
	if(navigator.geolocation){
		const {geolocation} = navigator
		console.log({geolocation});
		geolocation.getCurrentPosition((position) => {
			const {latitude, longitude} = position.coords;
			setInfoPosUser({lat: latitude, lng: longitude})
			console.log({position, latitude, longitude});
			$('#btnSetMapModal').remove
			initMap({lat: latitude, lng: longitude})
		})
	}else{
		initMap()
		alert('Debes dar permision de posicion')
	}
}

const setInfoPosUser = ({lat, lng}) => {
	$('#userLat').text(lat)
	$('#userLng').text(lng)
	$('#latInput').val(lat)
	$('#lngInput').val(lng)
}
