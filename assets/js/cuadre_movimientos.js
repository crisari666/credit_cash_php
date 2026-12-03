(function (window, $) {
  'use strict';

  function tipoLabel(t) {
    if (t === 'prestamo') return 'Prestamo';
    if (t === 'abono') return 'Abono';
    if (t === 'gasto') return 'Gasto';
    return t;
  }

  function loadMovimientos() {
    var fecha = $('#fecha').val() || hoy;
    $('#movimientos_dia_fecha_label').text('Funcionario #' + id_ventor + ' — ' + fecha);
    $.post(base_url + 'ajax/movimientos_dia', { id_user: id_ventor, fecha: fecha }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
      var $tb = $('#movimientos_dia_table tbody').empty();
      if (!res || !res.ok || !res.items || !res.items.length) {
        $('#movimientos_dia_empty').show();
        return;
      }
      $('#movimientos_dia_empty').hide();
      res.items.forEach(function (it) {
        var hora = (it.fecha || '').split(' ')[1] || it.fecha;
        $tb.append(
          '<tr>' +
            '<td>' + hora + '</td>' +
            '<td>' + tipoLabel(it.tipo) + '</td>' +
            '<td>' + (it.label || '') + (it.detalle ? '<br><small class="text-muted">' + it.detalle + '</small>' : '') + '</td>' +
            '<td class="text-right">' + $.number(it.monto || 0, 2) + '</td>' +
          '</tr>'
        );
      });
    });
  }

  $(function () {
    $('#btn_historial_dia').on('click', function () {
      loadMovimientos();
      $('#movimientos_dia_modal').modal('show');
    });
  });
})(window, jQuery);
