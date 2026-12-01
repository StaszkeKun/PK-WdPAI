-- Runs only on a fresh data volume (docker-entrypoint-initdb.d).
CREATE TABLE IF NOT EXISTS users (
    id          SERIAL PRIMARY KEY,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    name        VARCHAR(120) NOT NULL,
    created_at  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- Default development account: admin@admin.com / adminadmin
INSERT INTO users (email, password, name)
VALUES ('admin@admin.com', '$2y$10$TXDA.YGESycqn9CprJSGa.Io4vwJTVS84zArR.Rt8om4oYiM/6Uwy', 'admin');
