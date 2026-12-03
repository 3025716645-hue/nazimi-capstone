/* Nazimi · small progressive enhancement layer.
   The pages work without JavaScript; this file only improves the checkout
   (show the address field for delivery, live delivery fee) and the menu
   (add-to-order feedback). */

(function () {
  'use strict';

  function initCheckout() {
    var radios = document.querySelectorAll('input[data-fulfil]');
    if (!radios.length) return;

    var wrap = document.getElementById('address-wrap');
    var fee = document.getElementById('fee-preview');

    function sync() {
      var checked = document.querySelector('input[data-fulfil]:checked');
      var delivery = checked && checked.value === 'delivery';
      if (wrap) wrap.classList.toggle('is-hidden', !delivery);
      if (fee) fee.textContent = delivery ? '$5.00' : '$0.00';
    }

    radios.forEach(function (radio) { radio.addEventListener('change', sync); });
    sync();
  }

  function initMenu() {
    document.querySelectorAll('form.add-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        var button = form.querySelector('button');
        if (button) {
          button.textContent = 'Added';
          setTimeout(function () { button.textContent = 'Add to order'; }, 1200);
        }
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initCheckout();
    initMenu();
  });
})();
