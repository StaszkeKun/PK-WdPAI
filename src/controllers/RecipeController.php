<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;

final class RecipeController extends AppController
{
    /**
     * Match quality between a recipe ingredient and a pantry item:
     * exact (same catalog ingredient) > family (e.g. other short pasta)
     * > category (e.g. any pasta) > fuzzy (uncatalogued text match).
     */
    private const MATCH_RANK_SQL = "CASE level WHEN 'exact' THEN 0 WHEN 'family' THEN 1 WHEN 'category' THEN 2 ELSE 3 END";

    public function index(): void
    {
        $this->requireLogin();

        $db = Database::getConnection();
        $userId = (int) $_SESSION['user_id'];

        $tags = $db->query(
            'SELECT DISTINCT t.slug, t.name
             FROM tags t
             JOIN recipe_tags rt ON rt.tag_id = t.id
             JOIN recipes r ON r.id = rt.recipe_id
             WHERE r.user_id IS NULL
             ORDER BY t.name',
        )->fetchAll();

        $cuisines = $db->query(
            'SELECT DISTINCT c.slug, c.name
             FROM cuisines c
             JOIN recipes r ON r.cuisine_id = c.id
             WHERE r.user_id IS NULL
             ORDER BY c.name',
        )->fetchAll();

        $sort = in_array($_GET['sort'] ?? '', ['pantry', 'time', 'name'], true)
            ? ($_GET['sort'] ?? 'pantry') : 'pantry';

        // Always fetch the full list: every filter (search, tags, cuisines,
        // main ingredient) is applied in the browser without a new request.
        // Only the sort needs the database, so it stays a GET parameter.
        $recipes = $this->fetchRecipes($db, $userId, $sort);
        $this->attachFilterData($db, $recipes);
        $mainIngredients = $this->fetchMainIngredients($db);

        // "Quick & easy" is derived (30 minutes or less AND at most 10
        // ingredients), never stored — show its pill only when some recipe
        // qualifies.
        $hasQuick = false;
        foreach ($recipes as $recipe) {
            if (in_array('quick-easy', $recipe['tag_slugs'], true)) {
                $hasQuick = true;
                break;
            }
        }
        if ($hasQuick) {
            $tags[] = ['slug' => 'quick-easy', 'name' => 'Quick & easy'];
        }

        $this->render('recipes', [
            'pageTitle' => 'Recipes — Thyme',
            'recipes' => $recipes,
            'heroRecipe' => $recipes[0] ?? null,
            'gridRecipes' => array_slice($recipes, 1),
            'tags' => $tags,
            'cuisines' => $cuisines,
            'mainIngredients' => $mainIngredients,
            'sort' => $sort,
        ]);
    }

    public function show(int $id): void
    {
        $this->requireLogin();

        $db = Database::getConnection();
        $userId = (int) $_SESSION['user_id'];

        $recipe = $this->fetchRecipe($db, $userId, $id);

        if ($recipe === null) {
            http_response_code(404);
            $this->render('not-found', [
                'pageTitle' => 'Page not found — Thyme',
            ]);
            return;
        }

        $this->render('recipe', [
            'pageTitle' => $recipe['title'] . ' — Thyme',
            'recipe' => $recipe,
            'ingredients' => $this->fetchIngredientsWithMatchLevels($db, $userId, $id),
            'steps' => $this->fetchSteps($db, $id),
            'tags' => $this->fetchTags($db, $id),
        ]);
    }

