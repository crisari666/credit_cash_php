(function ($, window) {
  'use strict';

  var charts = { clientes_dia: null, prestamos_semana: null };

  function cfg() {
    return window.metasProgresoConfig || {};
  }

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
    if (cfg().isVentor || cfg().fixedUserId) {
      return parseInt(cfg().fixedUserId, 10) || 0;
    }
    var $sel = $('#meta_user');
    if ($sel.length && (!$sel.val() || $sel.val() === '0')) {
      var $first = $sel.find('option[value!="0"]').first();
      if ($first.length) {
        $sel.val($first.val());
      }
    }
    return parseInt($sel.val(), 10) || 0;
  }

  function destroyChart(tipo) {
    if (charts[tipo]) {
      try { charts[tipo].destroy(); } catch (e) { /* ignore */ }
      charts[tipo] = null;
    }
  }

  function destroyAllCharts() {
    destroyChart('clientes_dia');
    destroyChart('prestamos_semana');
  }

  /** Highcharts v4.x (Metronic): use new Highcharts.Chart, not Highcharts.chart (v5+). */
  function createColumnChart(tipo, options) {
    var $chart = $('#' + chartDomId(tipo));
    if (!$chart.length) { return; }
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
    if (!$chart.length) { return; }

    if ($title.length && goal.nombre) {
      $title.text(goal.nombre);
    }

    var current = goal.current;
    var niveles = goal.niveles || [];
    var unit = unitLabel(tipo);
    var valor = current ? (Number(current.valor_alcanzado) || 0) : 0;
    var puntos = current ? (current.puntos || 0) : 0;
    var periodo = current ? current.periodo_key : '—';

    if (!niveles.length) {
      destroyChart(tipo);
      if (current) {
        $kpi.text(
          'Valor: ' + formatValor(tipo, valor) + ' ' + unit +
          ' · Puntos: ' + puntos +
          ' · Periodo: ' + periodo
        );
      } else {
        $kpi.text('Sin progreso registrado');
      }
      $empty.text('Esta meta no tiene niveles configurados.').show();
      $chart.hide();
      return;
    }

    if (current) {
      $kpi.text(
        'Valor: ' + formatValor(tipo, valor) + ' ' + unit +
        ' · Puntos: ' + puntos +
        ' · Periodo: ' + periodo
      );
    } else {
      $kpi.text('Sin progreso registrado · Meta configurada');
    }

    $empty.hide();
    $chart.show();

    var cats = [];
    var metaVals = [];
    var progVals = [];
    niveles.forEach(function (n) {
      var umbral = Number(n.umbral) || 0;
      cats.push('≥' + formatValor(tipo, umbral));
      metaVals.push(umbral);
      progVals.push(valor);
    });

    createColumnChart(tipo, {
      chart: { type: 'column' },
      title: { text: null },
      subtitle: { text: 'Meta (umbral) vs progreso actual (' + unit + ')' },
      xAxis: { categories: cats, title: { text: 'Nivel (' + unit + ')' } },
      yAxis: {
        min: 0,
        allowDecimals: tipo === 'prestamos_semana',
        title: { text: 'Valor (' + unit + ')' }
      },
      legend: { enabled: true },
      tooltip: {
        shared: true,
        formatter: function () {
          var s = '<b>' + this.x + '</b>';
          $.each(this.points || [], function () {
            s += '<br/>' + this.series.name + ': ' + formatValor(tipo, this.y) + ' ' + unit;
          });
          s += '<br/>Puntos: ' + puntos;
          return s;
        }
      },
      series: [
        { name: 'Meta', data: metaVals, color: '#95A5A6' },
        { name: 'Progreso', data: progVals, color: '#3598dc' }
      ],
      credits: { enabled: false }
    });
  }

  function renderTable(goals) {
    var $tb = $('#table_progreso tbody');
    if (!$tb.length) { return; }
    $tb.empty();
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

  function applyGoals(goals) {
    ['clientes_dia', 'prestamos_semana'].forEach(function (tipo) {
      var goal = null;
      (goals || []).forEach(function (g) { if (g.tipo === tipo) goal = g; });
      if (!goal) {
        goal = { tipo: tipo, nombre: tipo, niveles: [], current: null, history: [] };
      }
      try {
        renderLevelChart(goal);
      } catch (err) { /* keep other panels */ }
    });
    renderTable(goals);
  }

  function load(done) {
    var idUser = selectedUserId();
    if (idUser <= 0) {
      if (typeof done === 'function') { done(false); }
      return;
    }
    $.post(base_url + 'ajax/metas_progreso_data', { id_user: idUser }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) { res = {}; }
      if (!res || !res.ok) {
        if (typeof done === 'function') { done(false); }
        return;
      }
      applyGoals(res.goals || []);
      if (typeof done === 'function') { done(true); }
    }).fail(function () {
      if (typeof done === 'function') { done(false); }
    });
  }

  function reflowCharts() {
    setTimeout(function () {
      if (charts.clientes_dia) { try { charts.clientes_dia.reflow(); } catch (e) {} }
      if (charts.prestamos_semana) { try { charts.prestamos_semana.reflow(); } catch (e) {} }
    }, 50);
  }

  function openMetasProgresoModal() {
    var $modal = $('#modal_metas_progreso');
    if (!$modal.length) {
      window.location.href = base_url + 'ventor/lista_tarjetas?metas=1';
      return;
    }
    function afterShow() {
      load(function () { reflowCharts(); });
    }
    if ($modal.hasClass('in') || $modal.hasClass('show')) {
      afterShow();
      return;
    }
    $modal.one('shown.bs.modal', afterShow);
    $modal.modal('show');
  }

  window.openMetasProgresoModal = openMetasProgresoModal;

  $(function () {
    var c = cfg();

    if (!c.isVentor && !c.modalMode) {
      $('#meta_user').on('change', function () { load(); });
      load();
    }

    if (c.modalMode || $('#modal_metas_progreso').length) {
      $(document).on('click', '.js-open-metas', function (e) {
        e.preventDefault();
        openMetasProgresoModal();
      });
      $('#modal_metas_progreso').on('hidden.bs.modal', function () {
        destroyAllCharts();
      });
      if (c.autoOpen) {
        openMetasProgresoModal();
        if (window.history && window.history.replaceState) {
          try {
            var u = new URL(window.location.href);
            u.searchParams.delete('metas');
            window.history.replaceState({}, '', u.pathname + u.search);
          } catch (err) { /* ignore */ }
        }
      }
    }
  });
})(jQuery, window);
