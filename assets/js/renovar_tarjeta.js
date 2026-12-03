(function (window, $) {
  'use strict';

  window.openRenovacionModal = function (payload) {
    var card = payload.card || {};
    $('#renovar_id_cliente').val(payload.id_cliente || 0);
    $('#renovar_id_card_origen').val(payload.id_card || 0);
    $('#renovar_id_ventor').val(card.id_ventor || id_user || '');
    $('#renovar_nombre').val(card.nombre || '');
    $('#renovar_documento').val(payload.documento_id || '');
    $('#renovar_prestamo').val(card.prestamo || '');
    $('#renovar_total').val(card.total || '');
    $('#renovar_diario').val(card.pago_diario || '');
    $('#renovar_cuotas').val(card.n_cuotas || '');
    $('#renovar_tel').val(card.tel || '');
    $('#renovar_direccion').val(card.direccion || '');
    $('#renovar_ocupacion').val(card.ocupacion || '');
    $('#renovar_tarjeta_modal').modal('show');
  };

  $(function () {
    $('#btn_confirmar_renovacion').on('click', function () {
      if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
      var fd = new FormData();
      fd.append('fecha', (typeof hoy !== 'undefined' ? hoy : new Date().toISOString().slice(0, 10)));
      fd.append('name', $('#renovar_nombre').val());
      fd.append('direccion', $('#renovar_direccion').val());
      fd.append('tel', $('#renovar_tel').val());
      fd.append('ocupacion', $('#renovar_ocupacion').val());
      fd.append('documento_id', $('#renovar_documento').val());
      fd.append('prestamo', $('#renovar_prestamo').val());
      fd.append('total', $('#renovar_total').val());
      fd.append('diario', $('#renovar_diario').val());
      fd.append('n_cuotas', $('#renovar_cuotas').val());
      fd.append('id_ventor', $('#renovar_id_ventor').val());
      fd.append('id_cliente', $('#renovar_id_cliente').val());
      fd.append('id_card_origen', $('#renovar_id_card_origen').val());
      fd.append('lat', 'null');
      fd.append('lng', 'null');
      fd.append('location_link', '');
      $.ajax({
        url: base_url + 'ajax/crear_tarjeta',
        method: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function (res) {
          try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
          if (window.CuadreLock && window.CuadreLock.handleAjaxError(res)) return;
          if (res && (res.response == 1 || res.ok == 1)) {
            $('#renovar_tarjeta_modal').modal('hide');
            alert('Nuevo credito creado');
            window.location.reload();
          } else {
            alert('No se pudo renovar el credito');
          }
        }
      });
    });
  });
})(window, jQuery);
