(function ($, window) {
  'use strict';

  var charts = { clientes_dia: null, prestamos_semana: null };

  function chartDomId(tipo) {
    return tipo === 'prestamos_semana' ? 'chart_meta_prestamos' : 'chart_meta_clientes';
  }

  function kpiDomId(tipo) {
    return tipo === 'prestamos_semana' ? 'kpi_meta_prestamos' : 'kpi_meta_clientes';
  }

  function emptyDomId(tipo) {
    return tipo === 'prestamos_semana' ? 'empty_meta_prestamos' : 'empty_meta_clientes';
  }

  function titleDomId(tipo) {
    return tipo === 'prestamos_semana' ? 'title_meta_prestamos' : 'title_meta_clientes';
  }

  function unitLabel(tipo) {
    return tipo === 'prestamos_semana' ? 'USD' : 'N';
  }

  function formatValor(tipo, val) {
    var n = Number(val) || 0;
    return tipo === 'prestamos_semana' ? n.toFixed(2) : String(Math.round(n * 100) / 100);
  }

  function selectedUserId() {
    if (window.metasProgresoConfig && metasProgresoConfig.isVentor) {
      return metasProgresoConfig.fixedUserId || 0;
    }
    return parseInt($('#meta_user').val(), 10) || 0;
  }

  function destroyChart(tipo) {
    if (charts[tipo]) {
      try { charts[tipo].destroy(); } catch (e) { /* ignore */ }
      charts[tipo] = null;
    }
  }

  /** Highcharts v4.x (Metronic): use new Highcharts.Chart, not Highcharts.chart (v5+). */
  function createColumnChart(tipo, options) {
    var $chart = $('#' + chartDomId(tipo));
    if (typeof Highcharts === 'undefined' || typeof Highcharts.Chart !== 'function') {
      $chart.html('<p class="text-muted">Highcharts no disponible.</p>');
      return;
    }
    destroyChart(tipo);
    options = options || {};
    options.chart = $.extend({}, options.chart || {}, {
      renderTo: chartDomId(tipo),
      type: (options.chart && options.chart.type) || 'column'
    });
    try {
      charts[tipo] = new Highcharts.Chart(options);
    } catch (e) {
      $chart.html('<p class="text-muted">No se pudo dibujar el grafico.</p>');
      charts[tipo] = null;
    }
  }

  function renderLevelChart(goal) {
    var tipo = goal.tipo;
    var $chart = $('#' + chartDomId(tipo));
    var $empty = $('#' + emptyDomId(tipo));
    var $kpi = $('#' + kpiDomId(tipo));
    var $title = $('#' + titleDomId(tipo));
    if ($title.length && goal.nombre) {
      $title.text(goal.nombre);
    }

    var current = goal.current;
    var niveles = goal.niveles || [];
    var unit = unitLabel(tipo);

    if (selectedUserId() > 0) {
      if (!current) {
        $kpi.text('Sin progreso registrado');
        $empty.show();
        $chart.hide();
        destroyChart(tipo);
        return;
      }
      $kpi.text(
        'Valor: ' + formatValor(tipo, current.valor_alcanzado) + ' ' + unit +
        ' · Puntos: ' + current.puntos +
        ' · Periodo: ' + current.periodo_key
      );
      $empty.hide();
      $chart.show();

      var cats = [];
      var data = [];
      var valor = Number(current.valor_alcanzado) || 0;
      niveles.forEach(function (n) {
        var umbral = Number(n.umbral) || 0;
        cats.push('≥' + formatValor(tipo, umbral));
        data.push(valor >= umbral ? (Number(n.puntos) || 0) : 0);
      });

      if (!cats.length) {
        destroyChart(tipo);
        $empty.text('Esta meta no tiene niveles configurados.').show();
        $chart.hide();
        return;
      }

      createColumnChart(tipo, {
        chart: { type: 'column' },
        title: { text: null },
        subtitle: { text: 'Niveles alcanzados (barra = puntos del nivel)' },
        xAxis: { categories: cats, title: { text: 'Umbral (' + unit + ')' } },
        yAxis: { min: 0, allowDecimals: false, title: { text: 'Puntos' } },
        legend: { enabled: false },
        tooltip: {
          formatter: function () {
            return '<b>' + this.x + '</b><br/>Puntos: ' + this.y +
              '<br/>Valor actual: ' + formatValor(tipo, valor) + ' ' + unit;
          }
        },
        series: [{ name: 'Puntos', data: data, color: '#3598dc' }],
        credits: { enabled: false }
      });
      return;
    }

    // Todos: compare latest valor per user
    var history = goal.history || [];
    if (!history.length) {
      $kpi.text('Sin datos de funcionarios');
      $empty.show().text('Aun no hay progreso registrado.');
      $chart.hide();
      destroyChart(tipo);
      return;
    }
    $kpi.text('Ultimo periodo por funcionario');
    $empty.hide();
    $chart.show();
    var catsU = [];
    var vals = [];
    history.forEach(function (h) {
      catsU.push(h.user || ('#' + h.id_user));
      vals.push(Number(h.valor_alcanzado) || 0);
    });
    createColumnChart(tipo, {
      chart: { type: 'column' },
      title: { text: null },
      xAxis: { categories: catsU, labels: { rotation: -35 } },
      yAxis: { min: 0, title: { text: 'Valor (' + unit + ')' } },
      legend: { enabled: false },
      tooltip: {
        formatter: function () {
          var h = history[this.point.index] || {};
          return '<b>' + this.x + '</b><br/>Valor: ' + formatValor(tipo, this.y) + ' ' + unit +
            '<br/>Puntos: ' + (h.puntos || 0) + '<br/>Periodo: ' + (h.periodo_key || '');
        }
      },
      series: [{ name: 'Valor', data: vals, color: '#3598dc' }],
      credits: { enabled: false }
    });
  }

  function renderTable(goals) {
    var $tb = $('#table_progreso tbody').empty();
    var rows = [];
    (goals || []).forEach(function (g) {
      (g.history || []).forEach(function (h) {
        rows.push({
          periodo_key: h.periodo_key,
          meta: g.nombre || g.tipo,
          tipo: g.tipo,
          user: h.user,
          valor: h.valor_alcanzado,
          puntos: h.puntos
        });
      });
    });
    rows.sort(function (a, b) {
      if (a.periodo_key === b.periodo_key) {
        return String(a.meta).localeCompare(String(b.meta));
      }
      return String(b.periodo_key).localeCompare(String(a.periodo_key));
    });
    if (!rows.length) {
      $tb.append('<tr><td colspan="5" class="text-muted text-center">Sin historial para mostrar.</td></tr>');
      return;
    }
    rows.forEach(function (r) {
      $tb.append(
        '<tr><td>' + r.periodo_key + '</td><td>' + r.meta + '</td><td>' + r.user + '</td>' +
        '<td class="text-right">' + formatValor(r.tipo, r.valor) + '</td>' +
        '<td class="text-right">' + r.puntos + '</td></tr>'
      );
    });
  }

  function load() {
    var idUser = selectedUserId();
    $.post(base_url + 'ajax/metas_progreso_data', { id_user: idUser }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) { res = {}; }
      if (!res || !res.ok) return;
      var goals = res.goals || [];
      ['clientes_dia', 'prestamos_semana'].forEach(function (tipo) {
        var goal = null;
        goals.forEach(function (g) { if (g.tipo === tipo) goal = g; });
        if (!goal) {
          goal = { tipo: tipo, nombre: tipo, niveles: [], current: null, history: [] };
        }
        try {
          renderLevelChart(goal);
        } catch (err) {
          /* keep other panels + historial rendering */
        }
      });
      renderTable(goals);
    });
  }

  $(function () {
    if (!(window.metasProgresoConfig && metasProgresoConfig.isVentor)) {
      $('#meta_user').on('change', load);
    }
    load();
  });
})(jQuery, window);
