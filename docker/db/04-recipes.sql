-- Runs only on a fresh data volume (docker-entrypoint-initdb.d).
-- Recipes with cuisines, tags, ingredients and steps, designed for
-- pantry-based matching (see 03-ingredient-catalog.sql).

CREATE TABLE IF NOT EXISTS tags (
    id    SERIAL PRIMARY KEY,
    slug  VARCHAR(60) NOT NULL UNIQUE,
    name  VARCHAR(60) NOT NULL
);

CREATE TABLE IF NOT EXISTS recipes (
    id            SERIAL PRIMARY KEY,
    user_id       INTEGER REFERENCES users(id) ON DELETE CASCADE,
    title         VARCHAR(160) NOT NULL,
    description   TEXT,
    time_minutes  INTEGER,
    servings      INTEGER,
    is_example    BOOLEAN NOT NULL DEFAULT false,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- user_id NULL marks a shared example recipe visible on every account.
CREATE INDEX IF NOT EXISTS recipes_user_idx ON recipes (user_id);

CREATE TABLE IF NOT EXISTS recipe_tags (
    recipe_id  INTEGER NOT NULL REFERENCES recipes(id) ON DELETE CASCADE,
    tag_id     INTEGER NOT NULL REFERENCES tags(id) ON DELETE CASCADE,
    PRIMARY KEY (recipe_id, tag_id)
);

CREATE TABLE IF NOT EXISTS recipe_ingredients (
    id         SERIAL PRIMARY KEY,
    recipe_id  INTEGER NOT NULL REFERENCES recipes(id) ON DELETE CASCADE,
    name       VARCHAR(120) NOT NULL,
    quantity   VARCHAR(60),
    catalog_ingredient_id INTEGER REFERENCES catalog_ingredients(id)
);

CREATE TABLE IF NOT EXISTS recipe_steps (
    recipe_id    INTEGER NOT NULL REFERENCES recipes(id) ON DELETE CASCADE,
    position     SMALLINT NOT NULL,
    instruction  TEXT NOT NULL,
    PRIMARY KEY (recipe_id, position)
);

CREATE INDEX IF NOT EXISTS recipe_ingredients_recipe_idx ON recipe_ingredients (recipe_id);
-- Used for matching recipe ingredients against pantry item names.
CREATE INDEX IF NOT EXISTS recipe_ingredients_name_idx ON recipe_ingredients (LOWER(name));
CREATE INDEX IF NOT EXISTS ingredients_name_lower_idx ON ingredients (LOWER(name));

CREATE TABLE IF NOT EXISTS cuisines (
    id    SERIAL PRIMARY KEY,
    slug  VARCHAR(60) NOT NULL UNIQUE,
    name  VARCHAR(60) NOT NULL
);

ALTER TABLE recipes ADD COLUMN IF NOT EXISTS cuisine_id INTEGER REFERENCES cuisines(id);

INSERT INTO cuisines (slug, name) VALUES
    ('italian', 'Italian'),
    ('polish', 'Polish'),
    ('asian', 'Asian'),
    ('mediterranean', 'Mediterranean')
ON CONFLICT (slug) DO NOTHING;

INSERT INTO tags (slug, name) VALUES
    ('vegetarian', 'Vegetarian'),
    ('one-pot', 'One-pot')
ON CONFLICT (slug) DO NOTHING;

INSERT INTO recipes (title, description, time_minutes, servings, is_example, cuisine_id)
SELECT v.title, v.description, v.time_minutes, v.servings, true, c.id
FROM (VALUES
    ('Creamy spinach & feta pasta',
     'Wilted spinach and feta make a silky no-cream sauce for pantry pasta — done before the pot even looks like washing up.',
     20, 4, 'italian'),
    ('Tomato & egg skillet',
     'Bursting cherry tomatoes with eggs cooked right in the pan. Breakfast, lunch or a very good dinner.',
     25, 2, 'mediterranean'),
    ('Everything fried rice',
     'The leftovers reset: day-old rice, whatever vegetables are left, eggs and soy sauce.',
     15, 2, 'asian'),
    ('Yogurt flatbreads',
     'Two-ingredient-dough flatbreads with no yeast and no waiting. Perfect for mopping up the skillet recipes.',
     25, 4, 'mediterranean'),
    ('Chickpea & spinach curry',
     'A store-cupboard curry that tastes like it simmered all afternoon — tinned chickpeas doing the heavy lifting.',
     30, 4, 'asian'),
    ('Mushroom & parmesan risotto',
     'Slow-stirred rice with golden mushrooms and plenty of parmesan. Comfort in a bowl.',
     40, 4, 'italian'),
    ('Halloumi & vegetable traybake',
     'Everything on one tray, into the oven, and the crispy salty cheese does the rest.',
     35, 4, 'mediterranean'),
    ('Nalesniki (Polish pancakes)',
     'Thin, delicate pancakes from every Polish childhood — roll them with jam, twarog or whatever the fruit bowl offers.',
     30, 4, 'polish')
) AS v(title, description, time_minutes, servings, cuisine_slug)
JOIN cuisines c ON c.slug = v.cuisine_slug;

INSERT INTO recipe_ingredients (recipe_id, name, quantity, catalog_ingredient_id)
SELECT r.id, v.name, v.quantity, ci.id
FROM (VALUES
        ('Creamy spinach & feta pasta', 'Penne pasta',     '400 g'),
        ('Creamy spinach & feta pasta', 'Baby spinach',    '100 g'),
        ('Creamy spinach & feta pasta', 'Feta cheese',     '150 g'),
        ('Creamy spinach & feta pasta', 'Olive oil',       '2 tbsp'),
        ('Creamy spinach & feta pasta', 'Garlic',          '2 cloves'),
        ('Creamy spinach & feta pasta', 'Lemon',           '1'),
        ('Creamy spinach & feta pasta', 'Salt & pepper',   'to taste'),
        ('Tomato & egg skillet',        'Cherry tomatoes', '400 g'),
        ('Tomato & egg skillet',        'Eggs',            '4'),
        ('Tomato & egg skillet',        'Onion',           '1'),
        ('Tomato & egg skillet',        'Garlic',          '1 clove'),
        ('Tomato & egg skillet',        'Smoked paprika',  '1 tsp'),
        ('Tomato & egg skillet',        'Olive oil',       '1 tbsp'),
        ('Tomato & egg skillet',        'Crusty bread',    'to serve'),
        ('Everything fried rice',       'Basmati rice',    '300 g, cooked'),
        ('Everything fried rice',       'Eggs',            '2'),
        ('Everything fried rice',       'Olive oil',       '2 tbsp'),
        ('Everything fried rice',       'Garlic',          '2 cloves'),
        ('Everything fried rice',       'Frozen peas & carrots', '150 g'),
        ('Everything fried rice',       'Soy sauce',       '2 tbsp'),
        ('Everything fried rice',       'Spring onion',    '2, sliced'),
        ('Yogurt flatbreads',           'Greek yogurt',    '250 g'),
        ('Yogurt flatbreads',           'Flour',           '250 g'),
        ('Yogurt flatbreads',           'Baking powder',   '2 tsp'),
        ('Yogurt flatbreads',           'Salt',            '0.5 tsp'),
        ('Yogurt flatbreads',           'Olive oil',       '1 tbsp, to brush'),
        ('Chickpea & spinach curry',    'Onion',           '1'),
        ('Chickpea & spinach curry',    'Garlic',          '2 cloves'),
        ('Chickpea & spinach curry',    'Curry powder',    '2 tbsp'),
        ('Chickpea & spinach curry',    'Chopped tomatoes','400 g'),
        ('Chickpea & spinach curry',    'Tinned chickpeas','2 x 400 g'),
        ('Chickpea & spinach curry',    'Coconut milk',    '400 ml'),
        ('Chickpea & spinach curry',    'Baby spinach',    '100 g'),
        ('Chickpea & spinach curry',    'Basmati rice',    'to serve'),
        ('Chickpea & spinach curry',    'Salt & pepper',   'to taste'),
        ('Mushroom & parmesan risotto', 'Arborio rice',    '300 g'),
        ('Mushroom & parmesan risotto', 'Mushrooms',       '400 g'),
        ('Mushroom & parmesan risotto', 'Onion',           '1'),
        ('Mushroom & parmesan risotto', 'Garlic',          '2 cloves'),
        ('Mushroom & parmesan risotto', 'Vegetable stock', '1 l'),
        ('Mushroom & parmesan risotto', 'Parmesan',        '60 g'),
        ('Mushroom & parmesan risotto', 'Butter',          '50 g'),
        ('Mushroom & parmesan risotto', 'Olive oil',       '1 tbsp'),
        ('Mushroom & parmesan risotto', 'Salt & pepper',   'to taste'),
        ('Halloumi & vegetable traybake', 'Halloumi',        '225 g'),
        ('Halloumi & vegetable traybake', 'Zucchini',        '2'),
        ('Halloumi & vegetable traybake', 'Bell pepper',     '2'),
        ('Halloumi & vegetable traybake', 'Cherry tomatoes', '250 g'),
        ('Halloumi & vegetable traybake', 'Red onion',       '1'),
        ('Halloumi & vegetable traybake', 'Olive oil',       '3 tbsp'),
        ('Halloumi & vegetable traybake', 'Dried oregano',   '1 tsp'),
        ('Halloumi & vegetable traybake', 'Salt & pepper',   'to taste'),
        ('Nalesniki (Polish pancakes)', 'Flour',           '250 g'),
        ('Nalesniki (Polish pancakes)', 'Milk',            '300 ml'),
        ('Nalesniki (Polish pancakes)', 'Eggs',            '2'),
        ('Nalesniki (Polish pancakes)', 'Sugar',           '1 tbsp'),
        ('Nalesniki (Polish pancakes)', 'Butter',          '30 g, for frying'),
        ('Nalesniki (Polish pancakes)', 'Strawberries',    '200 g, to serve')
     ) AS v(recipe_title, name, quantity)
JOIN recipes r ON r.title = v.recipe_title AND r.user_id IS NULL
LEFT JOIN catalog_ingredients ci ON LOWER(ci.name) = LOWER(v.name);

INSERT INTO recipe_steps (recipe_id, position, instruction)
SELECT r.id, v.position, v.instruction
FROM (VALUES
        ('Creamy spinach & feta pasta', 1,
         'Boil the penne in well-salted water until al dente. Reserve a mug of pasta water, then drain.'),
        ('Creamy spinach & feta pasta', 2,
         'While the pasta cooks, warm the olive oil in a wide pan and soften the garlic for 30 seconds.'),
        ('Creamy spinach & feta pasta', 3,
         'Add the spinach in handfuls and let it wilt, then stir in the feta with a splash of pasta water until it turns saucy.'),
        ('Creamy spinach & feta pasta', 4,
         'Toss in the pasta with the lemon zest and juice, loosening with more pasta water as needed.'),
        ('Creamy spinach & feta pasta', 5,
         'Season with salt and pepper and serve straight away.'),
        ('Tomato & egg skillet', 1,
         'Heat the olive oil in a skillet and soften the onion with the garlic until translucent.'),
        ('Tomato & egg skillet', 2,
         'Add the cherry tomatoes and smoked paprika; cook 8–10 minutes until they burst into a rough sauce.'),
        ('Tomato & egg skillet', 3,
         'Make four wells in the sauce and crack an egg into each.'),
        ('Tomato & egg skillet', 4,
         'Cover and cook 4–5 minutes until the whites are set but the yolks are still soft.'),
        ('Tomato & egg skillet', 5,
         'Season to taste and mop it up with crusty bread.'),
        ('Everything fried rice', 1,
         'If the rice is freshly cooked, spread it out to steam-dry — day-old rice works best.'),
        ('Everything fried rice', 2,
         'Heat half the oil in a wok or large pan and scramble the eggs; set them aside.'),
        ('Everything fried rice', 3,
         'Add the rest of the oil, then the garlic and frozen vegetables; stir-fry for 2 minutes.'),
        ('Everything fried rice', 4,
         'Add the rice, press it against the pan to crisp for a minute, then toss everything together.'),
        ('Everything fried rice', 5,
         'Return the eggs, add the soy sauce, toss well and finish with spring onion.'),
        ('Yogurt flatbreads', 1,
         'Mix the yogurt, flour, baking powder and salt into a soft dough, dusting with more flour if it is sticky.'),
        ('Yogurt flatbreads', 2,
         'Divide into 8 balls and roll each one out to about 15 cm.'),
        ('Yogurt flatbreads', 3,
         'Heat a dry frying pan over medium-high heat — no oil needed.'),
        ('Yogurt flatbreads', 4,
         'Cook each flatbread 1–2 minutes per side until puffed and charred in spots.'),
        ('Yogurt flatbreads', 5,
         'Brush with olive oil and eat warm — perfect for dipping.'),
        ('Chickpea & spinach curry', 1,
         'Soften the onion in a little oil, add the garlic and curry powder and cook for 1 minute until fragrant.'),
        ('Chickpea & spinach curry', 2,
         'Add the chopped tomatoes, coconut milk and drained chickpeas; simmer for 15 minutes.'),
        ('Chickpea & spinach curry', 3,
         'Stir in the spinach and let it wilt into the sauce.'),
        ('Chickpea & spinach curry', 4,
         'Season well and serve over basmati rice.'),
        ('Mushroom & parmesan risotto', 1,
         'Warm the stock in a pot and keep it at a bare simmer.'),
        ('Mushroom & parmesan risotto', 2,
         'Brown the mushrooms in half the butter and oil, set aside.'),
        ('Mushroom & parmesan risotto', 3,
         'Soften the onion and garlic, add the rice and toast for a minute until translucent at the edges.'),
        ('Mushroom & parmesan risotto', 4,
         'Add the stock a ladle at a time, stirring, until the rice is creamy and just cooked — about 18 minutes.'),
        ('Mushroom & parmesan risotto', 5,
         'Beat in the remaining butter, the parmesan and the mushrooms; season and rest for a minute.'),
        ('Halloumi & vegetable traybake', 1,
         'Heat the oven to 220°C. Cut the halloumi and vegetables into chunky pieces.'),
        ('Halloumi & vegetable traybake', 2,
         'Toss everything with the olive oil, oregano, salt and pepper on a large tray.'),
        ('Halloumi & vegetable traybake', 3,
         'Roast for 25 minutes, turning once, until the edges are charred and the cheese is golden.'),
        ('Halloumi & vegetable traybake', 4,
         'Squeeze over lemon if you have one and serve straight from the tray.'),
        ('Nalesniki (Polish pancakes)', 1,
         'Blend the flour, milk, eggs, sugar and a pinch of salt into a smooth thin batter; rest 10 minutes.'),
        ('Nalesniki (Polish pancakes)', 2,
         'Heat a lightly buttered pan over medium heat.'),
        ('Nalesniki (Polish pancakes)', 3,
         'Pour in a thin ladle of batter, swirl to coat, and cook until the edges lift — about 1 minute.'),
        ('Nalesniki (Polish pancakes)', 4,
         'Flip and cook the other side until lightly golden. Repeat with the rest of the batter.'),
        ('Nalesniki (Polish pancakes)', 5,
         'Spread with jam or twarog, roll up, and dust with sugar. Serve with strawberries.')
     ) AS v(recipe_title, position, instruction)
JOIN recipes r ON r.title = v.recipe_title AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian', 'one-pot'])
WHERE r.title = 'Creamy spinach & feta pasta' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian', 'one-pot'])
WHERE r.title = 'Tomato & egg skillet' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian', 'one-pot'])
WHERE r.title = 'Everything fried rice' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian'])
WHERE r.title = 'Yogurt flatbreads' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian', 'one-pot'])
WHERE r.title = 'Chickpea & spinach curry' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian', 'one-pot'])
WHERE r.title = 'Mushroom & parmesan risotto' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian'])
WHERE r.title = 'Halloumi & vegetable traybake' AND r.user_id IS NULL;

INSERT INTO recipe_tags (recipe_id, tag_id)
SELECT r.id, t.id
FROM recipes r
JOIN tags t ON t.slug = ANY (ARRAY['vegetarian'])
WHERE r.title = 'Nalesniki (Polish pancakes)' AND r.user_id IS NULL;

-- Link recipe ingredients to the catalog by canonical name.
UPDATE recipe_ingredients ri
SET catalog_ingredient_id = ci.id
FROM catalog_ingredients ci
WHERE ri.catalog_ingredient_id IS NULL
  AND LOWER(ri.name) = LOWER(ci.name);
