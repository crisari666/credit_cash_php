(function (window, $) {
  'use strict';

  var renewFotos = { documento: null, casa: null, trabajo: null };
  var renewFotosFlags = { documento: 0, casa: 0, trabajo: 0 };

  function docsReady() {
    var ok = true;
    ['documento', 'casa', 'trabajo'].forEach(function (tipo) {
      if (!renewFotosFlags[tipo] && !renewFotos[tipo]) {
        ok = false;
      }
    });
    return ok;
  }

  function updateRenewUi() {
    var missing = false;
    ['documento', 'casa', 'trabajo'].forEach(function (tipo) {
      var hasFile = !!renewFotosFlags[tipo];
      var hasUpload = !!renewFotos[tipo];
      $('.js-renovar-ok[data-tipo="' + tipo + '"]').toggle(hasFile);
      $('.js-renovar-req[data-tipo="' + tipo + '"]').toggle(!hasFile && !hasUpload);
      if (!hasFile && !hasUpload) {
        missing = true;
      }
    });
    $('#renovar_docs_section').toggle(missing);
    $('#btn_confirmar_renovacion').prop('disabled', missing);
  }

  function applyFotosPayload(fotos, fotosOk) {
    renewFotos = { documento: null, casa: null, trabajo: null };
    renewFotosFlags = { documento: 0, casa: 0, trabajo: 0 };
    $('.js-renovar-foto').val('');
    if (fotos) {
      renewFotosFlags = {
        documento: fotos.documento ? 1 : 0,
        casa: fotos.casa ? 1 : 0,
        trabajo: fotos.trabajo ? 1 : 0
      };
    }
    if (fotosOk) {
      renewFotosFlags = { documento: 1, casa: 1, trabajo: 1 };
    }
    updateRenewUi();
  }

  function loadClienteFotos(idCliente, done) {
    if (!idCliente || idCliente <= 0) {
      applyFotosPayload(null, false);
      if (done) done();
      return;
    }
    $.post(base_url + 'ajax/cliente_fotos', { id_cliente: idCliente }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) { res = {}; }
      applyFotosPayload(res.fotos || null, res.fotos_ok == 1);
      if (res.documento_id && !$('#renovar_documento').val()) {
        $('#renovar_documento').val(res.documento_id);
      }
      if (done) done();
    }).fail(function () {
      applyFotosPayload(null, false);
      if (done) done();
    });
  }

  function setClienteLocked(linked) {
    var $modal = $('#renovar_tarjeta_modal');
    var $fields = $('#renovar_nombre, #renovar_tel, #renovar_documento, #renovar_direccion, #renovar_ocupacion');
    $fields.prop('readonly', !!linked);
    $modal.toggleClass('renovar-cliente-locked', !!linked);
    if (linked) {
      $('#renovar_locked_nombre').text($('#renovar_nombre').val() || '—');
      $('#renovar_locked_tel').text($('#renovar_tel').val() || 'Sin telefono');
    }
  }

  window.openRenovacionModal = function (payload) {
    var card = payload.card || {};
    var idCliente = parseInt(payload.id_cliente, 10) || 0;
    var linked = idCliente > 0;
    $('#renovar_id_cliente').val(idCliente);
    $('#renovar_id_card_origen').val(payload.id_card || 0);
    $('#renovar_id_ventor').val(card.id_ventor || (typeof id_user !== 'undefined' ? id_user : '') || '');
    $('#renovar_nombre').val(card.nombre || '');
    $('#renovar_documento').val(payload.documento_id || '');
    $('#renovar_prestamo').val(card.prestamo || '');
    $('#renovar_total').val(card.total || '');
    $('#renovar_diario').val(card.pago_diario || '');
    $('#renovar_cuotas').val(card.n_cuotas || '');
    $('#renovar_tel').val(card.tel || '');
    $('#renovar_direccion').val(card.direccion || '');
    $('#renovar_ocupacion').val(card.ocupacion || '');
    setClienteLocked(linked);
    $('#btn_confirmar_renovacion').prop('disabled', true);

    if (payload.fotos || payload.fotos_ok) {
      applyFotosPayload(payload.fotos || null, payload.fotos_ok == 1);
      $('#renovar_tarjeta_modal').modal('show');
    } else {
      loadClienteFotos(idCliente, function () {
        // Refresh locked labels after documento hydrate
        if (linked) {
          setClienteLocked(true);
        }
        $('#renovar_tarjeta_modal').modal('show');
      });
    }
  };

  $(function () {
    $(document).on('change', '.js-renovar-foto', function () {
      var tipo = $(this).data('tipo');
      var file = this.files && this.files[0] ? this.files[0] : null;
      if (!file || !file.type || file.type.indexOf('image/') !== 0) {
        renewFotos[tipo] = null;
      } else {
        renewFotos[tipo] = file;
      }
      updateRenewUi();
    });

    $('#btn_confirmar_renovacion').on('click', function () {
      if (window.CuadreLock && !window.CuadreLock.guardAction()) return;
      if (!docsReady()) {
        alert('Adjunta Documento, Casa y Trabajo para renovar');
        $('#renovar_docs_section').show();
        return;
      }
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
      ['documento', 'casa', 'trabajo'].forEach(function (tipo) {
        if (renewFotos[tipo]) {
          fd.append('foto_' + tipo, renewFotos[tipo]);
        }
      });
      $.ajax({
        url: base_url + 'ajax/crear_tarjeta',
        method: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function (res) {
          try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
          if (window.CuadreLock && window.CuadreLock.handleAjaxError(res)) return;
          if (res && res.error === 'docs_requeridos') {
            alert(res.msg || 'Se requieren las fotos de Documento, Casa y Trabajo');
            $('#renovar_docs_section').show();
            return;
          }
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
