(function () {
  'use strict';

  var TOAST_MS = 2800;

  function ensureHost() {
    var host = document.querySelector('.auth-toast-host');
    if (!host) {
      host = document.createElement('div');
      host.className = 'auth-toast-host';
      host.setAttribute('aria-live', 'polite');
      document.body.appendChild(host);
    }
    return host;
  }

  function removeToast(el) {
    if (!el || !el.parentNode) return;
    el.classList.add('is-out');
    setTimeout(function () {
      if (el.parentNode) el.parentNode.removeChild(el);
    }, 280);
  }

  window.AuthToast = {
    show: function (type, message) {
      var host = ensureHost();
      var el = document.createElement('div');
      el.className = 'auth-toast auth-toast--' + (type === 'success' ? 'success' : 'error');
      el.setAttribute('role', 'status');

      var msg = document.createElement('div');
      msg.className = 'auth-toast-msg';
      msg.textContent = message;

      var close = document.createElement('button');
      close.type = 'button';
      close.className = 'auth-toast-close';
      close.setAttribute('aria-label', 'Dismiss');
      close.innerHTML = '\u2715';
      close.addEventListener('click', function () {
        removeToast(el);
      });

      el.appendChild(msg);
      el.appendChild(close);
      host.appendChild(el);

      var t = setTimeout(function () {
        removeToast(el);
      }, TOAST_MS);
      el.addEventListener('mouseenter', function () {
        clearTimeout(t);
      });
      el.addEventListener('mouseleave', function () {
        t = setTimeout(function () {
          removeToast(el);
        }, TOAST_MS);
      });
    }
  };

  window.AuthValidate = {
    emailRe: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    namePartRe: /^[A-Za-z]{2,}$/,
    mobileRe: /^[0-9]{10}$/,
    passwordRegisterRe: /^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/,

    firstName: function (v) {
      v = (v || '').trim();
      if (!v) return 'First name is required.';
      if (v.length < 2) return 'First name must be at least 2 characters.';
      if (!this.namePartRe.test(v)) return 'First name must contain letters only.';
      return '';
    },
    lastName: function (v) {
      v = (v || '').trim();
      if (!v) return 'Last name is required.';
      if (v.length < 2) return 'Last name must be at least 2 characters.';
      if (!this.namePartRe.test(v)) return 'Last name must contain letters only.';
      return '';
    },
    mobile: function (v) {
      v = (v || '').trim().replace(/\s/g, '');
      if (!v) return 'Mobile number is required.';
      if (!/^[0-9]+$/.test(v)) return 'Mobile must contain numbers only.';
      if (v.length !== 10) return 'Mobile must be exactly 10 digits.';
      return '';
    },
    email: function (v) {
      v = (v || '').trim();
      if (!v) return 'Email is required.';
      if (!this.emailRe.test(v)) return 'Enter a valid email address.';
      return '';
    },
    passwordRegister: function (v) {
      if (!v) return 'Password is required.';
      if (v.length < 8) return 'Password must be at least 8 characters.';
      if (!/(?=.*[a-z])/.test(v)) return 'Include at least one lowercase letter.';
      if (!/(?=.*[A-Z])/.test(v)) return 'Include at least one uppercase letter.';
      if (!/(?=.*[0-9])/.test(v)) return 'Include at least one number.';
      if (!/(?=.*[^A-Za-z0-9])/.test(v)) return 'Include at least one special character.';
      return '';
    },
    passwordLogin: function (v) {
      if (!v) return 'Password is required.';
      if (v.length < 6) return 'Password must be at least 6 characters.';
      return '';
    }
  };

  function setFieldError(fieldEl, message) {
    if (!fieldEl) return;
    var wrap = fieldEl.closest('.auth-field');
    if (!wrap) return;
    var err = wrap.querySelector('.auth-field-error');
    if (message) {
      wrap.classList.add('auth-has-error');
      if (err) err.textContent = message;
    } else {
      wrap.classList.remove('auth-has-error');
      if (err) err.textContent = '';
    }
  }

  function wireBlurRevalidate(input, validator) {
    if (!input) return;
    input.addEventListener('blur', function () {
      var msg = validator(input.value);
      setFieldError(input, msg);
    });
    input.addEventListener('input', function () {
      var wrap = input.closest('.auth-field');
      if (wrap && wrap.classList.contains('auth-has-error')) {
        var msg = validator(input.value);
        setFieldError(input, msg);
      }
    });
  }

  window.AuthField = {
    setError: setFieldError,
    wire: wireBlurRevalidate
  };

  window.AuthPasswordToggle = function (button, input) {
    if (!button || !input) return;
    button.type = 'button';
    button.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  };

  window.AuthStrength = function (input, fillEl, labelEl) {
    if (!input || !fillEl) return;
    function score(pw) {
      var s = 0;
      if (!pw) return 0;
      if (pw.length >= 8) s++;
      if (pw.length >= 12) s++;
      if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) s++;
      if (/[0-9]/.test(pw)) s++;
      if (/[^A-Za-z0-9]/.test(pw)) s++;
      return Math.min(s, 3);
    }
    function render() {
      var pw = input.value;
      var sc = score(pw);
      fillEl.classList.remove('weak', 'fair', 'strong');
      fillEl.removeAttribute('style');
      var text = '';
      if (!pw) {
        text = '';
      } else if (sc <= 1) {
        fillEl.classList.add('weak');
        text = 'Weak';
      } else if (sc === 2) {
        fillEl.classList.add('fair');
        text = 'Fair';
      } else {
        fillEl.classList.add('strong');
        text = 'Strong';
      }
      if (labelEl) labelEl.textContent = text;
    }
    input.addEventListener('input', render);
    render();
  };

  window.AuthSubmitState = function (btn, loading) {
    if (!btn) return;
    btn.disabled = !!loading;
    btn.classList.toggle('is-loading', !!loading);
  };
})();
