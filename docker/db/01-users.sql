-- Runs only on a fresh data volume (docker-entrypoint-initdb.d).
CREATE TABLE IF NOT EXISTS users (
    id          SERIAL PRIMARY KEY,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    name        VARCHAR(120) NOT NULL,
    created_at  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- Demo accounts.
INSERT INTO users (email, password, name) VALUES
    ('admin@admin.com',  '$2y$10$C/otFp.GM8S0F1EqkcwLBugedczHhcdhjpK5llq5NBAIp6N4173bW', 'admin admiński'),
    ('marcin@marcin.com', '$2y$10$LuXLUBl9fYUhqyBFiKn4DeWxUoF0vmmyY3HtjCMWdgfdQ53sf82ni', 'marcin');
