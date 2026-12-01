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
