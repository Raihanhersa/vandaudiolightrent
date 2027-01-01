document.addEventListener('DOMContentLoaded', function () {
  function formatRupiah(angka) {
    return 'Rp' + Math.round(angka).toLocaleString('id-ID');
  }

  function hitungHari(mulai, selesai) {
    if (!mulai || !selesai) return 1;
    var d1 = new Date(mulai + 'T00:00:00');
    var d2 = new Date(selesai + 'T00:00:00');
    if (isNaN(d1.getTime()) || isNaN(d2.getTime()) || d2 < d1) return 1;
    return Math.round((d2 - d1) / 86400000) + 1;
  }

  function initPanel(form) {
    var inputMulai = form.querySelector('[data-vr-start]');
    var inputSelesai = form.querySelector('[data-vr-end]');
    var durasiDisplays = form.querySelectorAll('[data-vr-durasi]');
    var totalEl = form.querySelector('[data-vr-total]');
    var summaryEl = form.querySelector('[data-vr-summary]');
    var submitBtn = form.querySelector('[data-vr-submit]');
    var rows = form.querySelectorAll('[data-vr-row]');

    function syncRowUI(row, qty) {
      var input = row.querySelector('[data-vr-qty-input]');
      var pickBtn = row.querySelector('[data-vr-pick]');
      var stepper = row.querySelector('[data-vr-stepper]');
      var valEl = row.querySelector('[data-vr-qty-val]');
      var max = parseInt(row.getAttribute('data-max') || '1', 10);

      if (qty < 0) qty = 0;
      if (qty > max) qty = max;

      input.value = qty;
      valEl.textContent = qty;

      if (qty > 0) {
        row.classList.add('is-selected');
        pickBtn.classList.add('d-none');
        stepper.classList.remove('d-none');
      } else {
        row.classList.remove('is-selected');
        pickBtn.classList.remove('d-none');
        stepper.classList.add('d-none');
      }
    }

    function recalc() {
      if (inputMulai && inputSelesai && inputSelesai.value && inputMulai.value) {
        if (inputSelesai.value < inputMulai.value) {
          inputSelesai.value = inputMulai.value;
        }
        inputSelesai.min = inputMulai.value;
      }

      var durasi = hitungHari(
        inputMulai ? inputMulai.value : '',
        inputSelesai ? inputSelesai.value : ''
      );

      durasiDisplays.forEach(function (el) {
        el.textContent = durasi + ' hari';
      });

      var total = 0;
      var totalUnit = 0;

      rows.forEach(function (row) {
        var input = row.querySelector('[data-vr-qty-input]');
        var harga = parseFloat(row.getAttribute('data-price') || '0');
        var qty = parseInt(input.value || '0', 10);
        if (qty > 0) {
          totalUnit += qty;
          total += harga * qty * durasi;
        }
      });

      if (totalEl) totalEl.textContent = formatRupiah(total);
      if (summaryEl) {
        if (totalUnit > 0) {
          summaryEl.textContent = totalUnit + ' unit · ' + durasi + ' hari sewa';
        } else {
          summaryEl.textContent = 'Belum ada layanan dipilih';
        }
      }
      if (submitBtn) {
        submitBtn.disabled = totalUnit === 0;
      }
    }

    rows.forEach(function (row) {
      var input = row.querySelector('[data-vr-qty-input]');
      var pickBtn = row.querySelector('[data-vr-pick]');
      var minusBtn = row.querySelector('[data-vr-minus]');
      var plusBtn = row.querySelector('[data-vr-plus]');

      var initialQty = parseInt(input.value || '0', 10);
      syncRowUI(row, initialQty);

      if (pickBtn) {
        pickBtn.addEventListener('click', function () {
          syncRowUI(row, 1);
          recalc();
        });
      }

      if (minusBtn) {
        minusBtn.addEventListener('click', function () {
          var qty = parseInt(input.value || '0', 10) - 1;
          syncRowUI(row, qty);
          recalc();
        });
      }

      if (plusBtn) {
        plusBtn.addEventListener('click', function () {
          var qty = parseInt(input.value || '0', 10) + 1;
          syncRowUI(row, qty);
          recalc();
        });
      }
    });

    if (inputMulai) inputMulai.addEventListener('change', recalc);
    if (inputSelesai) inputSelesai.addEventListener('change', recalc);

    recalc();
  }

  document.querySelectorAll('[data-vr-booking-form]').forEach(initPanel);
});
