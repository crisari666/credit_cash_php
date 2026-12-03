(function ($, window) {
  'use strict';

  $(function () {
    $(document).off('change.adminVentor', '#admin_ventor_select').on('change.adminVentor', '#admin_ventor_select', function () {
      var $el = $(this);
      var action = $el.data('action');
      var id = parseInt($el.val(), 10) || 0;
      if (!action || !id || typeof base_url === 'undefined') {
        return;
      }
      window.location = base_url + 'admin/' + action + '/' + id;
    });
  });
})(jQuery, window);
