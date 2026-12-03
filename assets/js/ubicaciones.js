(function ($, window) {
  'use strict';

  var map = null;
  var markers = [];

  function clearMarkers() {
    markers.forEach(function (m) { if (m.remove) m.remove(); });
    markers = [];
    if (map && map.getLayer && map.getLayer('route')) {
      try { map.removeLayer('route'); } catch (e) {}
    }
    if (map && map.getSource && map.getSource('route')) {
      try { map.removeSource('route'); } catch (e) {}
    }
  }

  function setEmpty(show) {
    $('#map_ubicaciones_empty').toggle(!!show);
  }

  function ensureMap(center) {
    if (map) return;
    if (!mapbox_token) {
      $('#map_ubicaciones').html('<div class="alert alert-warning" style="margin:20px;">Configura $ENV_MAPBOX_TOKEN en env.php</div>');
      return;
    }
    mapboxgl.accessToken = mapbox_token;
    map = new mapboxgl.Map({
      container: 'map_ubicaciones',
      style: 'mapbox://styles/mapbox/streets-v12',
      center: center || [-74.08, 4.65],
      zoom: 12
    });
    map.addControl(new mapboxgl.NavigationControl());
  }

  function load() {
    var fecha = $('#ubicaciones_fecha').val() || hoy;
    $.post(base_url + 'ajax/ubicaciones_historial', { id_user: id_ventor, fecha: fecha }, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) {}
      if (!res || !res.ok) return;
      var points = res.points || [];
      if (!points.length) {
        ensureMap();
        clearMarkers();
        setEmpty(true);
        $('#ubicaciones_count').text('0 puntos registrados. Cambia la fecha o el funcionario.');
        return;
      }
      setEmpty(false);
      var last = points[points.length - 1];
      var lastAt = last && last.created_at ? last.created_at : '';
      $('#ubicaciones_count').text(
        points.length + ' puntos registrados' + (lastAt ? ' · ultima ' + lastAt : '')
      );
      var first = [parseFloat(points[0].lng), parseFloat(points[0].lat)];
      ensureMap(first);
      if (!map) return;
      clearMarkers();
      var bounds = new mapboxgl.LngLatBounds(first, first);
      var coords = [];
      points.forEach(function (p, i) {
        var lng = parseFloat(p.lng);
        var lat = parseFloat(p.lat);
        var ll = [lng, lat];
        coords.push(ll);
        bounds.extend(ll);
        var el = document.createElement('div');
        el.style.width = '10px';
        el.style.height = '10px';
        el.style.borderRadius = '50%';
        el.style.background = i === 0 ? '#2ecc71' : (i === points.length - 1 ? '#e74c3c' : '#3498db');
        el.style.border = '2px solid #fff';
        var m = new mapboxgl.Marker(el).setLngLat(ll)
          .setPopup(new mapboxgl.Popup().setText(p.created_at))
          .addTo(map);
        markers.push(m);
      });
      function drawRoute() {
        if (coords.length < 2) return;
        if (map.getLayer('route')) map.removeLayer('route');
        if (map.getSource('route')) map.removeSource('route');
        map.addSource('route', {
          type: 'geojson',
          data: { type: 'Feature', geometry: { type: 'LineString', coordinates: coords } }
        });
        map.addLayer({
          id: 'route',
          type: 'line',
          source: 'route',
          paint: { 'line-color': '#1f6feb', 'line-width': 3 }
        });
      }
      if (map.isStyleLoaded()) {
        drawRoute();
      } else {
        map.once('load', drawRoute);
      }
      map.fitBounds(bounds, { padding: 40 });
    });
  }

  $(function () {
    $('#ubicaciones_fecha').datepicker({ autoclose: true, format: 'yyyy-mm-dd' });
    $('#btn_load_ubicaciones').on('click', load);
    load();
  });
})(jQuery, window);
