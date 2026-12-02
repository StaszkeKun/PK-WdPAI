-- Runs on a fresh data volume (after 01-03) and is safe to re-run.
-- Ingredient taxonomy: catalog ingredients sit in a family ("short pasta")
-- which may belong to a top category ("pasta"). Pantry items and recipe
-- ingredients link into the catalog; match quality = tree distance
-- (exact > same family > same top category > fuzzy text fallback).

CREATE TABLE IF NOT EXISTS ingredient_categories (
    id         SERIAL PRIMARY KEY,
    slug       VARCHAR(60) NOT NULL UNIQUE,
    name       VARCHAR(60) NOT NULL,
    parent_id  INTEGER REFERENCES ingredient_categories(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS catalog_ingredients (
    id           SERIAL PRIMARY KEY,
    name         VARCHAR(120) NOT NULL UNIQUE,
    category_id  INTEGER NOT NULL REFERENCES ingredient_categories(id)
);

CREATE TABLE IF NOT EXISTS catalog_aliases (
    id                      SERIAL PRIMARY KEY,
    alias                   VARCHAR(120) NOT NULL,
    catalog_ingredient_id   INTEGER NOT NULL REFERENCES catalog_ingredients(id) ON DELETE CASCADE
);

CREATE UNIQUE INDEX IF NOT EXISTS catalog_aliases_alias_idx ON catalog_aliases (LOWER(alias));

-- recipe_ingredients.catalog_ingredient_id is created in 04-recipes.sql,
-- which runs after this file (and after catalog_ingredients exists).
ALTER TABLE ingredients ADD COLUMN IF NOT EXISTS catalog_ingredient_id INTEGER REFERENCES catalog_ingredients(id);

-- Top categories. Deliberately narrow: two families share a top only when
-- swapping across them is plausible (e.g. any pasta for pasta). Everything
-- else is its own top, so unrelated ingredients never match.
INSERT INTO ingredient_categories (slug, name)
VALUES
    ('pasta', 'Pasta'),
    ('grains', 'Rice & grains'),
    ('cheese', 'Cheese'),
    ('dairy-eggs', 'Dairy & eggs'),
    ('meat-fish', 'Meat & fish'),
    ('seasonings', 'Seasonings & sauces'),
    ('baking', 'Baking'),
    ('tinned', 'Tinned & jars')
ON CONFLICT (slug) DO NOTHING;

-- Families (level 2) under their top category; NULL parent = own top.
INSERT INTO ingredient_categories (slug, name, parent_id)
SELECT v.slug, v.name, parent.id
FROM (VALUES
        ('short-pasta',  'Short pasta',   'pasta'),
        ('long-pasta',   'Long pasta',    'pasta'),
        ('noodles',      'Asian noodles', 'pasta'),
        ('rice',         'Rice',          'grains'),
        ('other-grains', 'Other grains',  'grains'),
        ('fresh-cheese', 'Fresh & soft cheese', 'cheese'),
        ('hard-cheese',  'Hard cheese',   'cheese'),
        ('blue-cheese',  'Blue cheese',   'cheese'),
        ('eggs-f',       'Eggs',          'dairy-eggs'),
        ('milk-f',       'Milk',          'dairy-eggs'),
        ('yogurt-f',     'Yogurt',        'dairy-eggs'),
        ('cream-f',      'Cream',         'dairy-eggs'),
        ('butter-f',     'Butter',        'dairy-eggs'),
        ('poultry',      'Poultry',       'meat-fish'),
        ('beef-f',       'Beef',          'meat-fish'),
        ('pork-f',       'Pork & cured',  'meat-fish'),
        ('fish-f',       'Fish',          'meat-fish'),
        ('spices',       'Spices',        'seasonings'),
        ('herbs-f',      'Dried herbs',   'seasonings'),
        ('sauces',       'Sauces',        'seasonings'),
        ('salt-pepper',  'Salt & pepper', 'seasonings'),
        ('sweeteners',   'Sweeteners',    'seasonings'),
        ('vinegar-f',    'Vinegar',       'seasonings'),
        ('flour-f',      'Flour',         'baking'),
        ('leaveners',    'Baking powder & soda', 'baking'),
        ('leafy-greens', 'Leafy greens',  NULL),
        ('tomatoes-f',   'Tomatoes',      NULL),
        ('allium',       'Onion & garlic', NULL),
        ('citrus',       'Citrus fruit',  NULL),
        ('fruiting-veg', 'Fruiting vegetables', NULL),
        ('root-veg',     'Root vegetables', NULL),
        ('legumes-f',    'Legumes',       NULL),
        ('fungi',        'Mushrooms',     NULL),
        ('herbs-fresh',  'Fresh herbs',   NULL),
        ('fruit-f',      'Fruit',         NULL),
        ('avocado-f',    'Avocado',       NULL),
        ('bread-f',      'Bread',         NULL),
        ('oils',         'Oils',          NULL),
        ('stock-f',      'Stock',         NULL),
        ('nuts-f',       'Nuts & seeds',  NULL),
        ('frozen-veg',   'Frozen vegetables', NULL),
        ('frozen-fruit', 'Frozen fruit',  NULL)
     ) AS v(slug, name, parent_slug)
LEFT JOIN ingredient_categories parent ON parent.slug = v.parent_slug
ON CONFLICT (slug) DO NOTHING;

-- Canonical catalog ingredients, each in a family.
INSERT INTO catalog_ingredients (name, category_id)
SELECT v.name, family.id
FROM (VALUES
        -- Pasta
        ('Penne pasta',           'short-pasta'),
        ('Fusilli',               'short-pasta'),
        ('Rigatoni',              'short-pasta'),
        ('Macaroni',              'short-pasta'),
        ('Farfalle',              'short-pasta'),
        ('Conchiglie',            'short-pasta'),
        ('Spaghetti',             'long-pasta'),
        ('Linguine',              'long-pasta'),
        ('Fettuccine',            'long-pasta'),
        ('Tagliatelle',           'long-pasta'),
        ('Rice noodles',          'noodles'),
        ('Egg noodles',           'noodles'),
        -- Rice & grains
        ('Basmati rice',          'rice'),
        ('Jasmine rice',          'rice'),
        ('Arborio rice',          'rice'),
        ('Brown rice',            'rice'),
        ('Quinoa',                'other-grains'),
        ('Couscous',              'other-grains'),
        ('Bulgur',                'other-grains'),
        ('Porridge oats',         'other-grains'),
        -- Cheese
        ('Feta cheese',           'fresh-cheese'),
        ('Mozzarella',            'fresh-cheese'),
        ('Ricotta',               'fresh-cheese'),
        ('Cottage cheese',        'fresh-cheese'),
        ('Halloumi',              'fresh-cheese'),
        ('Parmesan',              'hard-cheese'),
        ('Cheddar',               'hard-cheese'),
        ('Gouda',                 'hard-cheese'),
        ('Blue cheese',           'blue-cheese'),
        -- Dairy & eggs
        ('Eggs',                  'eggs-f'),
        ('Milk',                  'milk-f'),
        ('Greek yogurt',          'yogurt-f'),
        ('Natural yogurt',        'yogurt-f'),
        ('Double cream',          'cream-f'),
        ('Creme fraiche',         'cream-f'),
        ('Butter',                'butter-f'),
        -- Meat & fish
        ('Chicken breast',        'poultry'),
        ('Chicken thighs',        'poultry'),
        ('Minced beef',           'beef-f'),
        ('Beef steak',            'beef-f'),
        ('Bacon',                 'pork-f'),
        ('Ham',                   'pork-f'),
        ('Chorizo',               'pork-f'),
        ('Salmon',                'fish-f'),
        ('Cod',                   'fish-f'),
        ('Tuna',                  'fish-f'),
        -- Produce: leafy greens
        ('Baby spinach',          'leafy-greens'),
        ('Spinach',               'leafy-greens'),
        ('Kale',                  'leafy-greens'),
        ('Lettuce',               'leafy-greens'),
        ('Rocket',                'leafy-greens'),
        -- Produce: tomatoes
        ('Cherry tomatoes',       'tomatoes-f'),
        ('Tomatoes',              'tomatoes-f'),
        -- Produce: allium
        ('Garlic',                'allium'),
        ('Onion',                 'allium'),
        ('Red onion',             'allium'),
        ('Spring onion',          'allium'),
        ('Shallots',              'allium'),
        ('Leek',                  'allium'),
        -- Produce: citrus
        ('Lemon',                 'citrus'),
        ('Lime',                  'citrus'),
        ('Orange',                'citrus'),
        -- Produce: fruiting vegetables
        ('Zucchini',              'fruiting-veg'),
        ('Bell pepper',           'fruiting-veg'),
        ('Eggplant',              'fruiting-veg'),
        ('Cucumber',              'fruiting-veg'),
        -- Produce: root vegetables
        ('Carrots',               'root-veg'),
        ('Potatoes',              'root-veg'),
        ('Sweet potato',          'root-veg'),
        ('Beetroot',              'root-veg'),
        -- Produce: legumes
        ('Chickpeas',             'legumes-f'),
        ('Kidney beans',          'legumes-f'),
        ('Lentils',               'legumes-f'),
        ('Green beans',           'legumes-f'),
        ('Peas',                  'legumes-f'),
        -- Produce: mushrooms
        ('Mushrooms',             'fungi'),
        ('Portobello mushrooms',  'fungi'),
        -- Produce: fresh herbs
        ('Basil',                 'herbs-fresh'),
        ('Parsley',               'herbs-fresh'),
        ('Coriander',             'herbs-fresh'),
        ('Mint',                  'herbs-fresh'),
        ('Rosemary',              'herbs-fresh'),
        ('Thyme',                 'herbs-fresh'),
        -- Fruit
        ('Apples',                'fruit-f'),
        ('Bananas',               'fruit-f'),
        ('Strawberries',          'fruit-f'),
        ('Blueberries',           'fruit-f'),
        ('Avocado',               'avocado-f'),
        -- Bakery
        ('Crusty bread',          'bread-f'),
        ('Sourdough bread',       'bread-f'),
        ('Wholegrain bread',      'bread-f'),
        ('Pita bread',            'bread-f'),
        ('Tortillas',             'bread-f'),
        -- Grains of the kitchen: oils, stock, nuts
        ('Olive oil',             'oils'),
        ('Vegetable oil',         'oils'),
        ('Sesame oil',            'oils'),
        ('Vegetable stock',       'stock-f'),
        ('Chicken stock',         'stock-f'),
        ('Walnuts',               'nuts-f'),
        ('Almonds',               'nuts-f'),
        ('Sunflower seeds',       'nuts-f'),
        -- Seasonings & sauces
        ('Smoked paprika',        'spices'),
        ('Cumin',                 'spices'),
        ('Cinnamon',              'spices'),
        ('Chilli flakes',         'spices'),
        ('Curry powder',          'spices'),
        ('Dried oregano',         'herbs-f'),
        ('Dried thyme',           'herbs-f'),
        ('Bay leaves',            'herbs-f'),
        ('Soy sauce',             'sauces'),
        ('Hot sauce',             'sauces'),
        ('Tomato paste',          'sauces'),
        ('Ketchup',               'sauces'),
        ('Mustard',               'sauces'),
        ('Salt',                  'salt-pepper'),
        ('Black pepper',          'salt-pepper'),
        ('Salt & pepper',         'salt-pepper'),
        ('Sugar',                 'sweeteners'),
        ('Brown sugar',           'sweeteners'),
        ('Honey',                 'sweeteners'),
        ('Maple syrup',           'sweeteners'),
        ('Vinegar',               'vinegar-f'),
        ('Balsamic vinegar',      'vinegar-f'),
        -- Baking
        ('Flour',                 'flour-f'),
        ('Wholemeal flour',       'flour-f'),
        ('Baking powder',         'leaveners'),
        ('Baking soda',           'leaveners'),
        ('Yeast',                 'leaveners'),
        -- Tinned & jars
        ('Chopped tomatoes',      'tinned'),
        ('Coconut milk',          'tinned'),
        ('Tinned chickpeas',      'tinned'),
        ('Tinned kidney beans',   'tinned'),
        ('Tinned tuna',           'tinned'),
        -- Frozen
        ('Frozen peas & carrots', 'frozen-veg'),
        ('Frozen spinach',        'frozen-veg'),
        ('Frozen peas',           'frozen-veg'),
        ('Frozen berries',        'frozen-fruit')
     ) AS v(name, family_slug)
JOIN ingredient_categories family ON family.slug = v.family_slug
ON CONFLICT (name) DO NOTHING;

-- Free-text aliases that resolve to a catalog ingredient.
INSERT INTO catalog_aliases (alias, catalog_ingredient_id)
SELECT v.alias, ci.id
FROM (VALUES
        ('penne',            'Penne pasta'),
        ('pennette',         'Penne pasta'),
        ('fusilli',          'Fusilli'),
        ('rotini',           'Fusilli'),
        ('rigatoni',         'Rigatoni'),
        ('macaroni',         'Macaroni'),
        ('spaghetti',        'Spaghetti'),
        ('linguine',         'Linguine'),
        ('fettuccine',       'Fettuccine'),
        ('tagliatelle',      'Tagliatelle'),
        ('noodles',          'Egg noodles'),
        ('rice',             'Basmati rice'),
        ('jasmine rice',     'Jasmine rice'),
        ('risotto rice',     'Arborio rice'),
        ('oats',             'Porridge oats'),
        ('porridge',         'Porridge oats'),
        ('quinoa',           'Quinoa'),
        ('couscous',         'Couscous'),
        ('feta',             'Feta cheese'),
        ('mozzarella',       'Mozzarella'),
        ('ricotta',          'Ricotta'),
        ('halloumi',         'Halloumi'),
        ('parmesan',         'Parmesan'),
        ('parmigiano',       'Parmesan'),
        ('cheddar',          'Cheddar'),
        ('gouda',            'Gouda'),
        ('egg',              'Eggs'),
        ('milk',             'Milk'),
        ('yogurt',           'Greek yogurt'),
        ('yoghurt',          'Greek yogurt'),
        ('greek yoghurt',    'Greek yogurt'),
        ('cream',            'Double cream'),
        ('creme fraiche',    'Creme fraiche'),
        ('chicken',          'Chicken breast'),
        ('chicken breast',   'Chicken breast'),
        ('minced beef',      'Minced beef'),
        ('ground beef',      'Minced beef'),
        ('beef',             'Beef steak'),
        ('bacon',            'Bacon'),
        ('ham',              'Ham'),
        ('salmon',           'Salmon'),
        ('cod',              'Cod'),
        ('tuna',             'Tuna'),
        ('spinach',          'Baby spinach'),
        ('tomato',           'Tomatoes'),
        ('tomatoes',         'Tomatoes'),
        ('garlic clove',     'Garlic'),
        ('onion',            'Onion'),
        ('red onion',        'Red onion'),
        ('spring onion',     'Spring onion'),
        ('scallion',         'Spring onion'),
        ('shallot',          'Shallots'),
        ('leek',             'Leek'),
        ('lemon',            'Lemon'),
        ('lemon juice',      'Lemon'),
        ('lime',             'Lime'),
        ('zucchini',         'Zucchini'),
        ('courgette',        'Zucchini'),
        ('bell pepper',      'Bell pepper'),
        ('pepper',           'Bell pepper'),
        ('aubergine',        'Eggplant'),
        ('eggplant',         'Eggplant'),
        ('cucumber',         'Cucumber'),
        ('carrot',           'Carrots'),
        ('carrots',          'Carrots'),
        ('potato',           'Potatoes'),
        ('potatoes',         'Potatoes'),
        ('sweet potatoes',   'Sweet potato'),
        ('chickpeas',        'Chickpeas'),
        ('garbanzo beans',   'Chickpeas'),
        ('kidney beans',     'Kidney beans'),
        ('lentils',          'Lentils'),
        ('green beans',      'Green beans'),
        ('peas',             'Peas'),
        ('mushroom',         'Mushrooms'),
        ('mushrooms',        'Mushrooms'),
        ('basil',            'Basil'),
        ('parsley',          'Parsley'),
        ('coriander',        'Coriander'),
        ('cilantro',         'Coriander'),
        ('mint',             'Mint'),
        ('rosemary',         'Rosemary'),
        ('thyme',            'Thyme'),
        ('apple',            'Apples'),
        ('apples',           'Apples'),
        ('banana',           'Bananas'),
        ('bananas',          'Bananas'),
        ('strawberries',     'Strawberries'),
        ('blueberries',      'Blueberries'),
        ('avocado',          'Avocado'),
        ('bread',            'Crusty bread'),
        ('sourdough',        'Sourdough bread'),
        ('wholegrain bread', 'Wholegrain bread'),
        ('pita',             'Pita bread'),
        ('tortilla',         'Tortillas'),
        ('olive oil',        'Olive oil'),
        ('vegetable oil',    'Vegetable oil'),
        ('sesame oil',       'Sesame oil'),
        ('stock',            'Vegetable stock'),
        ('broth',            'Vegetable stock'),
        ('walnuts',          'Walnuts'),
        ('almonds',          'Almonds'),
        ('paprika',          'Smoked paprika'),
        ('cumin',            'Cumin'),
        ('cinnamon',         'Cinnamon'),
        ('chilli flakes',    'Chilli flakes'),
        ('chili flakes',     'Chilli flakes'),
        ('curry powder',     'Curry powder'),
        ('oregano',          'Dried oregano'),
        ('dried oregano',    'Dried oregano'),
        ('bay leaf',         'Bay leaves'),
        ('soy sauce',        'Soy sauce'),
        ('hot sauce',        'Hot sauce'),
        ('tomato paste',     'Tomato paste'),
        ('tomato puree',     'Tomato paste'),
        ('ketchup',          'Ketchup'),
        ('mustard',          'Mustard'),
        ('salt',             'Salt'),
        ('pepper',           'Black pepper'),
        ('black pepper',     'Black pepper'),
        ('sugar',            'Sugar'),
        ('brown sugar',      'Brown sugar'),
        ('honey',            'Honey'),
        ('maple syrup',      'Maple syrup'),
        ('vinegar',          'Vinegar'),
        ('balsamic vinegar', 'Balsamic vinegar'),
        ('flour',            'Flour'),
        ('plain flour',      'Flour'),
        ('wholemeal flour',  'Wholemeal flour'),
        ('baking powder',    'Baking powder'),
        ('baking soda',      'Baking soda'),
        ('bicarbonate of soda', 'Baking soda'),
        ('yeast',            'Yeast'),
        ('chopped tomatoes', 'Chopped tomatoes'),
        ('tinned tomatoes',  'Chopped tomatoes'),
        ('canned tomatoes',  'Chopped tomatoes'),
        ('coconut milk',     'Coconut milk'),
        ('tinned chickpeas', 'Tinned chickpeas'),
        ('tinned tuna',      'Tinned tuna')
     ) AS v(alias, ingredient_name)
JOIN catalog_ingredients ci ON ci.name = v.ingredient_name
ON CONFLICT DO NOTHING;

-- Link existing pantry items by canonical name, then by alias.
-- (Recipe ingredients are linked in 04-recipes.sql, once that table exists.)
UPDATE ingredients i
SET catalog_ingredient_id = COALESCE(ci.id, a.catalog_ingredient_id)
FROM catalog_ingredients ci
FULL JOIN catalog_aliases a ON LOWER(a.alias) = LOWER(ci.name)
WHERE i.catalog_ingredient_id IS NULL
  AND (LOWER(i.name) = LOWER(ci.name) OR LOWER(i.name) = LOWER(a.alias));
