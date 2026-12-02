-- Runs only on a fresh data volume (docker-entrypoint-initdb.d).
CREATE TABLE IF NOT EXISTS ingredients (
    id                   SERIAL PRIMARY KEY,
    user_id              INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    name                 VARCHAR(120) NOT NULL,
    quantity             NUMERIC(10, 2) NOT NULL DEFAULT 1 CHECK (quantity > 0),
    unit                 VARCHAR(20) NOT NULL DEFAULT 'pcs',
    storage              VARCHAR(50) NOT NULL DEFAULT 'Fridge',
    category             VARCHAR(50) NOT NULL DEFAULT 'Other',
    expires_on           DATE,
    low_stock_threshold  NUMERIC(10, 2),
    created_at           TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX IF NOT EXISTS ingredients_user_idx ON ingredients (user_id);

-- Demo pantries. Dates are relative to the install day, so the demo
-- always makes sense: admin gets a full pantry, marcin a small starter
-- set that shows off substitute matching on the recipes page.
WITH demo AS (SELECT id, email FROM users WHERE email IN ('admin@admin.com', 'marcin@marcin.com'))
INSERT INTO ingredients (user_id, name, quantity, unit, storage, category, expires_on, low_stock_threshold)
SELECT demo.id, v.name, v.quantity, v.unit, v.storage, v.category,
       CURRENT_DATE + v.expires_in_days, v.low_stock_threshold
FROM (VALUES
        -- admin@admin.com: full demo pantry
        ('admin@admin.com', 'Greek yogurt',     2,   'pcs',    'Fridge',       'Dairy',   3,    NULL),
        ('admin@admin.com', 'Baby spinach',     1,   'bag',    'Fridge',       'Produce', 1,    NULL),
        ('admin@admin.com', 'Sourdough bread',  0.5, 'loaf',   'Bread bin',    'Bakery',  2,    NULL),
        ('admin@admin.com', 'Cherry tomatoes',  300, 'g',      'Fridge',       'Produce', 4,    NULL),
        ('admin@admin.com', 'Feta cheese',      150, 'g',      'Fridge',       'Dairy',   5,    NULL),
        ('admin@admin.com', 'Penne pasta',      500, 'g',      'Dry cupboard', 'Pantry',  365,  NULL),
        ('admin@admin.com', 'Milk',             1,   'carton', 'Fridge',       'Dairy',   -1,   NULL),
        ('admin@admin.com', 'Olive oil',        100, 'ml',     'Dry cupboard', 'Pantry',  540,  250),
        ('admin@admin.com', 'Basmati rice',     150, 'g',      'Dry cupboard', 'Pantry',  400,  500),
        ('admin@admin.com', 'Eggs',             2,   'pcs',    'Fridge',       'Produce', 12,   4),
        -- marcin@marcin.com: starter pantry with near-matches for the recipes
        ('marcin@marcin.com', 'Tomatoes',       6,   'pcs',    'Fridge',       'Produce', 3,    NULL),
        ('marcin@marcin.com', 'Eggs',           6,   'pcs',    'Fridge',       'Produce', 10,   4),
        ('marcin@marcin.com', 'Olive oil',      500, 'ml',     'Dry cupboard', 'Pantry',  540,  250),
        ('marcin@marcin.com', 'Wholegrain bread', 1, 'loaf',   'Bread bin',    'Bakery',  2,    NULL),
        ('marcin@marcin.com', 'Greek yogurt',   1,   'tub',    'Fridge',       'Dairy',   6,    NULL),
        ('marcin@marcin.com', 'Onion',          3,   'pcs',    'Pantry',       'Produce', 20,   NULL)
     ) AS v(email, name, quantity, unit, storage, category, expires_in_days, low_stock_threshold)
JOIN demo ON demo.email = v.email;
