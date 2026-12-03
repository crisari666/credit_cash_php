(function ($, window, document) {
  'use strict';

  var $toggle;
  var $drawer;
  var $scrim;
  var $appbar;
  var lastFocus = null;

  function isOpen() {
    return $drawer && $drawer.hasClass('is-open');
  }

  function setOpen(open) {
    if (!$drawer || !$drawer.length) { return; }
    open = !!open;
    $drawer.toggleClass('is-open', open);
    $scrim.toggleClass('is-open', open);
    if ($scrim.length) {
      if (open) {
        $scrim.prop('hidden', false);
      } else {
        $scrim.prop('hidden', true);
      }
    }
    if ($appbar.length) {
      $appbar.toggleClass('is-open', open);
    }
    if ($toggle.length) {
      $toggle.attr('aria-expanded', open ? 'true' : 'false');
      $toggle.attr('aria-label', open ? 'Cerrar menu' : 'Abrir menu');
    }
    $drawer.attr('aria-hidden', open ? 'false' : 'true');
    $('body').toggleClass('cc-drawer-open', open);

    if (open) {
      lastFocus = document.activeElement;
      var $first = $drawer.find('a, button').filter(':visible').first();
      if ($first.length) {
        setTimeout(function () { $first.trigger('focus'); }, 50);
      }
    } else if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
      lastFocus = null;
    }
  }

  function toggle() {
    setOpen(!isOpen());
  }

  $(function () {
    $toggle = $('#cc_drawer_toggle');
    $drawer = $('#cc_drawer');
    $scrim = $('#cc_drawer_scrim');
    $appbar = $('.cc-appbar');
    if (!$drawer.length || !$toggle.length) { return; }

    $toggle.on('click', function (e) {
      e.preventDefault();
      toggle();
    });

    $('#cc_drawer_close').on('click', function (e) {
      e.preventDefault();
      setOpen(false);
    });

    $scrim.on('click', function () {
      setOpen(false);
    });

    $drawer.on('click', 'a', function () {
      // Close after navigation / modal trigger
      setOpen(false);
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && isOpen()) {
        setOpen(false);
      }
    });
  });
})(jQuery, window, document);