    /**
     * Lateral join that finds the best-matching pantry item for one
     * recipe ingredient row (aliased `ri` in the outer query) and returns
     * its match level plus the pantry item's name.
     */
    private function bestMatchJoinSql(): string
    {
        return "LEFT JOIN LATERAL (
            SELECT level, pantry_name
            FROM (
                SELECT CASE
                        WHEN i.catalog_ingredient_id IS NOT NULL
                             AND ri.catalog_ingredient_id IS NOT NULL
                             AND i.catalog_ingredient_id = ri.catalog_ingredient_id
                            THEN 'exact'
                        WHEN i.catalog_ingredient_id IS NOT NULL
                             AND ri.catalog_ingredient_id IS NOT NULL
                             AND cat_i.id = cat_r.id
                            THEN 'family'
                        WHEN i.catalog_ingredient_id IS NOT NULL
                             AND ri.catalog_ingredient_id IS NOT NULL
                             AND cat_i.parent_id IS NOT NULL
                             AND cat_i.parent_id = cat_r.parent_id
                            THEN 'category'
                        WHEN EXISTS (
                            SELECT 1
                            FROM regexp_split_to_table(LOWER(ri.name), '[^a-z0-9]+') AS rw,
                                 regexp_split_to_table(LOWER(i.name), '[^a-z0-9]+') AS iw
                            WHERE char_length(rw) >= 3 AND char_length(iw) >= 3
                              AND regexp_replace(rw, '(es|s)$', '')
                                  = regexp_replace(iw, '(es|s)$', '')
                        ) THEN 'fuzzy'
                        ELSE NULL
                     END AS level,
                     i.name AS pantry_name
                FROM ingredients i
                LEFT JOIN catalog_ingredients ci_i ON ci_i.id = i.catalog_ingredient_id
                LEFT JOIN ingredient_categories cat_i ON cat_i.id = ci_i.category_id
                LEFT JOIN catalog_ingredients ci_r ON ci_r.id = ri.catalog_ingredient_id
                LEFT JOIN ingredient_categories cat_r ON cat_r.id = ci_r.category_id
                WHERE i.user_id = :user_id
            ) q
            WHERE level IS NOT NULL
            ORDER BY " . self::MATCH_RANK_SQL . "
            LIMIT 1
        ) best ON true";
    }

    /**
     * Aggregated pantry coverage per recipe, keyed on the same lateral join.
     */
    private function pantryAggregateSql(): string
    {
        return 'LEFT JOIN (
            SELECT ri.recipe_id,
                   COUNT(*) AS total_ingredients,
                   COUNT(best.level) AS pantry_matches,
                   COUNT(*) FILTER (WHERE best.level = \'exact\') AS exact_matches
            FROM recipe_ingredients ri
            ' . $this->bestMatchJoinSql() . '
            GROUP BY ri.recipe_id
        ) AS pantry ON pantry.recipe_id = r.id';
    }

    /**
     * Example recipes (user_id NULL) with pantry-match counts, ordered by
     * the chosen sort. Pantry matches include substitutes; exact_matches
     * lets the UI show how many are 100% matches.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchRecipes(\PDO $db, int $userId, string $sort): array
    {
        $orderBy = match ($sort) {
            'time' => 'r.time_minutes ASC NULLS LAST',
            'name' => 'r.title ASC',
            // Best use of the pantry first: highest match ratio, then quickest.
            default => 'COALESCE(pantry.pantry_matches, 0)::float
                        / GREATEST(pantry.total_ingredients, 1) DESC,
                        pantry.pantry_matches DESC,
                        r.time_minutes ASC NULLS LAST',
        };

        $statement = $db->prepare(
            'SELECT r.id, r.title, r.description, r.time_minutes, r.servings,
                    c.name AS cuisine, c.slug AS cuisine_slug,
                    COALESCE(pantry.total_ingredients, 0) AS total_ingredients,
                    COALESCE(pantry.pantry_matches, 0) AS pantry_matches,
                    COALESCE(pantry.exact_matches, 0) AS exact_matches
             FROM recipes r
             LEFT JOIN cuisines c ON c.id = r.cuisine_id
             ' . $this->pantryAggregateSql() . '
             WHERE r.user_id IS NULL
             ORDER BY ' . $orderBy,
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    /**
     * Adds the tag slugs and ingredient names each recipe needs for the
     * client-side filters (two small queries, keyed by recipe id).
     *
     * @param list<array<string, mixed>> $recipes
     */
    private function attachFilterData(\PDO $db, array &$recipes): void
    {
        if ($recipes === []) {
            return;
        }

        $tagSlugs = [];
        foreach ($db->query(
            'SELECT rt.recipe_id, t.slug
             FROM recipe_tags rt
             JOIN tags t ON t.id = rt.tag_id',
        ) as $row) {
            $tagSlugs[(int) $row['recipe_id']][] = $row['slug'];
        }

        $ingredientNames = [];
        foreach ($db->query(
            'SELECT ri.recipe_id, COALESCE(ci.name, ri.name) AS name
             FROM recipe_ingredients ri
             LEFT JOIN catalog_ingredients ci ON ci.id = ri.catalog_ingredient_id',
        ) as $row) {
            $ingredientNames[(int) $row['recipe_id']][] = $row['name'];
        }

        foreach ($recipes as &$recipe) {
            $id = (int) $recipe['id'];
            $slugs = $tagSlugs[$id] ?? [];
            // "Quick & easy" is derived, never assigned: 30 minutes or less
            // AND at most 10 ingredients.
            if ((int) $recipe['time_minutes'] <= 30 && (int) $recipe['total_ingredients'] <= 10) {
                $slugs[] = 'quick-easy';
            }
            $recipe['tag_slugs'] = $slugs;
            $recipe['ingredient_names'] = $ingredientNames[$id] ?? [];
        }
        unset($recipe);
    }

    /**
     * Distinct catalog ingredient names used across recipes, for the
     * "main ingredient" filter dropdown.
     *
     * @return list<string>
     */
    private function fetchMainIngredients(\PDO $db): array
    {
        $rows = $db->query(
            'SELECT DISTINCT COALESCE(ci.name, ri.name) AS name
             FROM recipe_ingredients ri
             LEFT JOIN catalog_ingredients ci ON ci.id = ri.catalog_ingredient_id
             ORDER BY name',
        )->fetchAll(\PDO::FETCH_COLUMN);

        return $rows;
    }

    private function fetchRecipe(\PDO $db, int $userId, int $id): ?array
    {
        $statement = $db->prepare(
            'SELECT r.id, r.title, r.description, r.time_minutes, r.servings,
                    c.name AS cuisine,
                    COALESCE(pantry.total_ingredients, 0) AS total_ingredients,
                    COALESCE(pantry.pantry_matches, 0) AS pantry_matches,
                    COALESCE(pantry.exact_matches, 0) AS exact_matches
             FROM recipes r
             LEFT JOIN cuisines c ON c.id = r.cuisine_id
             ' . $this->pantryAggregateSql() . '
             WHERE r.id = :id
               AND r.user_id IS NULL',
        );
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        $recipe = $statement->fetch();

        return $recipe === false ? null : $recipe;
    }

    /**
     * Recipe ingredients with their best pantry match level and name.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchIngredientsWithMatchLevels(\PDO $db, int $userId, int $recipeId): array
    {
        $statement = $db->prepare(
            'SELECT ri.name, ri.quantity, best.level, best.pantry_name
             FROM recipe_ingredients ri
             ' . $this->bestMatchJoinSql() . '
             WHERE ri.recipe_id = :recipe_id
             ORDER BY ri.id',
        );
        $statement->execute(['recipe_id' => $recipeId, 'user_id' => $userId]);

        return $statement->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    private function fetchSteps(\PDO $db, int $recipeId): array
    {
        $statement = $db->prepare(
            'SELECT position, instruction
             FROM recipe_steps
             WHERE recipe_id = :recipe_id
             ORDER BY position',
        );
        $statement->execute(['recipe_id' => $recipeId]);

        return $statement->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    private function fetchTags(\PDO $db, int $recipeId): array
    {
        $statement = $db->prepare(
            'SELECT t.slug, t.name
             FROM recipe_tags rt
             JOIN tags t ON t.id = rt.tag_id
             WHERE rt.recipe_id = :recipe_id
             ORDER BY t.name',
        );
        $statement->execute(['recipe_id' => $recipeId]);
        $tags = $statement->fetchAll();

        // "Quick & easy" is derived, so it shows on the detail page too.
        $recipe = $db->prepare(
            'SELECT r.time_minutes,
                    (SELECT count(*) FROM recipe_ingredients ri WHERE ri.recipe_id = r.id) AS total_ingredients
             FROM recipes r
             WHERE r.id = :recipe_id',
        );
        $recipe->execute(['recipe_id' => $recipeId]);
        $row = $recipe->fetch();
        if ($row !== false
            && (int) $row['time_minutes'] <= 30
            && (int) $row['total_ingredients'] <= 10
            && !in_array('quick-easy', array_column($tags, 'slug'), true)) {
            $tags[] = ['slug' => 'quick-easy', 'name' => 'Quick & easy'];
        }

        return $tags;
    }
}
