<?php
/**
 * Closes the shared layout opened in layout-start.html.php and adds the
 * mobile bottom navigation, so every page gets it automatically.
 */
?>
                    </div>
                </main>
            </div>
        </div>
        <?php require __DIR__ . '/mobile-nav.html.php'; ?>
        <script>
            (function () {
                var root = document.documentElement;

                // Profile popover: opens on avatar click, closes on outside
                // click, Escape or after choosing an action.
                var profileMenu = document.querySelector('[data-profile-menu]');
                if (profileMenu) {
                    var toggle = profileMenu.querySelector('[data-profile-toggle]');
                    var popover = profileMenu.querySelector('[data-profile-popover]');

                    var setProfileOpen = function (open) {
                        profileMenu.classList.toggle('is-open', open);
                        popover.hidden = !open;
                        toggle.setAttribute('aria-expanded', String(open));
                    };

                    toggle.addEventListener('click', function () {
                        setProfileOpen(popover.hidden);
                    });

                    document.addEventListener('click', function (event) {
                        if (popover.hidden || profileMenu.contains(event.target)) {
                            return;
                        }
                        setProfileOpen(false);
                    });

                    document.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape' && !popover.hidden) {
                            setProfileOpen(false);
                            toggle.focus();
                        }
                    });

                    popover.querySelector('a').addEventListener('click', function () {
                        setProfileOpen(false);
                    });
                }

                // Row option menus (pantry table): one open at a time,
                // close on outside click.
                var rowMenus = Array.prototype.slice.call(document.querySelectorAll('[data-row-menu]'));
                rowMenus.forEach(function (menu) {
                    menu.addEventListener('toggle', function () {
                        if (!menu.open) {
                            return;
                        }
                        rowMenus.forEach(function (other) {
                            if (other !== menu) {
                                other.open = false;
                            }
                        });
                    });
                });
                document.addEventListener('click', function (event) {
                    rowMenus.forEach(function (menu) {
                        if (menu.open && !menu.contains(event.target)) {
                            menu.open = false;
                        }
                    });
                });

                var setup = function (selector, key, attribute) {
                    var button = document.querySelector(selector);
                    if (!button) {
                        return;
                    }

                    var read = function () {
                        return attribute === 'contrast'
                            ? root.dataset.contrast === 'high'
                            : root.dataset.theme === 'dark';
                    };

                    var sync = function () {
                        var on = read();
                        button.setAttribute('aria-pressed', String(on));
                        if (attribute === 'contrast') {
                            button.title = on ? 'Switch to standard contrast' : 'Switch to WCAG high-contrast mode';
                        } else {
                            button.title = on ? 'Switch to light theme' : 'Switch to dark theme';
                        }
                    };

                    sync();

                    button.addEventListener('click', function () {
                        if (attribute === 'contrast') {
                            var on = root.dataset.contrast !== 'high';
                            root.dataset.contrast = on ? 'high' : 'normal';
                            try { localStorage.setItem(key, on ? 'high' : 'normal'); } catch (e) {}
                        } else {
                            var dark = root.dataset.theme !== 'dark';
                            root.dataset.theme = dark ? 'dark' : 'light';
                            try { localStorage.setItem(key, dark ? 'dark' : 'light'); } catch (e) {}
                        }
                        sync();
                    });
                };

                setup('.theme-toggle:not(.theme-toggle--a11y)', 'thyme-theme', 'theme');
                setup('.theme-toggle--a11y', 'thyme-contrast', 'contrast');
            })();
        </script>
    </div>
</body>
</html>
