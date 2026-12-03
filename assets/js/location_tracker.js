(function (window, $) {
  'use strict';

  var PING_MS = 3 * 60 * 1000;
  var watchId = null;
  var intervalId = null;
  var lastCoords = null;

  function showModal(msg) {
    var $m = $('#location_required_modal');
    if (!$m.length) return;
    if (msg) $('#location_required_status').text(msg);
    $m.modal({ backdrop: 'static', keyboard: false });
  }

  function hideModal() {
    $('#location_required_modal').modal('hide');
  }

  function ping(coords) {
    if (!coords) return;
    $.post(base_url + 'ajax/ping_location', {
      lat: coords.latitude,
      lng: coords.longitude,
      accuracy: coords.accuracy || null
    });
  }

  function onSuccess(pos) {
    lastCoords = pos.coords;
    hideModal();
    $('#location_required_status').text('Ubicacion activa');
    ping(lastCoords);
  }

  function onError(err) {
    var msg = 'Activa la ubicacion para continuar.';
    if (err && err.code === 1) msg = 'Permiso de ubicacion denegado. Activalo en el navegador.';
    showModal(msg);
  }

  function startWatch() {
    if (!navigator.geolocation) {
      showModal('Este dispositivo no soporta geolocalizacion.');
      return;
    }
    showModal('Solicitando ubicacion...');
    watchId = navigator.geolocation.watchPosition(onSuccess, onError, {
      enableHighAccuracy: true,
      maximumAge: 60000,
      timeout: 20000
    });
    intervalId = setInterval(function () {
      if (lastCoords) ping(lastCoords);
    }, PING_MS);
  }

  function init() {
    if (typeof level === 'undefined' || level !== 'ventor') return;
    $.post(base_url + 'ajax/location_status', {}, function (res) {
      try { if (typeof res === 'string') res = JSON.parse(res); } catch (e) { return; }
      if (!res || !res.required) return;
      startWatch();
    });
  }

  $(init);
})(window, jQuery);
