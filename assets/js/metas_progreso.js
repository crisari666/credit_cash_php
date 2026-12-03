(function ($, window) {
  'use strict';

  function valorUnitLabel() {
    return $('#meta_tipo').val() === 'prestamos_semana' ? 'Valor (USD)' : 'Valor (N)';
  }

  function syncValorHeader() {
    $('#th_valor_meta').text(valorUnitLabel());
  }

  function renderChart(series) {
    var cats = [];
    var pts = [];
    var vals = [];
    var valorLabel = valorUnitLabel();
    (series || []).forEach(function (s) {
      cats.push((s.user || '') + ' ' + (s.key || ''));
      pts.push(s.puntos || 0);
      vals.push(s.valor || 0);
    });
    if (typeof Highcharts === 'undefined') {
      $('#chart_metas').html('<p class="text-muted">Highcharts no disponible. Tabla abajo.</p>');
      return;
    }
    Highcharts.chart('chart_metas', {
      chart: { type: 'column' },
      title: { text: 'Progreso de metas' },
      xAxis: { categories: cats, labels: { rotation: -45 } },
      yAxis: [{ title: { text: 'Puntos' } }, { title: { text: valorLabel }, opposite: true }],
      series: [
        { name: 'Puntos', data: pts },
        { name: valorLabel, data: vals, yAxis: 1, type: 'spline' }
      ],
      credits: { enabled: false }
    });
  }

  function load() {
    syncValorHeader();
    $.post(base_url + 'ajax/metas_progreso_data', {
      tipo: $('#meta_tipo').val(),
      id_user: $('#meta_user').val()
    }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
      var $tb = $('#table_progreso tbody').empty();
      if (!res || !res.ok) return;
      renderChart(res.series || []);
      (res.rows || []).forEach(function (r) {
        $tb.append(
          '<tr><td>' + r.periodo_key + '</td><td>' + r.user + '</td>' +
          '<td class="text-right">' + Number(r.valor_alcanzado).toFixed(2) + '</td>' +
          '<td class="text-right">' + r.puntos + '</td></tr>'
        );
      });
    });
  }

  $(function () {
    $('#btn_load_progreso').on('click', load);
    $('#meta_tipo').on('change', load);
    load();
  });
})(jQuery, window);
