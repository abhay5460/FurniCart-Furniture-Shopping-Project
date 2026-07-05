(function () {
  'use strict';

  var API_URL = 'cart-api.php';

  function formatRupee(n) {
    var num = typeof n === 'number' ? n : parseFloat(n);
    if (isNaN(num)) num = 0;
    return '₹' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function showToast(message, type) {
    var host = document.getElementById('cart-toast-host');
    if (!host) return;
    var el = document.createElement('div');
    el.className = 'cart-page__toast cart-page__toast--' + (type === 'error' ? 'error' : 'ok');
    el.textContent = message;
    host.appendChild(el);
    requestAnimationFrame(function () {
      el.classList.add('is-visible');
    });
    setTimeout(function () {
      el.classList.remove('is-visible');
      setTimeout(function () {
        el.remove();
      }, 280);
    }, 3200);
  }

  function updateHeaderCartCount() {
    var badge = document.getElementById('cartCount');
    if (!badge) return;
    var inputs = document.querySelectorAll('.cart-page__qty-input');
    var sum = 0;
    inputs.forEach(function (inp) {
      var q = parseInt(inp.value, 10);
      if (!isNaN(q) && q > 0) sum += q;
    });
    badge.textContent = String(sum);
  }

  // Recalculate cart totals from DOM instantly (no server round-trip needed for display)
  function recalculateCart() {
    var baseTotal = 0;

    document.querySelectorAll('.cart-item-row').forEach(function (row) {
      var price = parseFloat(row.dataset.price) || 0;
      var qtyInput = row.querySelector('.qty-input');
      var qty = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
      var lineTotal = price * qty;
      baseTotal += lineTotal;

      var rowTotalEl = row.querySelector('.row-total');
      if (rowTotalEl) rowTotalEl.textContent = formatRupee(lineTotal);
    });

    var gstRate         = 12.5;
    var gstAmount       = baseTotal * (gstRate / 100);
    var subtotalInclGST = baseTotal + gstAmount;
    var deliveryCharge  = (subtotalInclGST >= 50000) ? 0 : 499;
    var grandTotal      = subtotalInclGST + deliveryCharge;

    var basePriceEl = document.getElementById('cart-base-price');
    var gstEl       = document.getElementById('cart-gst');
    var subtotalEl  = document.getElementById('cart-subtotal');
    var deliveryEl  = document.getElementById('cart-delivery');
    var totalEl     = document.getElementById('cart-total');

    if (basePriceEl) basePriceEl.textContent = formatRupee(baseTotal);
    if (gstEl)       gstEl.textContent        = formatRupee(gstAmount);
    if (subtotalEl)  subtotalEl.textContent   = formatRupee(subtotalInclGST);
    if (deliveryEl)  deliveryEl.innerHTML     = deliveryCharge === 0
      ? '<span style="color:green; font-weight:500;">FREE</span>'
      : formatRupee(deliveryCharge);
    if (totalEl)     totalEl.textContent      = formatRupee(grandTotal);
  }

  function applyTotalsToDom(totals) {
    // Also update the new-ID elements so server response stays in sync
    var basePriceEl = document.getElementById('cart-base-price');
    var gstEl       = document.getElementById('cart-gst');
    var subtotalEl  = document.getElementById('cart-subtotal');
    var deliveryEl  = document.getElementById('cart-delivery');
    var totalEl     = document.getElementById('cart-total');
    var discRow     = document.getElementById('cart-summary-discount-row');
    var discEl      = document.getElementById('cart-summary-discount');

    if (basePriceEl) basePriceEl.textContent = formatRupee(totals.merch_subtotal);
    if (gstEl)       gstEl.textContent        = formatRupee(totals.gst);
    if (subtotalEl)  subtotalEl.textContent   = formatRupee(totals.gross_total);

    if (discRow && discEl) {
      if (totals.discount > 0) {
        discRow.classList.remove('is-hidden');
        discEl.textContent = '−' + formatRupee(totals.discount);
      } else {
        discRow.classList.add('is-hidden');
      }
    }

    if (deliveryEl) {
      if (totals.delivery === 0) {
        deliveryEl.innerHTML = '<span style="color: green; font-weight: 500;">FREE</span>';
      } else {
        deliveryEl.textContent = formatRupee(totals.delivery);
      }
    }

    if (totalEl) totalEl.textContent = formatRupee(totals.final_total);

    var removeBtn = document.getElementById('cart-coupon-remove');
    if (removeBtn) {
      if (totals.coupon_applied) removeBtn.classList.remove('is-hidden');
      else removeBtn.classList.add('is-hidden');
    }
  }

  function applyLinesToDom(lines) {
    lines.forEach(function (line) {
      var pid = line.product_id;
      // Update qty input
      var qty = document.getElementById('qty-' + pid);
      if (qty) qty.value = String(line.quantity);
      // Update row-total cell via data-price on the tr
      var row = document.querySelector('.cart-item-row[data-product-id="' + pid + '"]');
      if (row) {
        var price = parseFloat(row.dataset.price) || 0;
        var rowTotalEl = row.querySelector('.row-total');
        if (rowTotalEl) rowTotalEl.textContent = formatRupee(price * line.quantity);
      }
    });
    updateHeaderCartCount();
  }

  function postJson(body) {
    return fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
      credentials: 'same-origin',
    }).then(function (res) {
      return res.json().then(function (data) {
        return { ok: res.ok, status: res.status, data: data };
      });
    });
  }

  function setCouponLocked(locked) {
    var inp = document.getElementById('cart-coupon-input');
    var btn = document.getElementById('cart-coupon-apply');
    if (inp) {
      inp.disabled = !!locked;
      if (locked) inp.classList.add('is-locked');
      else {
        inp.classList.remove('is-locked');
        inp.value = '';
      }
    }
    if (btn) btn.disabled = !!locked;
  }

  function syncQuantity(productId, quantity) {
    return postJson({
      action: 'update_quantity',
      product_id: productId,
      quantity: quantity,
    }).then(function (result) {
      var d = result.data;
      if (!result.ok || !d.ok) {
        showToast((d && d.message) || 'Could not update cart', 'error');
        return;
      }
      if (d.lines) applyLinesToDom(d.lines);
      if (d.totals) applyTotalsToDom(d.totals);
    }).catch(function () {
      showToast('Network error. Please try again.', 'error');
    });
  }

  function onStepClick(ev) {
    var btn = ev.target.closest('[data-step]');
    if (!btn) return;
    var stepper = btn.closest('[data-cart-stepper]');
    if (!stepper) return;
    var pid = parseInt(stepper.getAttribute('data-product-id'), 10);
    var delta = parseInt(btn.getAttribute('data-step'), 10);
    var input = stepper.querySelector('.cart-page__qty-input');
    if (!input || isNaN(pid)) return;
    var q = parseInt(input.value, 10) || 1;
    q += delta;
    if (q < 1) q = 1;
    input.value = String(q);
    // Instant DOM update
    recalculateCart();
    // AJAX sync for session accuracy
    syncQuantity(pid, q);
  }

  function onQtyCommit(ev) {
    var input = ev.target;
    if (!input.classList.contains('cart-page__qty-input')) return;
    var stepper = input.closest('[data-cart-stepper]');
    if (!stepper) return;
    var pid = parseInt(stepper.getAttribute('data-product-id'), 10);
    var q = parseInt(input.value, 10);
    if (isNaN(q) || q < 1) {
      input.value = '1';
      q = 1;
    }
    // Instant DOM update
    recalculateCart();
    // AJAX sync for session accuracy
    syncQuantity(pid, q);
  }

  function onApplyCoupon() {
    var inp = document.getElementById('cart-coupon-input');
    var code = inp ? inp.value.trim() : '';
    if (!code) {
      showToast('Please enter coupon code', 'error');
      return;
    }
    postJson({ action: 'apply_coupon', code: code })
      .then(function (result) {
        var d = result.data;
        if (!result.ok || !d.ok) {
          showToast((d && d.message) || 'Invalid coupon code', 'error');
          return;
        }
        showToast(d.message || 'Coupon applied successfully', 'ok');
        setCouponLocked(true);
        if (d.lines) applyLinesToDom(d.lines);
        if (d.totals) applyTotalsToDom(d.totals);
      })
      .catch(function () {
        showToast('Network error. Please try again.', 'error');
      });
  }

  function onRemoveCoupon() {
    postJson({ action: 'remove_coupon' })
      .then(function (result) {
        var d = result.data;
        if (!result.ok || !d.ok) {
          showToast((d && d.message) || 'Could not remove coupon', 'error');
          return;
        }
        showToast(d.message || 'Coupon removed', 'ok');
        setCouponLocked(false);
        if (d.lines) applyLinesToDom(d.lines);
        if (d.totals) applyTotalsToDom(d.totals);
      })
      .catch(function () {
        showToast('Network error. Please try again.', 'error');
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.body.addEventListener('click', onStepClick);
    document.querySelectorAll('.cart-page__qty-input').forEach(function (inp) {
      inp.addEventListener('change', onQtyCommit);
      inp.addEventListener('blur', onQtyCommit);
    });
    var applyBtn = document.getElementById('cart-coupon-apply');
    if (applyBtn) applyBtn.addEventListener('click', onApplyCoupon);
    var removeCouponBtn = document.getElementById('cart-coupon-remove');
    if (removeCouponBtn) removeCouponBtn.addEventListener('click', onRemoveCoupon);

    if (window.__CART_INITIAL__ && window.__CART_INITIAL__.couponApplied) {
      setCouponLocked(true);
    }

    // Run once on page load to ensure row totals are correct
    recalculateCart();
  });
})();
