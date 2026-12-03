(function ($, window) {
  'use strict';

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

  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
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

  function nextNivelHint(tipo, valor, niveles, unit) {
    var i;
    var n;
    for (i = 0; i < niveles.length; i++) {
      n = niveles[i];
      if (valor < (Number(n.umbral) || 0)) {
        var need = (Number(n.umbral) || 0) - valor;
        return 'Siguiente: ' + formatValor(tipo, need) + ' ' + unit +
          ' para ≥' + formatValor(tipo, n.umbral) +
          ' (' + (Number(n.puntos) || 0) + ' pts)';
      }
    }
    return 'Meta maxima alcanzada';
  }

  function buildMilestoneHtml(tipo, valor, niveles) {
    var unit = unitLabel(tipo);
    var maxUmbral = 0;
    var sorted = niveles.slice().sort(function (a, b) {
      return (Number(a.umbral) || 0) - (Number(b.umbral) || 0);
    });
    sorted.forEach(function (n) {
      var u = Number(n.umbral) || 0;
      if (u > maxUmbral) { maxUmbral = u; }
    });
    if (maxUmbral <= 0) {
      maxUmbral = Math.max(valor, 1);
    }

    var prev = 0;
    var segs = '';
    var ticks = '';
    sorted.forEach(function (n, idx) {
      var umbral = Number(n.umbral) || 0;
      var pts = Number(n.puntos) || 0;
      var span = Math.max(umbral - prev, 0);
      var reached = valor >= umbral;
      var inBand = valor >= prev && (valor < umbral || (reached && idx === sorted.length - 1));
      var cls = 'meta-goal-seg';
      if (reached) { cls += ' is-reached'; }
      if (inBand) { cls += ' is-current'; }
      segs += '<div class="' + cls + '" style="flex:' + (span > 0 ? span : 1) + ' 1 0%"' +
        ' data-umbral="' + umbral + '" title="≥' + formatValor(tipo, umbral) + ' ' + unit + ' · ' + pts + ' pts">' +
        '<span class="meta-goal-umbral">≥' + escapeHtml(formatValor(tipo, umbral)) + '</span>' +
        '<span class="meta-goal-pts">' + pts + ' pts</span>' +
        '</div>';
      var tickPct = Math.min(100, (umbral / maxUmbral) * 100);
      ticks += '<span class="meta-progress-tick" style="left:' + tickPct + '%;"></span>';
      prev = umbral;
    });

    var fillPct = Math.min(100, Math.max(0, (valor / maxUmbral) * 100));
    var hint = nextNivelHint(tipo, valor, sorted, unit);

    return (
      '<div class="meta-milestone">' +
        '<p class="meta-milestone-hint">' + escapeHtml(hint) + '</p>' +
        '<span class="meta-track-label">Metas</span>' +
        '<div class="meta-goals-track" role="list" aria-label="Niveles de meta">' + segs + '</div>' +
        '<div class="meta-progress-wrap">' +
          '<span class="meta-track-label">Tu progreso</span>' +
          '<div class="meta-progress-track" role="progressbar"' +
            ' aria-valuemin="0" aria-valuemax="' + maxUmbral + '" aria-valuenow="' + valor + '"' +
            ' aria-label="Progreso ' + formatValor(tipo, valor) + ' de ' + formatValor(tipo, maxUmbral) + ' ' + unit + '">' +
            '<div class="meta-progress-fill" style="width:' + fillPct + '%;"></div>' +
            '<div class="meta-progress-ticks">' + ticks + '</div>' +
          '</div>' +
          '<p class="meta-progress-value">' +
            escapeHtml(formatValor(tipo, valor)) + ' / ' + escapeHtml(formatValor(tipo, maxUmbral)) + ' ' + unit +
            ' (' + Math.round(fillPct) + '%)' +
          '</p>' +
        '</div>' +
      '</div>'
    );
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
      $chart.empty().hide();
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
    $chart.show().html(buildMilestoneHtml(tipo, valor, niveles));
  }

  function renderTable(goals) {
    if (cfg().showHistory === false) { return; }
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

  function openMetasProgresoModal() {
    var $modal = $('#modal_metas_progreso');
    if (!$modal.length) {
      window.location.href = base_url + 'ventor/lista_tarjetas?metas=1';
      return;
    }
    function afterShow() {
      load();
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
