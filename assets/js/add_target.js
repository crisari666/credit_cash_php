var porcent;
var enable = 0;
$(document).ready(function(){
	change_val();
	//change_prestamo();
	//change_n_cuotas();
	//autocomplete_name();
	//change_diario();
	add_target();
	getUserPosition();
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
				id_ventor: $('#id_ventor').val(),
				lat: $('#latInput').val(),
				lng: $('#lngInput').val(),
			};
			console.log({datos});
			$.ajax({
				url: base_url+'ajax/crear_tarjeta',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
					$('#btn_submit').prop('disabled',true);
			
				},
				success: function(r){
					console.log(r);
					console.log();
					if(r == '1' || (r.response != undefined && r.response == '1')){
						if(level == 'admin'){
							window.location = base_url+level+'/list_ventors';
						}else {
							window.location = base_url+level+'/';
						}
						//$('#name,#direccion,#tel,#ocupacion,#prestamo,#total_pago,#diario,#n_cuotas,#cuotas_restantes,#saldo_pendiente').val('');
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