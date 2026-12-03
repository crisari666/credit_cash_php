var enable = 0;
function over_edit(){
	var icon = '<span class="pull-right" id="icon_edit"><i class="fa fa-edit"></i></span>';
	$('li[id="edit"]').mouseover(function(){
		var n = $(this).find('#icon_edit').length;
		if(n == 0){
			$(this).append(icon);
		}
	}).mouseleave(function(){
		$(this).find('#icon_edit').remove();
	});
}
function edit_fecha(){
	$('li#date').find('#icon').click(function(event) {
		var input = $('#input_date').clone();
		$(input).css('display','inline-block');
		$('#date').find('#val').html($(input).prop('outerHTML'));
	});
}
function edit_input(){
	$('#inputs').on('click','[id="icon_edit"]',function(){
		console.log(666);
		var input = $('#input_edit').clone();
		var li = $(this).closest('li');
		$(input).css('display','inline-block');
		$(li).find('#val').html($(input).prop('outerHTML'));
	});
}
function save_date(){
	$('li#date').on('click','#confirm_date',function(){
		var fecha = $('li#date').find('[id="fecha_edit"]').val();
		var datos = {fecha: fecha, id_card:id_card};
		$.ajax({
			url: base_url+'ajax/edit_date_card',
			type: 'POST',
			dataType: 'json',
			data: datos,
			beforeSend: function(){
		
			},
			success: function(r){
				if(r['response'] == 1){
					$('#date').find('#val').html(fecha+' 00:00:00');
				}
					console.log(r);
			},
			error: function(xhr, status, error){
					console.log(xhr.responseText);
			},
		});
		
	})
}
function save_input(){
	$('#inputs').on('click','#confirm',function(){
		var li = $(this).closest('li');
		var val = $(li).find('input').val();
		var columna = $(li).attr('data-val');
		var datos = {val: val, column: columna, id_card:id_card};
		$.ajax({
			url: base_url+'ajax/edit_input_card',
			type: 'POST',
			dataType: 'json',
			data: datos,
			beforeSend: function(){
		
			},
			success: function(r){
				if(r['response'] == 1){
					if(columna === 'tel'){
						$(li).find('#val').closest('a').attr('href', 'tel:'+val);
					}
					$(li).find('#val').html(val);
				}
					console.log(r);
			},
			error: function(xhr, status, error){
					console.log(xhr.responseText);
			},
		});
		
	})
}
function over_card(){
	$('[id="over_card"]').mouseenter(function(event) {
		var fecha = $(this).data('fecha');
		if(fecha == hoy){
			$(this).append('<div class="close" id="remove_abono"><span class="btn btn-xs btn-danger"><i class="fa fa-spin fa-spinner"></i></span></div>');
			console.log(666);
		}
	}).mouseleave(function(event){
		$(this).find('.close').remove();
	});
}
function remove_pago(){
	$('#historial_pagos').on('click','[id="remove_abono"]',function(){
		if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
		var casilla = $(this).closest('[id="over_card"]');
		var fecha = $(casilla).data('fecha');
		if(fecha == hoy){
			var id = $(casilla).data('id')
			var datos = {id: id, date: fecha};
			$.ajax({
				url: base_url+'ajax/remove_abono',
				type: 'POST',
				data: datos,
				beforeSend: function(){
			
				},
				success: function(r){
					try { if (typeof r === 'string' && r.charAt(0) === '{') r = JSON.parse(r); } catch (e) {}
					if (window.CuadreLock && window.CuadreLock.handleAjaxError(r)) return;
					if(r=='1'){
						$(casilla).remove();
					}
						console.log(r);
				},
				error: function(xhr, status, error){
						console.log(xhr.responseText);
				},
			});
		}
	});
}
function openMap(){
	$('#showModalCardPosition').on('click',function(){
		const lat = $(this).attr('data-lat');
		const lng = $(this).attr('data-lng');
		console.log({lat, lng});
		setInfoCardPos({lat, lng})
		$('#modalUpdateCardPos').modal('show');
		const position = { 
			lng: Number(lng == '' ? 77.97525704328993: lng), 
			lat: Number(lat == '' ?  8.373216083312958: lat)};
		const map = new google.maps.Map(document.getElementById("map"), {
			zoom: 15,
			center: position,
		});
		const marker =  new google.maps.Marker({
			position: position,
			map,
			title: "Hello World!",
		});

		map.addListener('click',(el) => {
			const pos = el.latLng;
			const lat = pos.lat();
			const lng = pos.lng();
			setInfoCardPos({lat, lng})
			marker.setPosition({lat, lng})
			$('#btnUpdateCardPos').removeClass('disabled');
		})
	})	
}

