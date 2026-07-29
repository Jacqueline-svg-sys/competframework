/**
 * App-wide "save without reloading the page" behaviour.
 *
 * Intercepts every same-page POST form submit, sends it via fetch instead of
 * a normal browser submission, and swaps the <main> content with whatever
 * the server would have rendered — so the sidebar/nav never flickers and the
 * browser never shows a full navigation/reload. Existing session-flash
 * banners, validation errors, and old() values keep working unmodified
 * because the server still redirects/renders exactly as before; fetch just
 * follows that redirect itself instead of the browser doing it.
 *
 * Opt out of this behaviour on a specific form with `data-full-reload`.
 * Auth/account/view-switching routes are always excluded (see EXCLUDED_PATH)
 * since they change who's logged in or which role's layout is shown.
 */
(function () {
    var EXCLUDED_PATH = /^\/(login|logout|register|password|confirm-password|forgot-password|reset-password|email\/verification-notification|profile|switch-view)(\/|$)/;

    // Tried in order — most pages use <main>, a couple of legacy layouts use
    // a plain .content wrapper instead.
    var SWAP_SELECTORS = ['main', '.content'];

    function isEligible(form) {
        if (!form || form.tagName !== 'FORM') return false;
        if (form.hasAttribute('data-full-reload')) return false;
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return false;
        if (form.target && form.target !== '' && form.target !== '_self') return false;

        var action = form.action || window.location.href;
        try {
            var path = new URL(action, window.location.href).pathname;
            if (EXCLUDED_PATH.test(path)) return false;
        } catch (e) {
            return false;
        }

        return true;
    }

    function reinitialize(root) {
        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            window.Alpine.initTree(root);
        }

        // innerHTML doesn't execute <script> tags — recreate them so any
        // per-page inline script (e.g. a live score-total calculator) re-runs
        // against the freshly swapped markup.
        root.querySelectorAll('script').forEach(function (oldScript) {
            var newScript = document.createElement('script');
            for (var i = 0; i < oldScript.attributes.length; i++) {
                var attr = oldScript.attributes[i];
                newScript.setAttribute(attr.name, attr.value);
            }
            newScript.textContent = oldScript.textContent;
            oldScript.replaceWith(newScript);
        });
    }

    function setDisabled(form, disabled) {
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
            btn.disabled = disabled;
        });
    }

    // Bubble phase (not capture): many delete/approve forms guard themselves
    // with onsubmit="return confirm(...)" on the <form> itself. That handler
    // runs at the target phase, before propagation reaches this delegated
    // listener on `document` — if the user cancels, it calls
    // preventDefault() first, and we must see that and back off rather than
    // saving anyway.
    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;

        var form = event.target;
        if (!isEligible(form)) return;

        var submitter = event.submitter || null;
        if (submitter && submitter.hasAttribute('data-full-reload')) return;

        event.preventDefault();

        // submitter.formAction is a reflected URL IDL property — when the
        // button has no formaction ATTRIBUTE, it resolves to the current
        // page URL, not the owning form's action. Must check the attribute
        // directly, or every plain <button type="submit"> (the vast
        // majority of Save buttons in this app) posts to the wrong endpoint.
        var action = (submitter && submitter.hasAttribute('formaction')) ? submitter.formAction : form.action;
        var formData = new FormData(form);
        if (submitter && submitter.name) {
            formData.append(submitter.name, submitter.value || '');
        }

        setDisabled(form, true);

        // Method-spoofed (PUT/DELETE via _method) requests are sent as
        // application/x-www-form-urlencoded rather than multipart — simpler
        // and more universally reliable for that pattern across proxies/
        // servers. Only used when there's no file input to carry.
        var body = formData;
        if (!form.querySelector('input[type="file"]')) {
            var params = new URLSearchParams();
            formData.forEach(function (value, key) { params.append(key, value); });
            body = params;
        }

        fetch(action, {
            method: 'POST',
            body: body,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            redirect: 'follow',
        })
            .then(function (response) {
                if (!response.ok) {
                    // A guard like abort_if/abort_unless, or a ValidationException,
                    // renders as a bare JSON body (no <main>) when the request is
                    // detected as AJAX (see the X-Requested-With header above) —
                    // there's nothing to swap in, so without this the error was
                    // silently discarded and the page just quietly reloaded as if
                    // the click/keystrokes had done nothing at all.
                    var contentType = response.headers.get('content-type') || '';
                    if (contentType.indexOf('application/json') !== -1) {
                        return response.json().then(function (data) {
                            setDisabled(form, false);
                            alert(data.message || 'This action could not be completed. Please refresh the page and try again.');
                        });
                    }

                    if (response.status >= 500) {
                        throw new Error('Server error ' + response.status);
                    }
                }

                return response.text().then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var swapped = false;

                    for (var i = 0; i < SWAP_SELECTORS.length && !swapped; i++) {
                        var newTarget = doc.querySelector(SWAP_SELECTORS[i]);
                        var currentTarget = document.querySelector(SWAP_SELECTORS[i]);
                        if (newTarget && currentTarget) {
                            currentTarget.innerHTML = newTarget.innerHTML;
                            document.title = doc.title || document.title;
                            history.pushState(null, '', response.url);
                            reinitialize(currentTarget);
                            setDisabled(currentTarget, false);
                            swapped = true;
                        }
                    }

                    if (!swapped) {
                        window.location.href = response.url || action;
                    }
                });
            })
            .catch(function () {
                // Network/server failure — fall back to a real submission
                // rather than leaving the user stuck with disabled buttons.
                setDisabled(form, false);
                HTMLFormElement.prototype.submit.call(form);
            });
    }, false);
})();
