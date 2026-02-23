/**
 * EWS Template Hub – Backend module JavaScript
 * Handles delete confirmation dialog and color picker sync.
 * External file required for TYPO3 v13 Content Security Policy compliance.
 */
document.addEventListener('DOMContentLoaded', function () {

    // ---- Delete confirmation dialog ----
    var overlay = document.getElementById('ewsth-confirm-overlay');
    var dialog = document.getElementById('ewsth-confirm-dialog');
    var nameEl = document.getElementById('ewsth-confirm-name');

    if (overlay && dialog) {
        function showConfirm(key, name) {
            overlay.classList.add('ewsth-visible');
            dialog.classList.add('ewsth-visible');
            if (nameEl) nameEl.textContent = name;
            document.querySelectorAll('[id^="ewsth-delete-link-"]').forEach(function (el) {
                el.style.display = 'none';
            });
            var link = document.getElementById('ewsth-delete-link-' + key);
            if (link) link.style.display = '';
        }

        function hideConfirm() {
            overlay.classList.remove('ewsth-visible');
            dialog.classList.remove('ewsth-visible');
        }

        document.querySelectorAll('[data-ewsth-delete-key]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                showConfirm(
                    btn.getAttribute('data-ewsth-delete-key'),
                    btn.getAttribute('data-ewsth-delete-name')
                );
            });
        });

        overlay.addEventListener('click', hideConfirm);
        var cancelBtn = document.getElementById('ewsth-cancel-btn');
        if (cancelBtn) cancelBtn.addEventListener('click', hideConfirm);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') hideConfirm();
        });
    }

    // ---- Color picker <-> hex input sync ----
    document.querySelectorAll('.ewsth-color-row').forEach(function (row) {
        var colorInput = row.querySelector('input[type="color"]');
        var hexInput = row.querySelector('input[type="text"]');
        if (colorInput && hexInput) {
            // Init: sync color picker from hex input value (Fluid fallback)
            if (hexInput.value && /^#[0-9a-fA-F]{6}$/.test(hexInput.value)) {
                colorInput.value = hexInput.value;
            }
            colorInput.addEventListener('input', function () {
                hexInput.value = colorInput.value;
            });
            hexInput.addEventListener('input', function () {
                if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value)) {
                    colorInput.value = hexInput.value;
                }
            });
        }
    });

});
