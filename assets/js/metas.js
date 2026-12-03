(function ($, window) {
  'use strict';

  function rowHtml(umbral, puntos) {
    return '<tr>' +
      '<td><input type="number" class="form-control nivel-umbral" value="' + (umbral || 0) + '"></td>' +
      '<td><input type="number" class="form-control nivel-puntos" value="' + (puntos || 0) + '"></td>' +
      '<td><button type="button" class="btn btn-xs btn-danger btn-remove-nivel">Quitar</button></td>' +
      '</tr>';
  }

  $(function () {
    $(document).on('click', '.btn-add-nivel', function () {
      $(this).closest('.meta-card').find('.meta-niveles tbody').append(rowHtml(0, 0));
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
