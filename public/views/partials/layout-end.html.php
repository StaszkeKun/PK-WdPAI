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
                var button = document.querySelector('.theme-toggle');
                if (!button) {
                    return;
                }

                var sync = function () {
                    var dark = root.dataset.theme === 'dark';
                    button.setAttribute('aria-pressed', String(dark));
                    button.title = dark ? 'Switch to light theme' : 'Switch to dark theme';
                };

                sync();

                button.addEventListener('click', function () {
                    var dark = root.dataset.theme !== 'dark';
                    root.dataset.theme = dark ? 'dark' : 'light';
                    try {
                        localStorage.setItem('thyme-theme', dark ? 'dark' : 'light');
                    } catch (e) {}
                    sync();
                });
            })();
        </script>
    </div>
</body>
</html>