const setInfoCardPos = ({lat, lng}) => {
	$('#cardLat').text(lat)
	$('#cardLng').text(lng)
	$('#latInputCard').val(lat)
	$('#lngInputCard').val(lng)
}

const saveCardPos = async () => {
	$('#btnUpdateCardPos').on('click',  async function() {
		const lat = $('input#latInputCard').val()
		const lng = $('input#lngInputCard').val()
		$('#showModalCardPosition').attr('data-lat',lat)
		$('#showModalCardPosition').attr('data-lng',lng)
		$(this).addClass('disabled');
		$(this).html('Guardando <i class="fa fa-spinner fa-spin"></i>')
		console.log({lat, lng});
		await saveUserPositionRequest({column: 'lat', val: lat})
		await saveUserPositionRequest({column: 'lng', val: lng})
		$('#modalUpdateCardPos').modal('hide');
		$(this).removeClass('disabled').html('ACTUALIZAR POSICION');
	})
}

const saveUserPositionRequest = async ({column, val}) => {
	var datos = {val, column, id_card};
	$.ajax({
		url: base_url+'ajax/edit_input_card',
		type: 'POST',
		dataType: 'json',
		data: datos,
		beforeSend: function(){

		},
		success: function(r){
			return true;
		},
		error: function(xhr, status, error){
				console.log(xhr.responseText);
		},
	});
}

const getUnpaidRequest = async() => {
	var datos = {id_card};
	$.ajax({
		url: base_url+'api/cards/getUnpaidsForClient',
		type: 'POST',
		dataType: 'json',
		data: datos,
		beforeSend: function(){

		},
		success: function(r){
			if(r.unpaids !== undefined){
				const {unpaids = []} = r
				for(const unpaid of unpaids){
					const div = `
					<div class="col-md-3 col-xs-3 casilla_tarjeta" data-id="<? echo $v->id; ?>" data-fecha="<? echo $fecha[0]; ?>" style="font-size: 10px; margin:0; ">
					<b>Fecha:</b><br> ${unpaid.date} <br>
				</div>
					`
					$("#history-unpaids").append(div)
				}
			}
		
			return true;
		},
		error: function(xhr, status, error){
				console.log(xhr.responseText);
		},
	});
}

var pendingManageFotos = { documento: null, casa: null, trabajo: null };

function normalizeCardFotos(raw){
	var base = { documento: null, casa: null, trabajo: null };
	if(!raw || typeof raw !== 'object' || Array.isArray(raw)){ return base; }
	['documento','casa','trabajo'].forEach(function(t){
		if(raw[t]){ base[t] = raw[t]; }
	});
	return base;
}

function countTypedFotos(fotos){
	var n = 0;
	['documento','casa','trabajo'].forEach(function(t){ if(fotos && fotos[t]){ n++; } });
	return n;
}

function renderCardPhotosGallery(){
	cardFotos = normalizeCardFotos(cardFotos);
	var $badge = $('#fotosCountBadge');
	var n = countTypedFotos(cardFotos);
	if(n > 0){ $badge.text(n).show(); } else { $badge.hide().text('0'); }
	['documento','casa','trabajo'].forEach(function(tipo){
		var file = cardFotos[tipo];
		var $empty = $('.js-manage-foto-empty[data-tipo="'+tipo+'"]');
		var $wrap = $('.js-manage-foto-thumb-wrap[data-tipo="'+tipo+'"]');
		var $img = $('.js-manage-foto-thumb[data-tipo="'+tipo+'"]');
		if(file){
			$empty.hide();
			$img.attr('src', imgClientBase + file);
			$wrap.show();
		} else {
			$wrap.hide();
			$img.attr('src', '');
			$empty.show();
		}
	});
}

function setupLocationLinkUi(){
	if(typeof canEditLocation !== 'undefined' && !canEditLocation){
		$('#wrapUpdateCardPos').hide();
		return;
	}
	$('#modalEditLocationLink').on('show.bs.modal', function(){
		$('#edit_location_link').val($('#cardLocationLink').val() || '');
		$('#editLocationAlert').hide();
	});
	$('#btnSaveLocationLink').on('click', function(){
		var link = $.trim($('#edit_location_link').val());
		var $btn = $(this);
		$btn.prop('disabled', true).attr('aria-busy', 'true');
		$.ajax({
			url: base_url+'ajax/update_location_link',
			type: 'POST',
			dataType: 'json',
			data: { id_card: id_card, location_link: link },
			success: function(r){
				$btn.prop('disabled', false).attr('aria-busy', 'false');
				if(r && r.response == 1){
					$('#cardLocationLink').val(link);
					var $open = $('#btnOpenLocationLink');
					if(link){
						$open.attr('href', link).show();
					} else {
						$open.attr('href', '#').hide();
					}
					if(r.lat){
						$('#showModalCardPosition').attr('data-lat', r.lat).attr('data-lng', r.lng);
					}
					$('#editLocationAlert').removeClass('alert-danger').addClass('alert-success').text('Link guardado').show();
					setTimeout(function(){ $('#modalEditLocationLink').modal('hide'); }, 700);
				} else {
					$('#editLocationAlert').removeClass('alert-success').addClass('alert-danger').text((r && r.msg) || 'No se pudo guardar').show();
				}
			},
			error: function(xhr){
				$btn.prop('disabled', false).attr('aria-busy', 'false');
				$('#editLocationAlert').removeClass('alert-success').addClass('alert-danger').text('Error al guardar el link').show();
				console.log(xhr.responseText);
			}
		});
	});
}

