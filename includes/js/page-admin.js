(function () {

    function initCcMetaPopovers() {

        var wrappers = document.querySelectorAll('[data-cc-popover-wrapper]');
        if (!wrappers.length) {
            return;
        }

        function closeAllPopovers(exceptWrapper) {

            wrappers.forEach(function (item) {
                if (item === exceptWrapper) {
                    return;
                }
                var box = item.querySelector('.cc-popover-box');
                var btn = item.querySelector('.cc-popover-trigger');
                if (box && !box.hidden) {
                    box.hidden = true;
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        wrappers.forEach(function (wrapper) {

            var trigger = wrapper.querySelector('.cc-popover-trigger');
            var triggerText = wrapper.querySelector('.cc-trigger-text');
            var popover = wrapper.querySelector('.cc-popover-box');
            var closeBtn = wrapper.querySelector('.cc-popover-close');
            var input = wrapper.querySelector('.cc-popover-input');
            var placeholder = wrapper.getAttribute('data-placeholder');

            function openPopover() {

                closeAllPopovers(wrapper);

                var rowRect = wrapper.getBoundingClientRect();
                var sidebar = wrapper.closest('.interface-interface-skeleton__sidebar, #postbox-container-1, .postbox');
                var anchorLeft = sidebar ? sidebar.getBoundingClientRect().left : rowRect.left;
                var popWidth = 280;
                var gap = 16;

                var left = anchorLeft - popWidth - gap;
                var top = rowRect.top - 12;

                if (left < 16) {
                    left = Math.max(16, window.innerWidth - popWidth - 16);
                    top = rowRect.bottom + 6;
                }

                popover.style.top = Math.max(40, top) + 'px';
                popover.style.left = left + 'px';
                popover.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                input.focus();
            }

            function closePopover() {

                popover.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            }

            wrapper.addEventListener('click', function (e) {

                if (popover.contains(e.target)) {
                    return;
                }
                e.stopPropagation();
                if (popover.hidden) {
                    openPopover();
                } else {
                    closePopover();
                }
            });

            closeBtn.addEventListener('click', function (e) {

                e.stopPropagation();
                closePopover();
            });

            input.addEventListener('input', function () {

                var val = input.value.trim();
                if (val) {
                    triggerText.textContent = val;
                    triggerText.classList.remove('is-empty');
                } else {
                    triggerText.textContent = placeholder;
                    triggerText.classList.add('is-empty');
                }
            });

            if (input.tagName === 'INPUT') {

                input.addEventListener('keydown', function (e) {

                    if (e.key === 'Enter') {
                        e.preventDefault();
                        closePopover();
                    }
                });
            }

            document.addEventListener('click', function (e) {

                if (!popover.hidden && !wrapper.contains(e.target)) {
                    closePopover();
                }
            });

            document.addEventListener('keydown', function (e) {
                
                if (e.key === 'Escape' && !popover.hidden) {
                    closePopover();
                }
            });
        });

        window.addEventListener('resize', function () {
            closeAllPopovers(null);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCcMetaPopovers);
    } else {
        initCcMetaPopovers();
    }
})();

