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

-- Demo pantry for the default development account (admin@admin.com).
-- Dates are relative to the install day, so the demo always makes sense.
WITH admin AS (SELECT id FROM users WHERE email = 'admin@admin.com')
INSERT INTO ingredients (user_id, name, quantity, unit, storage, category, expires_on, low_stock_threshold)
SELECT admin.id, v.name, v.quantity, v.unit, v.storage, v.category,
       CURRENT_DATE + v.expires_in_days, v.low_stock_threshold
FROM admin,
     (VALUES
        ('Greek yogurt',     2,   'pcs',  'Top shelf',     'Dairy',   0,    NULL),
        ('Baby spinach',     1,   'bag',  'Bottom shelf',  'Produce', 1,    NULL),
        ('Sourdough bread',  0.5, 'loaf', 'Bread bin',     'Bakery',  2,    NULL),
        ('Cherry tomatoes',  300, 'g',    'Fridge',        'Produce', 4,    NULL),
        ('Feta cheese',      150, 'g',    'Top shelf',     'Dairy',   5,    NULL),
        ('Penne pasta',      500, 'g',    'Dry cupboard',  'Pantry',  365,  NULL),
        ('Milk',             1,   'carton', 'Fridge',      'Dairy',   -1,   NULL),
        ('Olive oil',        100, 'ml',   'Dry cupboard',  'Pantry',  540,  250),
        ('Basmati rice',     150, 'g',    'Dry cupboard',  'Pantry',  400,  500),
        ('Eggs',             2,   'pcs',  'Fridge',        'Produce', 12,   4)
     ) AS v(name, quantity, unit, storage, category, expires_in_days, low_stock_threshold);
