var porcent;
var enable = 0;
var typedFotos = { documento: null, casa: null, trabajo: null };
var typedFotoUrls = { documento: null, casa: null, trabajo: null };
var clienteFotosFlags = { documento: 0, casa: 0, trabajo: 0 };
$(document).ready(function(){
	change_val();
	add_target();
	getUserPosition();
	setupTypedFotos();
	setupStackedModals();
	setupClienteAutocomplete();
	setupBuscarClienteModal();
	porcent = $('#porcentaje');
	if (window.CuadreLock) { window.CuadreLock.applyUi(); }
});
function applyClienteLink(item){
	if (!item) return;
	$('#id_cliente').val(item.value || item.id || '');
	$('#cliente_existente').val('1');
	$('#name').val(item.nombre || item.label || '');
	if (item.tel) $('#tel').val(item.tel);
	if (item.direccion) $('#direccion').val(item.direccion);
	if (item.ocupacion) $('#ocupacion').val(item.ocupacion);
	if (item.documento_id) $('#documento_id').val(item.documento_id);
	clienteFotosFlags = {
		documento: (item.fotos && item.fotos.documento) ? 1 : 0,
		casa: (item.fotos && item.fotos.casa) ? 1 : 0,
		trabajo: (item.fotos && item.fotos.trabajo) ? 1 : 0
	};
	$('#cliente_existente_badge').show();
	updateImagenesBadge();
}
function clearClienteLink(){
	$('#id_cliente').val('');
	$('#cliente_existente').val('0');
	clienteFotosFlags = { documento: 0, casa: 0, trabajo: 0 };
	$('#cliente_existente_badge').hide();
	updateImagenesBadge();
}
function setupClienteAutocomplete(){
	if (!$('#name').length || !$.fn.autocomplete) return;
	$('#name').autocomplete({
		minLength: 2,
		source: function(request, response){
			$.post(base_url + 'ajax/autocomplete', { term: request.term }, function(data){
				try { if (typeof data === 'string') data = JSON.parse(data); } catch (e) { data = []; }
				response(data || []);
			});
		},
		select: function(event, ui){
			applyClienteLink(ui.item);
			return false;
		}
	});
	$('#name').on('input', function(){
		if ($('#cliente_existente').val() === '1' && !$('#id_cliente').val()) {
			clearClienteLink();
		}
	});
	$('#btn_quitar_cliente').on('click', function(){
		clearClienteLink();
	});
}
function setupBuscarClienteModal(){
	var debounceTimer = null;
	var lastTerm = '';
	function renderEmpty(msg){
		$('#buscar_cliente_results').html(
			'<tr class="js-buscar-empty"><td colspan="4" class="text-muted text-center">' +
			(msg || 'No hay coincidencias. Prueba otro nombre o telefono.') +
			'</td></tr>'
		);
	}
	function renderRows(rows){
		if (!rows || !rows.length) {
			renderEmpty();
			return;
		}
		var html = '';
		rows.forEach(function(r, idx){
			var nombre = $('<div/>').text(r.nombre || r.label || '').html();
			var tel = $('<div/>').text(r.tel || '—').html();
			var doc = $('<div/>').text(r.documento_id || '—').html();
			html += '<tr class="js-buscar-row" data-idx="' + idx + '">' +
				'<td class="bold">' + nombre + '</td>' +
				'<td>' + tel + '</td>' +
				'<td>' + doc + '</td>' +
				'<td class="text-center">' +
				'<button type="button" class="btn btn-xs btn-primary js-usar-cliente">Usar cliente</button>' +
				'</td></tr>';
		});
		$('#buscar_cliente_results').html(html).data('rows', rows);
	}
	function search(term){
		term = $.trim(term || '');
		if (term.length < 2) {
			renderEmpty('Escribe para buscar clientes.');
			$('#buscar_cliente_loading').hide();
			return;
		}
		if (term === lastTerm) return;
		lastTerm = term;
		$('#buscar_cliente_loading').show();
		$.post(base_url + 'ajax/autocomplete', { term: term }, function(data){
			$('#buscar_cliente_loading').hide();
			try { if (typeof data === 'string') data = JSON.parse(data); } catch (e) { data = []; }
			renderRows(data || []);
		}).fail(function(){
			$('#buscar_cliente_loading').hide();
			renderEmpty('No se pudo buscar. Intenta de nuevo.');
		});
	}
	$('#modalBuscarCliente').on('shown.bs.modal', function(){
		lastTerm = '';
		$('#buscar_cliente_q').val('').focus();
		renderEmpty('Escribe para buscar clientes.');
	});
	$('#buscar_cliente_q').on('input', function(){
		var term = $(this).val();
		clearTimeout(debounceTimer);
		debounceTimer = setTimeout(function(){ search(term); }, 250);
	});
	$('#buscar_cliente_results').on('click', '.js-usar-cliente', function(){
		var idx = parseInt($(this).closest('tr').data('idx'), 10);
		var rows = $('#buscar_cliente_results').data('rows') || [];
		var item = rows[idx];
		if (!item) return;
		applyClienteLink(item);
		$('#modalBuscarCliente').modal('hide');
	});
}
function docsCompletos(){
	var ok = true;
	['documento','casa','trabajo'].forEach(function(tipo){
		if (!typedFotos[tipo] && !clienteFotosFlags[tipo]) {
			ok = false;
		}
	});
	return ok;
}
	function setupStackedModals(){
		$(document).on('show.bs.modal', '.modal', function(){
			var zIndex = 1040 + (10 * $('.modal:visible').length);
			$(this).css('z-index', zIndex);
			setTimeout(function(){
				$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
			}, 0);
		});
	}
	function add_target(){
		$('#form_tarjeta').on('submit',function(event){
			event.preventDefault();
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			$('#alert_error').hide();
			$('#alert_docs').hide();
			if (!docsCompletos()) {
				$('#alert_docs').show();
				$('#modalAddCardImages').modal('show');
				return;
			}
			var fd = new FormData();
			fd.append('fecha', $('input#fecha').val());
			fd.append('name', $('#name').val());
			fd.append('direccion', $('#direccion').val());
			fd.append('porcentaje', $(porcent).val());
			fd.append('tel', $('#tel').val());
			fd.append('ocupacion', $('#ocupacion').val());
			fd.append('documento_id', $('#documento_id').val() || '');
			fd.append('id_cliente', $('#id_cliente').val() || '');
			fd.append('cliente_existente', $('#cliente_existente').val() || '0');
			fd.append('prestamo', $('#prestamo').val());
			fd.append('total', $('#total_pago').val());
			fd.append('diario', $('#diario').val());
			fd.append('n_cuotas', $('#n_cuotas').val());
			fd.append('id_ventor', $('#id_ventor').val());
			fd.append('lat', $('#latInput').val());
			fd.append('lng', $('#lngInput').val());
			fd.append('location_link', $('#location_link').val());
			['documento','casa','trabajo'].forEach(function(tipo){
				if(typedFotos[tipo]){
					fd.append('foto_'+tipo, typedFotos[tipo]);
				}
			});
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
					if (window.CuadreLock && window.CuadreLock.handleAjaxError(r)) return;
					if(r && r.error === 'docs_requeridos'){
						$('#alert_docs').show();
						$('#modalAddCardImages').modal('show');
						return;
					}
					if(r && (r.error === 'cliente_requerido' || r.error === 'cliente_no_encontrado')){
						alert(r.msg || 'Cliente existente invalido');
						$('#modalBuscarCliente').modal('show');
						return;
					}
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
	function updateImagenesBadge(){
		var n = 0;
		['documento','casa','trabajo'].forEach(function(t){
			if(typedFotos[t] || clienteFotosFlags[t]){ n++; }
		});
		var $badge = $('#imagenesCountBadge');
		if(n > 0){ $badge.text(n).show(); } else { $badge.hide().text('0'); }
	}
	function setupTypedFotos(){
		$('.js-typed-foto').on('change', function(){
			var tipo = $(this).data('tipo');
			var file = this.files && this.files[0] ? this.files[0] : null;
			if(!file || !file.type || file.type.indexOf('image/') !== 0){
				typedFotos[tipo] = null;
				typedFotoUrls[tipo] = null;
				$('.js-typed-thumb-wrap[data-tipo="'+tipo+'"]').hide();
				updateImagenesBadge();
				return;
			}
			typedFotos[tipo] = file;
			var reader = new FileReader();
			reader.onload = function(e){
				typedFotoUrls[tipo] = e.target.result;
				$('.js-typed-thumb[data-tipo="'+tipo+'"]').attr('src', e.target.result);
				$('.js-typed-thumb-wrap[data-tipo="'+tipo+'"]').show();
				updateImagenesBadge();
			};
			reader.readAsDataURL(file);
		});
		$(document).on('click', '.js-open-foto-preview', function(e){
			e.preventDefault();
			var tipo = $(this).data('tipo');
			var src = typedFotoUrls[tipo];
			if(!src){ return; }
			$('#previewImage').attr('src', src);
			$('#modalImagePreview').modal('show');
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
