/* Profile form: field validation, PIN auto-fetch, GST -> PAN, same-as-permanent,
   repeatable mobile / email rows, TDS switch, save via dal/dal_profile.php (profile, JSON response). */
(function () {
  'use strict';

  const form = document.getElementById('profileForm');
  if (!form) return;

  // ==========================================
  // 1. CONFIG
  // ==========================================
  const MAX_CONTACTS = 5;
  const RE = {
    name: /^[\p{L}\p{M}\p{N}][\p{L}\p{M}\p{N}\s.,&'()\/-]{1,99}$/u,
    location: /^\p{L}[\p{L}\p{M}\s.'()-]{1,49}$/u,
    pin: /^[1-9][0-9]{5}$/,
    mobile: /^[6-9][0-9]{9}$/,
    email: /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/,
    pan: /^[A-Z]{5}[0-9]{4}[A-Z]$/,
    gst: /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/,
    badAddressChars: /[<>\u0000-\u0008\u000B\u000C\u000E-\u001F]/
  };
  const PAN_HOLDER_TYPES = 'PCHFATBLJG';
  const GST_CHARS = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  const ADDRESS_PARTS = ['address', 'pin', 'city', 'district', 'state'];

  // ==========================================
  // 2. ELEMENTS AND SMALL HELPERS
  // ==========================================
  const $ = (id) => document.getElementById(id);
  const gst = $('gst');
  const pan = $('pan');
  const panHint = $('pan-hint');
  const panHintDefault = panHint ? panHint.textContent : '';
  const same = $('sameAddress');
  const tds = $('tds');
  const tdsLabel = $('tdsLabel');
  const submitBtn = $('submitBtn');
  const submitLabel = $('submitLabel');

  // State names come from the rendered <select>, so PHP stays the single source of truth.
  const STATES = Array.from($('perm_state').options).map((o) => o.value).filter(Boolean);

  const GROUPS = {
    mobile: { noun: 'mobile number' },
    email: { noun: 'email address' }
  };
  Object.keys(GROUPS).forEach((key) => {
    GROUPS[key].list = form.querySelector('[data-list="' + key + '"]');
    GROUPS[key].addBtn = form.querySelector('[data-add="' + key + '"]');
    GROUPS[key].count = form.querySelector('[data-count="' + key + '"]');
    GROUPS[key].tpl = $('tpl-' + key);
  });

  let panAuto = false;
  let submitting = false;
  const autoFilled = {
    perm: { city: '', district: '', state: '' },
    temp: { city: '', district: '', state: '' }
  };

  const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);
  // "Profile name" -> "profile name", but keep acronyms: "PIN code", "GST number"
  const lc = (s) => (s.length > 1 && s[1] === s[1].toLowerCase() ? s.charAt(0).toLowerCase() + s.slice(1) : s);
  const rowsOf = (key) => Array.from(GROUPS[key].list.querySelectorAll('.row'));

  // ==========================================
  // 3. VALIDATION RULES
  // ==========================================
  function gstChecksumOk(g) {
    let sum = 0;
    for (let i = 0; i < 14; i++) {
      const v = GST_CHARS.indexOf(g[i]) * (i % 2 === 0 ? 1 : 2);
      sum += Math.floor(v / 36) + (v % 36);
    }
    return GST_CHARS[(36 - (sum % 36)) % 36] === g[14];
  }

  const RULES = {
    select: () => '',

    name: (v) => RE.name.test(v) ? ''
      : "Use letters, numbers and . , & ' ( ) / - only (2 to 100 characters).",

    address: (v) => (v.length < 5 || v.length > 250 || RE.badAddressChars.test(v))
      ? 'Enter 5 to 250 characters. The characters < and > are not allowed.' : '',

    location: (v, el) => RE.location.test(v) ? ''
      : 'Enter a valid ' + lc(el.dataset.label) + ' (letters only, 2 to 50 characters).',

    pin: (v) => RE.pin.test(v) ? '' : 'Enter a valid 6-digit PIN code.',

    mobile: (v) => {
      if (!/^[0-9]+$/.test(v)) return 'Use digits only.';
      if (v.length !== 10) return 'Enter exactly 10 digits.';
      if (!RE.mobile.test(v)) return 'A mobile number must start with 6, 7, 8 or 9.';
      return '';
    },

    email: (v) => {
      if (v.length > 254) return 'An email address can have at most 254 characters.';
      if (/\s/.test(v)) return 'An email address cannot contain spaces.';
      return RE.email.test(v) ? '' : 'Enter a valid email address, e.g. name@example.com.';
    },

    pan: (v) => {
      if (!RE.pan.test(v)) return 'Enter a valid PAN in the format ABCDE1234F.';
      if (!PAN_HOLDER_TYPES.includes(v[3])) return 'The 4th character of a PAN must be one of P, C, H, F, A, T, B, L, J, G.';
      return '';
    },

    gst: (v) => {
      if (!RE.gst.test(v)) return 'Enter a valid 15-character GST number.';
      const code = parseInt(v.slice(0, 2), 10);
      if (!((code >= 1 && code <= 38) || code === 97 || code === 99)) return 'The first two digits of a GST number must be a valid state code.';
      if (!PAN_HOLDER_TYPES.includes(v[5])) return 'The PAN inside this GST number is not valid.';
      if (!gstChecksumOk(v)) return 'This GST number fails the check-digit test. Re-check the last character.';
      return '';
    }
  };

  function setError(el, message) {
    const wrap = el.closest('.field');
    const err = wrap ? wrap.querySelector('.err') : null;
    el.dataset.error = message;
    el.setAttribute('aria-invalid', message ? 'true' : 'false');
    if (err) {
      err.textContent = message;
      err.classList.toggle('hidden', !message);
    }
  }

  function duplicateMessage(el, value) {
    const group = el.dataset.group;
    const siblings = Array.from(form.querySelectorAll('[data-group="' + group + '"]'));
    const norm = value.toLowerCase();
    const earlier = siblings.slice(0, siblings.indexOf(el)).some((s) => s.value.trim().toLowerCase() === norm);
    return earlier ? 'This ' + GROUPS[group].noun + ' is already entered above.' : '';
  }

  function validateField(el) {
    if (el.disabled) { setError(el, ''); return ''; }
    const rule = el.dataset.rule;
    const label = lc(el.dataset.label || 'this field');
    const value = el.value.trim();
    let message = '';

    if (!value) {
      if (el.required) message = (rule === 'select' ? 'Select ' : 'Enter ') + label + '.';
    } else {
      message = (RULES[rule] || (() => ''))(value, el);
      if (!message && el.dataset.group) message = duplicateMessage(el, value);
    }
    setError(el, message);
    return message;
  }

  function revalidateGroup(group) {
    form.querySelectorAll('[data-group="' + group + '"]').forEach((el) => {
      if (el.dataset.touched) validateField(el);
    });
  }

  // ==========================================
  // 4. INPUT HELPERS (caret-safe)
  // ==========================================
  function upper(el) {
    const s = el.selectionStart, e = el.selectionEnd;
    const next = el.value.toUpperCase();
    if (next !== el.value) {
      el.value = next;
      try { el.setSelectionRange(s, e); } catch (err) { /* ignore */ }
    }
  }
  function stripDigits(el) {
    const next = el.value.replace(/\D/g, '');
    if (next !== el.value) el.value = next;
  }
  function cleanPastedMobile(text) {
    let d = text.replace(/\D/g, '');
    if (d.length > 10 && d.startsWith('91')) d = d.slice(2);
    else if (d.length > 10 && d.startsWith('0')) d = d.slice(1);
    return d.slice(0, 10);
  }

  // ==========================================
  // 5. CONTACT ROWS (mobile / email)
  // ==========================================
  function refreshGroup(key) {
    const g = GROUPS[key];
    const rows = rowsOf(key);
    rows.forEach((row, i) => {
      const input = row.querySelector('input');
      input.setAttribute('aria-label', capitalize(g.noun) + ' ' + (i + 1));
      input.dataset.label = rows.length > 1 ? g.noun + ' ' + (i + 1) : g.noun;
    });
    g.count.textContent = rows.length + ' of ' + MAX_CONTACTS;
    g.addBtn.disabled = rows.length >= MAX_CONTACTS;
  }

  function addRow(key) {
    const g = GROUPS[key];
    if (rowsOf(key).length >= MAX_CONTACTS) return;
    const row = g.tpl.content.firstElementChild.cloneNode(true);
    row.dataset.dyn = '1';
    g.list.appendChild(row);
    refreshGroup(key);
    row.querySelector('input').focus();
  }

  form.addEventListener('click', (e) => {
    const add = e.target.closest('[data-add]');
    if (add) { addRow(add.dataset.add); return; }

    const rm = e.target.closest('[data-remove]');
    if (rm) {
      const row = rm.closest('.row');
      const key = row.closest('[data-list]').dataset.list;
      const index = rowsOf(key).indexOf(row);
      row.remove();
      refreshGroup(key);
      revalidateGroup(key);
      const left = rowsOf(key);
      const target = left[Math.min(index, left.length - 1)];
      (target ? target.querySelector('input') : GROUPS[key].addBtn).focus();
    }
  });

  // ==========================================
  // 6. TDS SWITCH
  // ==========================================
  tds.addEventListener('change', () => { tdsLabel.textContent = tds.checked ? 'Yes' : 'No'; });

  // ==========================================
  // 7. GST -> PAN
  // ==========================================
  function syncPan() {
    const g = gst.value.trim();
    if (g && RULES.gst(g) === '') {
      pan.value = g.slice(2, 12);
      pan.readOnly = true;
      panAuto = true;
      if (panHint) panHint.textContent = 'PAN filled automatically from the GST number.';
    } else {
      if (panAuto) { pan.value = ''; panAuto = false; }
      pan.readOnly = false;
      if (panHint) panHint.textContent = panHintDefault;
    }
    if (pan.dataset.touched || panAuto) validateField(pan);
  }

  // ==========================================
  // 8. ADDRESS: SAME-AS-PERMANENT AND PIN LOOKUP
  // ==========================================
  function syncSame() {
    if (!same.checked) return;
    ADDRESS_PARTS.forEach((p) => { $('temp_' + p).value = $('perm_' + p).value; });
  }

  function lockTemporary(on) {
    ADDRESS_PARTS.forEach((p) => {
      const t = $('temp_' + p);
      t.disabled = on;
      if (on) setError(t, '');
    });
    $('temp_pin-hint').textContent = '';
  }

  same.addEventListener('change', () => {
    lockTemporary(same.checked);
    syncSame();
  });

  // The postal API sometimes returns legacy state names; map them to our <select> values.
  function normalizeStateName(value) {
    return String(value || '').toLowerCase().replace(/&/g, 'and')
      .replace(/\bnct\s+of\b/g, '').replace(/\bnational capital territory of\b/g, '')
      .replace(/\s+/g, ' ').trim();
  }
  function matchState(name) {
    const n = normalizeStateName(name);
    const aliases = {
      'orissa': 'Odisha',
      'pondicherry': 'Puducherry',
      'nct of delhi': 'Delhi',
      'national capital territory of delhi': 'Delhi',
      'dadra and nagar haveli': 'Dadra and Nagar Haveli and Daman and Diu',
      'daman and diu': 'Dadra and Nagar Haveli and Daman and Diu'
    };
    if (aliases[n]) return aliases[n];
    return STATES.find((s) => normalizeStateName(s) === n) || '';
  }

  // One request per address; an older lookup is cancelled when the PIN changes or the form resets.
  const pinLookups = {
    perm: { controller: null, token: 0, lastPin: '' },
    temp: { controller: null, token: 0, lastPin: '' }
  };

  function cancelPinLookup(prefix, clearHint) {
    const lookup = pinLookups[prefix];
    lookup.token += 1;
    lookup.lastPin = '';
    if (lookup.controller) lookup.controller.abort();
    lookup.controller = null;
    if (clearHint !== false) $(prefix + '_pin-hint').textContent = '';
  }

  async function lookupPin(prefix) {
    const pinInput = $(prefix + '_pin');
    const pin = pinInput.value.trim();
    const hint = $(prefix + '_pin-hint');
    const lookup = pinLookups[prefix];

    if (!RE.pin.test(pin)) { cancelPinLookup(prefix); return; }
    if (lookup.lastPin === pin) return;

    if (lookup.controller) lookup.controller.abort();
    lookup.controller = new AbortController();
    lookup.lastPin = pin;
    const token = ++lookup.token;
    const controller = lookup.controller;
    hint.textContent = 'Looking up PIN code…';

    try {
      const response = await fetch('https://api.postalpincode.in/pincode/' + encodeURIComponent(pin),
        { signal: controller.signal, cache: 'no-store' });
      if (!response.ok) throw new Error('PIN service returned HTTP ' + response.status);
      const data = await response.json();
      if (token !== lookup.token || pinInput.value.trim() !== pin) return;

      const result = Array.isArray(data) ? data[0] : null;
      const offices = result && result.Status === 'Success' && Array.isArray(result.PostOffice) ? result.PostOffice : [];
      if (!offices.length) {
        hint.textContent = 'PIN code not found. Enter the address details manually.';
        return;
      }

      const office = offices.find((o) => o.Block && o.Block !== 'NA') || offices[0];
      const city = $(prefix + '_city');
      const district = $(prefix + '_district');
      const state = $(prefix + '_state');
      const matched = matchState(office.State);
      const next = {
        city: office.Block && office.Block !== 'NA' ? office.Block : (office.Name || ''),
        district: office.District || '',
        state: matched && Array.from(state.options).some((o) => o.value === matched) ? matched : ''
      };
      const prev = autoFilled[prefix];

      // Refresh values that an earlier lookup filled, but never overwrite what the user typed.
      [[city, 'city'], [district, 'district'], [state, 'state']].forEach(([element, key]) => {
        const current = element.value.trim();
        if (!current || (prev[key] && current === prev[key])) {
          element.value = next[key];
          prev[key] = next[key];
        }
      });
      [city, district, state].forEach((el) => { if (el.dataset.touched) validateField(el); });

      hint.textContent = 'Address details found. Please verify the city and other filled details.';
      if (prefix === 'perm') syncSame();
    } catch (error) {
      if (error.name === 'AbortError') return;
      if (token === lookup.token) {
        lookup.lastPin = '';
        hint.textContent = 'PIN lookup is unavailable right now. Enter the address details manually.';
      }
    } finally {
      if (token === lookup.token) lookup.controller = null;
    }
  }

  // ==========================================
  // 9. EVENTS (validate on blur, then live)
  // ==========================================
  form.addEventListener('input', (e) => {
    const el = e.target;
    if (!el.dataset) return;
    if (el.dataset.digits) stripDigits(el);
    if (el.dataset.upper) upper(el);
    if (el.id.startsWith('perm_')) syncSame();
    if (el === gst) syncPan();
    if (el.dataset.rule && el.dataset.touched) {
      validateField(el);
      if (el.dataset.group) revalidateGroup(el.dataset.group);
    }
    if (el.id === 'perm_pin' || el.id === 'temp_pin') lookupPin(el.id.split('_')[0]);
  });

  form.addEventListener('focusout', (e) => {
    const el = e.target;
    if (!el.dataset || !el.dataset.rule) return;
    if (!el.readOnly && typeof el.value === 'string') el.value = el.value.trim();
    if (el === gst) syncPan();
    el.dataset.touched = '1';
    validateField(el);
    if (el.dataset.group) revalidateGroup(el.dataset.group);
  });

  form.addEventListener('change', (e) => {
    const el = e.target;
    if (el.id.startsWith('perm_')) syncSame();
    if (el.dataset && el.dataset.rule && el.tagName === 'SELECT') {
      el.dataset.touched = '1';
      validateField(el);
    }
  });

  form.addEventListener('paste', (e) => {
    const el = e.target;
    if (!el.dataset || el.dataset.rule !== 'mobile') return;
    e.preventDefault();
    el.value = cleanPastedMobile(e.clipboardData.getData('text'));
    el.dispatchEvent(new Event('input', { bubbles: true }));
  });

  // ==========================================
  // 10. SUBMIT (client validation -> dal/dal_profile.php profile, which returns JSON)
  // ==========================================
  function collectData() {
    const v = (id) => $(id).value.trim();
    const data = {
      profile_id: parseInt($('profile_id').value, 10) || 0,
      profile_type: v('profile_type'),
      profile_name: v('profile_name'),
      mobiles: rowsOf('mobile').map((r) => r.querySelector('input').value.trim()),
      emails: rowsOf('email').map((r) => r.querySelector('input').value.trim().toLowerCase()),
      tds: tds.checked,
      pan: v('pan'),
      gst: v('gst')
    };
    ['perm', 'temp'].forEach((p) => ADDRESS_PARTS.forEach((k) => { data[p + '_' + k] = v(p + '_' + k); }));
    return data;
  }

  async function saveProfile(payload) {
    // dal_profile.php reads $_POST, so send form fields: arrays go as mobiles[] / emails[]
    const body = new URLSearchParams();
    body.append('profile', '1');     // the dal now uses one 'profile' key for insert / update / delete
    Object.keys(payload).forEach((key) => {
      if (Array.isArray(payload[key])) payload[key].forEach((item) => body.append(key + '[]', item));
      else body.append(key, payload[key]);
    });
    const response = await fetch('dal/dal_profile.php', {
      method: 'POST',
      body: body
    });
    let result;
    try { result = await response.json(); }
    catch (e) { throw new Error('The server sent an unexpected response. Please try again.'); }
    if (!response.ok || !result.success) {
      const err = new Error(result.message || 'Unable to save profile.');
      err.errors = result.errors || null;
      throw err;
    }
    return result;
  }

  // Show server-side validation messages on the matching fields.
  function applyServerErrors(errors) {
    let first = null;
    Object.keys(errors).forEach((key) => {
      let el = $(key);
      const m = key.match(/^(mobiles|emails)\.(\d+)$/);
      if (m) {
        const row = rowsOf(m[1] === 'mobiles' ? 'mobile' : 'email')[Number(m[2])];
        el = row ? row.querySelector('input') : null;
      }
      if (el) { el.dataset.touched = '1'; setError(el, errors[key]); first = first || el; }
    });
    if (first) { first.scrollIntoView({ block: 'center', behavior: 'smooth' }); first.focus({ preventScroll: true }); }
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (submitting) return;

    const controls = Array.from(form.querySelectorAll('[data-rule]'));
    controls.forEach((el) => { el.dataset.touched = '1'; validateField(el); });
    syncPan();

    const invalid = controls.filter((el) => el.getAttribute('aria-invalid') === 'true');
    if (invalid.length) {
      invalid[0].scrollIntoView({ block: 'center', behavior: 'smooth' });
      invalid[0].focus({ preventScroll: true });
      window.toast('Fix ' + invalid.length + ' highlighted field' + (invalid.length > 1 ? 's' : '') + ' to continue', 'error');
      return;
    }

    submitting = true;
    submitBtn.disabled = true;
    submitBtn.setAttribute('aria-busy', 'true');
    submitLabel.textContent = 'Saving…';

    showLoader('Saving profile...');

    try {
      const result = await saveProfile(collectData());
      $('profile_id').value = result.profile_id;     // further saves update this profile instead of inserting again
      if (window.history && history.replaceState) history.replaceState(null, '', 'profile-form.php?profile_id=' + result.profile_id);
      window.toast(result.message + ' Profile ID: ' + result.profile_id, 'success');
    } catch (err) {
      if (err.errors) applyServerErrors(err.errors);
      window.toast(err.message, 'error');
    } finally {
      hideLoader();
      
      submitting = false;
      submitBtn.disabled = false;
      submitBtn.removeAttribute('aria-busy');
      submitLabel.textContent = 'Save profile';
    }
  });

  // ==========================================
  // 11. RESET
  // ==========================================
  form.addEventListener('reset', () => {
    setTimeout(() => {
      form.querySelectorAll('[data-rule]').forEach((el) => { delete el.dataset.touched; setError(el, ''); });
      Object.keys(GROUPS).forEach((key) => {
        form.querySelectorAll('[data-list="' + key + '"] .row[data-dyn]').forEach((r) => r.remove());
        refreshGroup(key);
      });
      tdsLabel.textContent = tds.checked ? 'Yes' : 'No';
      panAuto = false;
      pan.readOnly = false;
      if (panHint) panHint.textContent = panHintDefault;
      lockTemporary(same.checked);
      cancelPinLookup('perm');
      cancelPinLookup('temp');
      autoFilled.perm = { city: '', district: '', state: '' };
      autoFilled.temp = { city: '', district: '', state: '' };
    }, 0);
  });

  // ==========================================
  // 12. INIT
  // ==========================================
  refreshGroup('mobile');
  refreshGroup('email');
  if (gst.value.trim()) syncPan();     // edit mode: re-apply the GST -> PAN lock
})();