function setupCardPhotosUi(){
	cardFotos = normalizeCardFotos(cardFotos);
	renderCardPhotosGallery();
	$('#modalCardPhotos').on('show.bs.modal', function(){
		$('#manageFotosAlert').hide();
		$('.js-manage-foto-input').val('');
		pendingManageFotos = { documento: null, casa: null, trabajo: null };
		renderCardPhotosGallery();
	});
	$('.js-manage-foto-input').on('change', function(){
		var tipo = $(this).data('tipo');
		var file = this.files && this.files[0] ? this.files[0] : null;
		if(!file || !file.type || file.type.indexOf('image/') !== 0){
			pendingManageFotos[tipo] = null;
			return;
		}
		pendingManageFotos[tipo] = file;
		var reader = new FileReader();
		reader.onload = function(e){
			$('.js-manage-foto-empty[data-tipo="'+tipo+'"]').hide();
			$('.js-manage-foto-thumb[data-tipo="'+tipo+'"]').attr('src', e.target.result);
			$('.js-manage-foto-thumb-wrap[data-tipo="'+tipo+'"]').show();
		};
		reader.readAsDataURL(file);
	});
	$(document).on('click', '.js-manage-open-preview', function(e){
		e.preventDefault();
		var tipo = $(this).data('tipo');
		var src = $('.js-manage-foto-thumb[data-tipo="'+tipo+'"]').attr('src');
		if(!src){ return; }
		$('#previewImage').attr('src', src);
		$('#modalImagePreview').modal('show');
	});
	$('#btnUploadCardFotos').on('click', function(){
		var hasAny = false;
		['documento','casa','trabajo'].forEach(function(t){ if(pendingManageFotos[t]){ hasAny = true; } });
		if(!hasAny){
			$('#manageFotosAlert').removeClass('alert-success').addClass('alert-danger').text('Selecciona al menos una imagen').show();
			return;
		}
		var fd = new FormData();
		fd.append('id_card', id_card);
		['documento','casa','trabajo'].forEach(function(tipo){
			if(pendingManageFotos[tipo]){
				fd.append('foto_'+tipo, pendingManageFotos[tipo]);
			}
		});
		var $btn = $(this);
		$btn.prop('disabled', true).attr('aria-busy', 'true');
		$.ajax({
			url: base_url+'ajax/upload_card_fotos',
			type: 'POST',
			dataType: 'json',
			data: fd,
			processData: false,
			contentType: false,
			success: function(r){
				$btn.prop('disabled', false).attr('aria-busy', 'false');
				if(r && r.response == 1){
					cardFotos = normalizeCardFotos(r.fotos);
					pendingManageFotos = { documento: null, casa: null, trabajo: null };
					$('.js-manage-foto-input').val('');
					renderCardPhotosGallery();
					$('#manageFotosAlert').removeClass('alert-danger').addClass('alert-success').text('Fotos guardadas').show();
				} else {
					$('#manageFotosAlert').removeClass('alert-success').addClass('alert-danger').text((r && r.msg) || 'No se pudieron subir').show();
				}
			},
			error: function(xhr){
				$btn.prop('disabled', false).attr('aria-busy', 'false');
				$('#manageFotosAlert').removeClass('alert-success').addClass('alert-danger').text('Error al subir fotos').show();
				console.log(xhr.responseText);
			}
		});
	});
}

$(document).ready(function(){

	$('li#date').mouseover(function(){
		$(this).find('#icon').show();
	}).mouseleave(function(){
		$(this).find('#icon').hide();
	});
	edit_fecha();
	over_card();
	remove_pago();
	openMap();
	if(typeof canEditLocation === 'undefined' || canEditLocation){
		saveCardPos();
	} else {
		$('#wrapUpdateCardPos').hide();
	}
	getUnpaidRequest();
	setupLocationLinkUi();
	setupCardPhotosUi();
	$(document).on('show.bs.modal', '.modal', function(){
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function(){
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});
	if(level_user=='admin'){
		over_edit();
		save_date();
		edit_input();
		save_input();
	}
});
	