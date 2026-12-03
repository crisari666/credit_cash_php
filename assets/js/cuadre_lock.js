(function (window, $) {
  'use strict';

  window.cuadre_cerrado = parseInt(window.cuadre_cerrado || 0, 10) === 1 ? 1 : 0;

  function isClosedPayload(data) {
    if (!data) return false;
    if (typeof data === 'string') {
      try { data = JSON.parse(data); } catch (e) { return false; }
    }
    return data && data.error === 'cuadre_cerrado';
  }

  window.CuadreLock = {
    isClosed: function () {
      return parseInt(window.cuadre_cerrado || 0, 10) === 1;
    },
    applyUi: function () {
      if (!this.isClosed()) return;
      $('.js-cuadre-lock-disable').prop('disabled', true).addClass('disabled');
      $('.js-cuadre-lock-hide').hide();
      $('body').addClass('cuadre-cerrado');
    },
    guardAction: function (fn) {
      if (this.isClosed()) {
        alert('Cuadre cerrado: no se permiten movimientos.');
        return false;
      }
      if (typeof fn === 'function') fn();
      return true;
    },
    handleAjaxError: function (data) {
      if (isClosedPayload(data)) {
        window.cuadre_cerrado = 1;
        this.applyUi();
        alert((data && data.msg) || 'Cuadre cerrado: no se permiten movimientos.');
        return true;
      }
      return false;
    }
  };

  $(function () {
    window.CuadreLock.applyUi();
  });
})(window, jQuery);
