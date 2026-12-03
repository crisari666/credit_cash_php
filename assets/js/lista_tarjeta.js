var list = $('#body_list');
$(document).ready(function(){
	//if(level == 'ventor'){
		var h = window.innerHeight;
		var offset = parseInt(h)-parseInt(70);
		delete_tarjeta();
		add_pago();
		confirm_pago();
		toggle_order();
		bind_renovar();
	//}
	if(level == 'admin'){
		to_mora();
	}
	$(list).sortable({
		handle: '[id="color"]',
		placeholder: "ui-state-highlight",
		scroll: true,
		start: function(event, ui){
			//$('#table-responsive').css({'overflow-x':'inherit'});
		},
		stop: function(event, ui){
			//$('#table-responsive').css({'overflow-x':'auto'});
			order_tr();
		},
	});
	$(list).sortable('disable');
});	
	var table_cards = $('table').DataTable({
		paging: false,
		"language": {
			"search": "Busqueda:"
		},
		"columnDefs": { "searchable": false, "targets": 0 },
	});
	var total_saldo = $('#total_saldos').data('total');
	var last_pago = 0;

	function toggle_order(){
		$('#order_list').click(function(){
			var val = $(this).val();
			if(val == 'on'){
				$('#table-responsive').removeClass('table-responsive');
				$(list).sortable('enable');
				$(this).val('off');
				order_list = false;

			}else if (val=='off'){
				$('#table-responsive').addClass('table-responsive');
				$(list).sortable('disable');
				$(this).val('on');
				order_list = true;
			}
		});
	}
	function bind_renovar(){
		$('#body_list').on('click', '.btn-renovar-tarjeta', function(){
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			var $tr = $(this).closest('tr');
			if (!window.openRenovacionModal) return;
			window.openRenovacionModal({
				id_card: $tr.data('id'),
				id_cliente: $tr.data('cliente') || 0,
				card: {
					nombre: $tr.data('nombre'),
					direccion: $tr.data('direccion'),
					tel: $tr.data('tel'),
					ocupacion: $tr.data('ocupacion'),
					prestamo: $tr.data('prestamo'),
					total: $tr.data('total'),
					pago_diario: $tr.data('diario'),
					n_cuotas: $tr.data('cuotas'),
					id_ventor: $tr.data('ventor')
				}
			});
		});
	}
	function add_pago(){
		$('[id="add_abono"]').click(function(){
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			var tr = $(this).closest('tr');
			var td = $(this).closest('td');
			var max =  parseFloat($(td).attr('data-max'));
			var input = 
			'<form action="" id="confirm_pago"><div class="form-group" style="max-width: 130px; margin: 0 auto"><div class="input-group">'+
				'<input type="number" min="0" max="'+max+'" required="" class="form-control" />'+
				'<span class="input-group-btn"><button class="btn btn-primary"  type="submit"><i class="fa fa-check"></i></button></span>'+
			'</div></div></form>';
			var td_abono = $(tr).find('#td_abono').html($(input).prop('outerHTML'));
		});
	}
	function confirm_pago(){
		$('#body_list').on('submit','[id="confirm_pago"]',function(event){
			event.preventDefault();
			if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
			var tr = $(this).closest('tr');
			var btn = $(this).find('button');
			var id_card = $(this).closest('tr').attr('data-id');
			var abono = parseFloat($(this).closest('td').find('[type="number"]').val());
			var max = $(this).closest('td').find('[type="number"]').attr('max');
			var td = $(this).closest('td');
			var td_saldo = $(tr).find('td#saldo');
			var last_pago = parseFloat($(td).attr('data-last-payment'));
			var datos = {id_card: id_card, abono: abono};
			if(abono > 0 && abono <= max){
				var new_m = parseFloat(max)-parseFloat(abono);
				$(td).attr('data-max',new_m)
				$(td).closest('tr').find('td#saldo').text(Number(new_m).toFixed(2));
				$.ajax({
					url: base_url+'ajax/add_abono',
					type: 'POST',
					dataType: 'json',
					data: datos,
					beforeSend: function(){
						$(td).html('<i class="fa fa-spin fa-spinner"></i>');
					},
					success: function(r){
						if (window.CuadreLock && window.CuadreLock.handleAjaxError(r)) {
							location.reload();
							return;
						}
						var total_abono = parseFloat(Number(abono).toFixed(2)) + parseFloat(Number(last_pago).toFixed(2));
						$(td).text(Number(r['last_pay']).toFixed(2));
						$(td).attr('data-last-payment',Number(r['last_pay']).toFixed(2));
						$(td_saldo).text(Number(r['saldo_pendiente']).toFixed(2));
						total_pagos();
						clearUnpaid(id_card);
						if (r && r.renewal_available == 1 && window.openRenovacionModal) {
							window.openRenovacionModal(r);
						}
					},
					error: function(xhr, status, error){
						console.log(xhr.responseText);
					},
				});
			}
		});
	}
	function to_mora(){
		$('[id="mora"]').click(function(){
			var id = $(this).closest('tr').attr('data-id');
			var tr = $(this).closest('tr');
			var td = $(this).closest('td');
			var status = $(this).attr('data-status');
			var val = parseFloat($(tr).find('#saldo').attr('data-val'));
			console.log(val);
			if(status == '1'){status=0;}else{status=1;}
			var datos = {id_card: id, status: status};
			$.ajax({
				url: base_url+'ajax/card_to_mora',
				type: 'POST',
				dataType: 'json',
				data: datos,
				beforeSend: function(){
			
				},
				success: function(r){
					if(status == 0){
						total_saldo = parseFloat(total_saldo)+parseFloat(val);
						$(tr).find('#color').attr('class','bg-green-jungle text-center');
					}else {
						total_saldo = parseFloat(total_saldo)-parseFloat(val);
						$(tr).find('#color').attr('class','bg-dark bg-font-dark text-center');
					}
					$('#total_saldos').text(Number(total_saldo).toFixed(2));
					console.log(r);
				},
				error: function(xhr, status, error){
					console.log(xhr.responseText);
				},
			});
		});
	}
	function delete_tarjeta(){
		$('[id="dele"]').click(function(event) {
			var tr = $(this).closest('tr');
			var id = $(tr).attr('data-id');
			var datos = {id: id};
			$.ajax({
				url: base_url+'ajax/delete_card',
				type: 'POST',
				data: datos,
				beforeSend: function(){
			
				},
				success: function(r){
					$(tr).remove();
				    console.log(r);
				},
				error: function(xhr, status, error){
				    console.log(xhr.responseText);
				},
			});
		});
	}
	function total_pagos(){
		var total = 0;
		$('td[id="td_abono"]').each(function(i,el){
			var monto = parseFloat($(el).attr('data-last-payment'));
			total = parseFloat(total) + parseFloat(monto);
		});
		console.log(total);
		$('#total_pagos').text(Number(total).toFixed(2))
	}
	function order_tr(){
		var n = 1;
		var array = [];
		$.each($('tr[id="tarjeta"]'),function(index,el){
			var id = $(this).attr('data-id');
			$(this).attr('data-pos',n);
			array.push({'id':id,'pos':n});
			n++;
		});
		var datos = {pos: array};
		$.ajax({
			url: base_url+'ajax/order_tr',
			type: 'POST',
			data: datos,
			beforeSend: function(){
		
			},
			success: function(r){
				console.log(r);
			},
			error: function(xhr, status, error){
				console.log(xhr.responseText);
			},
		});
		console.log(array);
	}
	function add_tr(a,b,c,d,e,f,val){
		var tr = table_cards.row.add([
			a,
			b,
			c,
			d,
			e+'.00',
			f
		]).draw().node();
		$(tr).find('td').eq(0).addClass('bg-green-jungle').attr({'id':"tarjeta", 'data-id':0, 'data-pos':"0"});
		$(tr).find('td').eq(1).addClass('text-center').attr('id',"color").css('width','15px');
		$(tr).find('td').eq(2).addClass('bg-grey-cararra').addClass('bold').addClass('bg-font-grey-cararrai');
		$(tr).find('td').eq(3).addClass('text-center').attr({'id':"td_abono",'data-last-payment':0, 'data-max':val});
		$(tr).find('td').eq(4).addClass('text-center').attr({'id':"saldo", 'data-val':val});
		$(tr).find('td').eq(5).addClass('text-center');
	}
	const showCardPositionInfoModal = () => {
		$('[id="btnInfoCard"]').on('click',function () { 
			const lat = $(this).attr('data-lat');
			const lng = $(this).attr('data-lng');
			$('#myModalUserCard').modal('show');
			const position = { lng: Number(lng), lat: Number(lat)};
			const map = new google.maps.Map(document.getElementById("map"), {
				zoom: 15,
				center: position,
			});
			new google.maps.Marker({
				position: position,
				map,
				title: "Hello World!",
			});
		 })
	}

	const clearUnpaid = (idCard) => {
		const data = {idCard}
		$.ajax({
			url: base_url+'api/cards/clearUnpaidForCard',
			type: 'POST',
			dataType: 'json',
			data,
			success: function(r) {
				console.log('Response ajax',r)
			},
			error: function(xhr, status, msg) {
				console.log('Error',xhr.responseText)
			}
		});
	}

