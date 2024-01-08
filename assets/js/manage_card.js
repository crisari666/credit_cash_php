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
	$('li#edit').on('click','#confirm',function(){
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
	saveCardPos();
	getUnpaidRequest();
	if(level_user=='admin'){
		over_edit();
		save_date();
		edit_input();
		save_input();
	}
});
	