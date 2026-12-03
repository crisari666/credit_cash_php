(function ($, window) {
  'use strict';

  $(function () {
    $('#periodo_inicio,#periodo_fin').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });

    $('#btn_nuevo_periodo').on('click', function () {
      $('#periodo_id').val(0);
      $('#periodo_nombre').val('');
      $('#modal_periodo').modal('show');
    });

    $('#btn_save_periodo').on('click', function () {
      var datos = {
        id: $('#periodo_id').val(),
        nombre: $('#periodo_nombre').val(),
        fecha_inicio: $('#periodo_inicio').val(),
        fecha_fin: $('#periodo_fin').val(),
        status: $('#periodo_status').val()
      };
      if (!datos.nombre || !datos.fecha_inicio || !datos.fecha_fin) {
        alert('Completa nombre y fechas');
        return;
      }
      $.post(base_url + 'ajax/save_periodo', datos, function (res) {
        try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
        if (res && res.ok == 1) {
          window.location.reload();
        } else {
          alert('No se pudo guardar');
        }
      });
    });

    $(document).on('click', '.btn-delete-periodo', function () {
      if (!confirm('Eliminar este corte?')) return;
      var id = $(this).closest('tr').data('id');
      $.post(base_url + 'ajax/delete_periodo', { id: id }, function (res) {
        try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
        if (res && res.ok == 1) {
          window.location.reload();
        }
      });
    });
  });
})(jQuery, window);
