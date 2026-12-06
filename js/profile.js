(function () {
    "use strict";

    // ==========================================
    // 1. CONFIG
    // ==========================================
    const MAX_CONTACTS = 5;

    const STATES = [
        "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh", "Goa", "Gujarat",
        "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka", "Kerala", "Madhya Pradesh",
        "Maharashtra", "Manipur", "Meghalaya", "Mizoram", "Nagaland", "Odisha", "Punjab",
        "Rajasthan", "Sikkim", "Tamil Nadu", "Telangana", "Tripura", "Uttar Pradesh", "Uttarakhand",
        "West Bengal", "Andaman and Nicobar Islands", "Chandigarh",
        "Dadra and Nagar Haveli and Daman and Diu", "Delhi", "Jammu and Kashmir", "Ladakh",
        "Lakshadweep", "Puducherry"
    ];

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

    const PAN_HOLDER_TYPES = "PCHFATBLJG";
    const GST_CHARS = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const ADDRESS_PARTS = ["address", "pin", "city", "district", "state"];

    const GROUPS = {
        mobile: {
            container: document.getElementById("mobileContainer"),
            addBtn: document.getElementById("addMobileBtn"),
            count: document.getElementById("mobileCount"),
            noun: "mobile number", name: "mobile_numbers[]", type: "tel",
            placeholder: "Enter 10 digit mobile number", maxlength: 10,
            extra: 'inputmode="numeric" autocomplete="tel-national" data-digits="1"'
        },
        email: {
            container: document.getElementById("emailContainer"),
            addBtn: document.getElementById("addEmailBtn"),
            count: document.getElementById("emailCount"),
            noun: "email address", name: "email_addresses[]", type: "email",
            placeholder: "Enter email address", maxlength: 254,
            extra: 'autocomplete="email"'
        }
    };

    // ==========================================
    // 2. ELEMENTS AND SMALL HELPERS
    // ==========================================
    const $ = (id) => document.getElementById(id);
    const form = $("profileForm");
    const gst = $("gstNumber");
    const pan = $("panNumber");
    const panHelp = $("panHelp");
    const sameAsPermanent = $("sameAsPermanent");
    const errorSummary = $("errorSummary");
    const submitBtn = $("submitBtn");
    const resetModal = $("resetModal");
    const tdsSwitch = $("tdsSwitch");
    const tdsValue = $("tdsApplicableValue");

    let panAuto = false;
    let dirty = false;
    let submitting = false;
    let rowCounter = 0;
    const autoFilledAddress = {
        permanent: { city: "", district: "", state: "" },
        temporary: { city: "", district: "", state: "" }
    };

    const smooth = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth";

    const show = (el, on) => el.classList.toggle("w3-hide", !on);
    const grey = (el, on) => el.classList.toggle("w3-light-grey", on);
    const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);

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
        select: () => "",

        name: (v) => RE.name.test(v) ? ""
            : "Use letters, numbers and . , & ' ( ) / - only (2 to 100 characters).",

        address: (v) => (v.length < 5 || v.length > 250 || RE.badAddressChars.test(v))
            ? "Enter 5 to 250 characters. The characters < and > are not allowed." : "",

        location: (v, el) => RE.location.test(v) ? ""
            : "Enter a valid " + el.dataset.label + " (letters only, 2 to 50 characters).",

        pin: (v) => RE.pin.test(v) ? "" : "Enter a valid 6-digit PIN code.",

        mobile: (v) => {
            if (!/^[0-9]+$/.test(v)) return "Use digits only.";
            if (v.length !== 10) return "Enter exactly 10 digits.";
            if (!RE.mobile.test(v)) return "A mobile number must start with 6, 7, 8 or 9.";
            return "";
        },

        email: (v) => {
            if (v.length > 254) return "An email address can have at most 254 characters.";
            if (/\s/.test(v)) return "An email address cannot contain spaces.";
            return RE.email.test(v) ? "" : "Enter a valid email address, e.g. name@example.com.";
        },

        pan: (v) => {
            if (!RE.pan.test(v)) return "Enter a valid PAN in the format ABCDE1234F.";
            if (!PAN_HOLDER_TYPES.includes(v[3])) return "The 4th character of a PAN must be one of P, C, H, F, A, T, B, L, J, G.";
            return "";
        },

        gst: (v) => {
            if (!RE.gst.test(v)) return "Enter a valid 15-character GST number.";
            const code = parseInt(v.slice(0, 2), 10);
            if (!((code >= 1 && code <= 38) || code === 97 || code === 99)) return "The first two digits of a GST number must be a valid state code.";
            if (!PAN_HOLDER_TYPES.includes(v[5])) return "The PAN inside this GST number is not valid.";
            if (!gstChecksumOk(v)) return "This GST number fails the check-digit test. Re-check the last character.";
            return "";
        }
    };

    function setError(el, message) {
        const err = $(el.id + "-err");
        el.dataset.error = message;
        el.setAttribute("aria-invalid", message ? "true" : "false");
        el.classList.toggle("w3-border-red", !!message);
        if (err) {
            err.textContent = message;
            show(err, !!message);
        }
    }

    function duplicateMessage(el, value) {
        const group = el.dataset.group;
        const siblings = Array.from(form.querySelectorAll('[data-group="' + group + '"]'));
        const mine = siblings.indexOf(el);
        const norm = value.toLowerCase();
        const earlier = siblings.slice(0, mine).some((s) => s.value.trim().toLowerCase() === norm);
        return earlier ? "This " + GROUPS[group].noun + " is already entered above." : "";
    }

    function validateField(el) {
        if (el.disabled) { setError(el, ""); return ""; }

        const rule = el.dataset.rule;
        const label = el.dataset.label || "this field";
        let message = "";

        if (rule === "checked") {
            message = el.checked ? "" : (el.dataset.requiredMsg || "This box must be ticked.");
        } else {
            const value = el.value.trim();
            if (!value) {
                if (el.required) message = (rule === "select" ? "Select " : "Enter ") + label + ".";
            } else {
                message = RULES[rule](value, el);
                if (!message && el.dataset.group) message = duplicateMessage(el, value);
            }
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
        const next = el.value.replace(/\D/g, "");
        if (next !== el.value) el.value = next;
    }

    function cleanPastedMobile(text) {
        let d = text.replace(/\D/g, "");
        if (d.length > 10 && d.startsWith("91")) d = d.slice(2);
        else if (d.length > 10 && d.startsWith("0")) d = d.slice(1);
        return d.slice(0, 10);
    }

    // ==========================================
    // 5. CONTACT ROWS
    // ==========================================
    function refreshGroup(key) {
        const g = GROUPS[key];
        const rows = Array.from(g.container.querySelectorAll(".contact-row"));
        rows.forEach((row, i) => {
            const input = row.querySelector("input");
            const btn = row.querySelector(".remove-contact");
            const n = i + 1;
            input.setAttribute("aria-label", capitalize(g.noun) + " " + n);
            input.dataset.label = rows.length > 1 ? g.noun + " " + n : g.noun;
            btn.setAttribute("aria-label", "Remove " + g.noun + " " + n);
            show(btn, rows.length > 1);
        });
        g.count.textContent = rows.length + " of " + MAX_CONTACTS + (rows.length >= MAX_CONTACTS ? " (maximum)" : "");
        g.addBtn.disabled = rows.length >= MAX_CONTACTS;
        g.addBtn.classList.toggle("w3-disabled", rows.length >= MAX_CONTACTS);
    }

    function addRow(key, focus) {
        const g = GROUPS[key];
        if (g.container.children.length >= MAX_CONTACTS) return;

        const id = key + "_" + (++rowCounter);
        const row = document.createElement("div");
        row.className = "contact-row w3-row-padding w3-margin-bottom";
        row.innerHTML =
            '<div class="w3-col s9 m10">' +
            '<input id="' + id + '" class="w3-input w3-border w3-round" type="' + g.type + '"' +
            ' name="' + g.name + '" placeholder="' + g.placeholder + '" maxlength="' + g.maxlength + '"' +
            ' data-rule="' + key + '" data-group="' + key + '" ' + g.extra +
            ' aria-describedby="' + id + '-err" required>' +
            '<div class="w3-text-red w3-small w3-hide" id="' + id + '-err"></div>' +
            '</div>' +
            '<div class="w3-col s3 m2">' +
            '<button type="button" class="remove-contact w3-button w3-red w3-round w3-block">Remove</button>' +
            '</div>';

        g.container.appendChild(row);
        refreshGroup(key);
        if (focus) row.querySelector("input").focus();
    }

    function setupGroup(key) {
        const g = GROUPS[key];
        g.addBtn.addEventListener("click", () => { addRow(key, true); dirty = true; });

        g.container.addEventListener("click", (event) => {
            const btn = event.target.closest(".remove-contact");
            if (!btn) return;
            const rows = Array.from(g.container.querySelectorAll(".contact-row"));
            if (rows.length <= 1) return;
            const row = btn.closest(".contact-row");
            const index = rows.indexOf(row);
            row.remove();
            dirty = true;
            refreshGroup(key);
            revalidateGroup(key);
            const remaining = g.container.querySelectorAll(".contact-row input");
            (remaining[Math.min(index, remaining.length - 1)] || g.addBtn).focus();
        });

        addRow(key, false);
    }

    // ==========================================
    // 6. TDS SLIDER (off = NO, on = YES)
    // ==========================================
    const KNOB = '<span class="w3-badge w3-white">&nbsp;</span>';
    const SPACER = "<span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";

    function setTds(on) {
        tdsValue.value = on ? "yes" : "no";
        tdsSwitch.setAttribute("aria-checked", String(on));
        tdsSwitch.innerHTML = on ? SPACER + KNOB : KNOB + SPACER;
        tdsSwitch.classList.toggle("w3-green", on);
        tdsSwitch.classList.toggle("w3-hover-green", on);
        tdsSwitch.classList.toggle("w3-grey", !on);
        tdsSwitch.classList.toggle("w3-hover-grey", !on);
        $("tdsNoLabel").classList.toggle("w3-text-green", !on);
        $("tdsNoLabel").classList.toggle("w3-text-grey", on);
        $("tdsYesLabel").classList.toggle("w3-text-green", on);
        $("tdsYesLabel").classList.toggle("w3-text-grey", !on);
    }

    tdsSwitch.addEventListener("click", () => {
        setTds(tdsSwitch.getAttribute("aria-checked") !== "true");
        dirty = true;
    });

    // ==========================================
    // 7. GST -> PAN
    // ==========================================
    function setPanLocked(on) {
        pan.readOnly = on;
        grey(pan, on);
    }

    function syncPan() {
        const g = gst.value.trim();
        if (g && RULES.gst(g) === "") {
            pan.value = g.slice(2, 12);
            setPanLocked(true);
            panAuto = true;
            panHelp.textContent = "PAN filled automatically from the GST number.";
        } else {
            if (panAuto) { pan.value = ""; panAuto = false; }
            setPanLocked(false);
            panHelp.textContent = "Enter PAN manually if there is no GST number.";
        }
        if (pan.dataset.touched || panAuto) validateField(pan);
    }

    // ==========================================
    // 8. ADDRESS: SAME-AS-PERMANENT AND PIN LOOKUP
    // ==========================================
    function syncSame() {
        if (!sameAsPermanent.checked) return;
        ADDRESS_PARTS.forEach((p) => { $("temporary_" + p).value = $("permanent_" + p).value; });
    }

    function lockTemporary(on) {
        ADDRESS_PARTS.forEach((p) => {
            const t = $("temporary_" + p);
            t.disabled = on;
            grey(t, on);
            if (on) setError(t, "");
        });
        $("temporary_pin-hint").textContent = "";
    }

    sameAsPermanent.addEventListener("change", () => {
        lockTemporary(sameAsPermanent.checked);
        syncSame();
    });

    // Postal PIN API sometimes returns legacy/alternate state names.
    // Convert those names to the exact option values used by the dropdown.
    function normalizeStateName(value) {
        return String(value || "")
            .toLowerCase()
            .replace(/&/g, "and")
            .replace(/\bnct\s+of\b/g, "")
            .replace(/\bnational capital territory of\b/g, "")
            .replace(/\s+/g, " ")
            .trim();
    }

    function matchState(name) {
        const normalized = normalizeStateName(name);
        const aliases = {
            "orissa": "Odisha",
            "pondicherry": "Puducherry",
            "nct of delhi": "Delhi",
            "national capital territory of delhi": "Delhi",
            "dadra and nagar haveli": "Dadra and Nagar Haveli and Daman and Diu",
            "daman and diu": "Dadra and Nagar Haveli and Daman and Diu"
        };

        if (aliases[normalized]) return aliases[normalized];
        return STATES.find((state) => normalizeStateName(state) === normalized) || "";
    }

    // Keep one request per address. Abort/invalidate an older lookup whenever
    // the PIN changes, becomes incomplete, or the form is reset.
    const pinLookups = {
        permanent: { controller: null, token: 0, lastPin: "" },
        temporary: { controller: null, token: 0, lastPin: "" }
    };

    function cancelPinLookup(prefix, clearHint = true) {
        const lookup = pinLookups[prefix];
        lookup.token += 1;
        lookup.lastPin = "";
        if (lookup.controller) lookup.controller.abort();
        lookup.controller = null;
        if (clearHint) $(prefix + "_pin-hint").textContent = "";
    }

    async function lookupPin(prefix) {
        const pinInput = $(prefix + "_pin");
        const pin = pinInput.value.trim();
        const hint = $(prefix + "_pin-hint");
        const lookup = pinLookups[prefix];

        if (!RE.pin.test(pin)) {
            cancelPinLookup(prefix);
            return;
        }

        // Do not send the same lookup more than once for the same PIN.
        if (lookup.lastPin === pin) return;

        if (lookup.controller) lookup.controller.abort();
        lookup.controller = new AbortController();
        lookup.lastPin = pin;
        const token = ++lookup.token;
        const controller = lookup.controller;
        hint.textContent = "Looking up PIN code…";

        try {
            const response = await fetch(
                "https://api.postalpincode.in/pincode/" + encodeURIComponent(pin),
                { signal: controller.signal, cache: "no-store" }
            );

            if (!response.ok) throw new Error("PIN service returned HTTP " + response.status);
            const data = await response.json();
            if (token !== lookup.token || pinInput.value.trim() !== pin) return;

            const result = Array.isArray(data) ? data[0] : null;
            const offices = result && result.Status === "Success" && Array.isArray(result.PostOffice)
                ? result.PostOffice
                : [];

            if (!offices.length) {
                hint.textContent = "PIN code not found. Enter the address details manually.";
                return;
            }

            // Prefer an office with a usable block; otherwise use the first office.
            const office = offices.find((item) => item.Block && item.Block !== "NA") || offices[0];
            const city = $(prefix + "_city");
            const district = $(prefix + "_district");
            const state = $(prefix + "_state");

            const matchedState = matchState(office.State);
            const nextAddress = {
                city: office.Block && office.Block !== "NA" ? office.Block : (office.Name || ""),
                district: office.District || "",
                state: matchedState && Array.from(state.options).some((option) => option.value === matchedState)
                    ? matchedState
                    : ""
            };
            const previousAuto = autoFilledAddress[prefix];

            // Refresh values previously filled by PIN lookup, but preserve manual edits.
            [[city, "city"], [district, "district"], [state, "state"]].forEach(([element, key]) => {
                const currentValue = element.value.trim();
                const previousValue = previousAuto[key];
                if (!currentValue || (previousValue && currentValue === previousValue)) {
                    element.value = nextAddress[key];
                    previousAuto[key] = nextAddress[key];
                }
            });

            [city, district, state].forEach((element) => {
                if (element.dataset.touched) validateField(element);
            });

            hint.textContent = "Address details found. Please verify the city and other filled details.";
            if (prefix === "permanent") syncSame();
        } catch (error) {
            if (error.name === "AbortError") return;
            if (token === lookup.token) {
                lookup.lastPin = "";
                hint.textContent = "PIN lookup is unavailable right now. Enter the address details manually.";
            }
        } finally {
            if (token === lookup.token) lookup.controller = null;
        }
    }

    // ==========================================
    // 9. EVENTS (validate on blur, then live)
    // ==========================================
    form.addEventListener("input", (e) => {
        const el = e.target;
        dirty = true;
        if (el.dataset.digits) stripDigits(el);
        if (el.dataset.upper) upper(el);
        if (el.id.startsWith("permanent_")) syncSame();
        if (el === gst) syncPan();
        if (el.dataset.rule && el.dataset.touched) {
            validateField(el);
            if (el.dataset.group) revalidateGroup(el.dataset.group);
        }
        if (el.id === "permanent_pin" || el.id === "temporary_pin") {
            lookupPin(el.id.split("_")[0]);
        }
    });

    form.addEventListener("focusout", (e) => {
        const el = e.target;
        if (!el.dataset.rule || el.type === "checkbox") return;
        if (!el.readOnly && typeof el.value === "string") el.value = el.value.trim();
        el.dataset.touched = "1";
        validateField(el);
        if (el.dataset.group) revalidateGroup(el.dataset.group);
    });

    form.addEventListener("change", (e) => {
        const el = e.target;
        dirty = true;
        if (el.id.startsWith("permanent_")) syncSame();
        if (el.dataset.rule && el.matches("select, [type=checkbox]")) {
            el.dataset.touched = "1";
            validateField(el);
        }
    });

    form.addEventListener("paste", (e) => {
        const el = e.target;
        if (el.dataset.rule !== "mobile") return;
        e.preventDefault();
        el.value = cleanPastedMobile(e.clipboardData.getData("text"));
        el.dispatchEvent(new Event("input", { bubbles: true }));
    });

    window.addEventListener("beforeunload", (e) => {
        if (dirty) { e.preventDefault(); e.returnValue = ""; }
    });

    // ==========================================
    // 10. ERROR SUMMARY AND STATUS MESSAGE
    // ==========================================
    function showSummary(invalid) {
        const list = $("errorList");
        list.innerHTML = "";
        $("errorSummaryTitle").textContent =
            "There " + (invalid.length === 1 ? "is 1 problem" : "are " + invalid.length + " problems") + " with this form";

        invalid.forEach((el) => {
            const label = el.getAttribute("aria-label") || el.dataset.label || "Field";
            const msg = el.dataset.error;
            const text = msg.toLowerCase().includes(label.toLowerCase()) ? msg : capitalize(label) + ": " + msg;
            const li = document.createElement("li");
            const a = document.createElement("a");
            a.href = "#" + el.id;
            a.className = "w3-text-red";
            a.textContent = text;
            a.addEventListener("click", (event) => {
                event.preventDefault();
                el.focus();
                el.scrollIntoView({ behavior: smooth, block: "center" });
            });
            li.appendChild(a);
            list.appendChild(li);
        });

        show(errorSummary, true);
        errorSummary.focus();
        errorSummary.scrollIntoView({ behavior: smooth, block: "start" });
    }

    let statusTimer;
    function showStatus(message, isError) {
        const box = $("status");
        box.innerHTML = "";
        const panel = document.createElement("div");
        panel.className = "w3-panel w3-round " + (isError ? "w3-pale-red" : "w3-pale-green");
        panel.textContent = message;
        box.appendChild(panel);
        clearTimeout(statusTimer);
        statusTimer = setTimeout(() => { box.innerHTML = ""; }, 5000);
    }

    // ==========================================
    // 11. SUBMIT
    // ==========================================
    const maskPan = (p) => p.slice(0, 5) + "****" + p.slice(-1);
    const maskMobile = (m) => "XXXXXX" + m.slice(-4);

    function collectData() {
        const v = (id) => $(id).value.trim();
        return {
            profileType: v("profileType"),
            profileName: v("profileName"),
            permanentAddress: v("permanent_address"), permanentPin: v("permanent_pin"),
            permanentCity: v("permanent_city"), permanentDistrict: v("permanent_district"), permanentState: v("permanent_state"),
            temporaryAddress: v("temporary_address"), temporaryPin: v("temporary_pin"),
            temporaryCity: v("temporary_city"), temporaryDistrict: v("temporary_district"), temporaryState: v("temporary_state"),
            mobileNumbers: Array.from(GROUPS.mobile.container.querySelectorAll("input")).map((i) => i.value.trim()),
            emailAddresses: Array.from(GROUPS.email.container.querySelectorAll("input")).map((i) => i.value.trim().toLowerCase()),
            tdsApplicable: tdsValue.value,
            gstNumber: v("gstNumber"),
            panNumber: v("panNumber"),
        };
    }

    // Replace with a real API call. The server MUST repeat every validation above
    // (client checks are only for convenience) and should use HTTPS, CSRF protection
    // and rate limiting. Never log the payload: it contains personal data.

    async function saveProfile(payload) {

        const response = await fetch("save_profile.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to save profile."
            );
        }

        return result;
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        if (submitting) return;

        const controls = Array.from(form.querySelectorAll("[data-rule]"));
        controls.forEach((el) => { el.dataset.touched = "1"; validateField(el); });
        syncPan();

        const invalid = controls.filter((el) => el.getAttribute("aria-invalid") === "true");
        if (invalid.length) { showSummary(invalid); return; }
        show(errorSummary, false);

        submitting = true;
        submitBtn.disabled = true;
        submitBtn.textContent = "Submitting\u2026";
        submitBtn.setAttribute("aria-busy", "true");

        try {
            const payload = collectData();
            const result = await saveProfile(payload);
            dirty = false;
            showStatus(
                result.message + " Profile ID: " + result.profileId,
                false
            );
        } catch (err) {
            showStatus(err.message, true);
        } finally {
            submitting = false;
            submitBtn.disabled = false;
            submitBtn.textContent = "Submit";
            submitBtn.removeAttribute("aria-busy");
        }
    });

    // ==========================================
    // 12. RESET (W3.CSS modal confirmation)
    // ==========================================
    function openReset() {
        resetModal.classList.add("w3-show");
        $("resetCancel").focus();
    }

    function closeReset() {
        resetModal.classList.remove("w3-show");
        $("resetBtn").focus();
    }

    $("resetBtn").addEventListener("click", openReset);
    $("resetCancel").addEventListener("click", closeReset);
    $("resetConfirm").addEventListener("click", () => {
        resetModal.classList.remove("w3-show");
        form.reset();
        $("profileName").focus();
    });

    resetModal.addEventListener("click", (e) => { if (e.target === resetModal) closeReset(); });
    resetModal.addEventListener("keydown", (e) => {
        if (e.key === "Escape") { closeReset(); return; }
        if (e.key !== "Tab") return;
        const items = [$("resetCancel"), $("resetConfirm")];
        const i = items.indexOf(document.activeElement);
        if (e.shiftKey && i <= 0) { e.preventDefault(); items[1].focus(); }
        else if (!e.shiftKey && i === 1) { e.preventDefault(); items[0].focus(); }
    });

    form.addEventListener("reset", () => {
        setTimeout(() => {
            form.querySelectorAll("[data-rule]").forEach((el) => { delete el.dataset.touched; setError(el, ""); });

            Object.keys(GROUPS).forEach((key) => { GROUPS[key].container.innerHTML = ""; addRow(key, false); });

            setTds(false);

            panAuto = false;
            setPanLocked(false);
            panHelp.textContent = "Enter PAN manually if there is no GST number.";

            sameAsPermanent.checked = false;
            lockTemporary(false);
            cancelPinLookup("permanent");
            cancelPinLookup("temporary");
            Object.keys(autoFilledAddress).forEach((prefix) => {
                autoFilledAddress[prefix] = { city: "", district: "", state: "" };
            });

            show(errorSummary, false);
            $("status").innerHTML = "";
            dirty = false;
        }, 0);
    });

    // ==========================================
    // 13. INIT
    // ==========================================
    document.querySelectorAll("select.state-select").forEach((select) => {
        select.replaceChildren();

        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = "Select state";
        select.appendChild(placeholder);

        STATES.forEach((stateName) => {
            const option = document.createElement("option");
            option.value = stateName;
            option.textContent = stateName;
            select.appendChild(option);
        });
    });

    // Fail clearly during development if the PHP components do not render
    // the IDs expected by this script.
    ["permanent_state", "temporary_state"].forEach((id) => {
        if (!$(id)) console.error("Profile form is missing the required select element:", id);
    });

    setTds(false);
    setupGroup("mobile");
    setupGroup("email");
})();