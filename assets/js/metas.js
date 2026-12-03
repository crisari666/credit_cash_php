(function ($, window) {
  'use strict';

  function rowHtml(umbral, puntos, step) {
    step = step || '0.01';
    return '<tr>' +
      '<td><input type="number" class="form-control nivel-umbral" min="0" step="' + step + '" value="' + (umbral || 0) + '"></td>' +
      '<td><input type="number" class="form-control nivel-puntos" min="0" step="1" value="' + (puntos || 0) + '"></td>' +
      '<td><button type="button" class="btn btn-xs btn-danger btn-remove-nivel">Quitar</button></td>' +
      '</tr>';
  }

  $(function () {
    $(document).on('click', '.btn-add-nivel', function () {
      var $card = $(this).closest('.meta-card');
      var step = $card.data('tipo') === 'clientes_dia' ? '1' : '0.01';
      $card.find('.meta-niveles tbody').append(rowHtml(0, 0, step));
    });

    $(document).on('click', '.btn-remove-nivel', function () {
      var $tb = $(this).closest('tbody');
      if ($tb.find('tr').length <= 1) return;
      $(this).closest('tr').remove();
    });

    $(document).on('click', '.btn-save-meta', function () {
      var $card = $(this).closest('.meta-card');
      var niveles = [];
      $card.find('.meta-niveles tbody tr').each(function () {
        niveles.push({
          umbral: parseFloat($(this).find('.nivel-umbral').val()) || 0,
          puntos: parseInt($(this).find('.nivel-puntos').val(), 10) || 0
        });
      });
      $.post(base_url + 'ajax/save_metas', {
        tipo: $card.data('tipo'),
        nombre: $card.find('.meta-nombre').val(),
        niveles: JSON.stringify(niveles)
      }, function (res) {
        try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
        if (res && res.ok == 1) {
          alert('Meta guardada');
        } else {
          alert('No se pudo guardar');
        }
      });
    });
  });
})(jQuery, window);
