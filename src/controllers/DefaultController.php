<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;

final class DefaultController extends AppController
{
    private const UNITS = ['pcs', 'g', 'kg', 'ml', 'l', 'pack', 'bag', 'loaf', 'carton', 'tub'];
    private const STORAGES = ['Fridge', 'Freezer', 'Pantry', 'Bread bin', 'Top shelf', 'Bottom shelf', 'Dry cupboard'];
    private const CATEGORIES = ['Produce', 'Dairy', 'Bakery', 'Pantry', 'Other'];

    public function index(): void
    {
        $this->requireLogin();

        $db = Database::getConnection();
        $userId = (int) $_SESSION['user_id'];

        // Tab and sort come from the query string; only whitelisted values
        // are accepted, everything else falls back to the defaults. The
        // search box filters purely client-side over the full list.
        $tab = in_array($_GET['tab'] ?? '', ['all', 'soon', 'low'], true)
            ? ($_GET['tab'] ?? 'all') : 'all';
        $sort = in_array($_GET['sort'] ?? '', ['expiry', 'name', 'category'], true)
            ? ($_GET['sort'] ?? 'expiry') : 'expiry';

        $stats = $this->fetchStats($db, $userId);

        $tabCounts = [
            'all' => (int) $stats['total'],
            'soon' => (int) $stats['use_soon'],
            'low' => (int) $stats['low'],
        ];

        $items = $this->fetchItems($db, $userId, $tab, $sort);
        $lowItems = $this->fetchLowItems($db, $userId);

        $this->render('home', [
            'pageTitle' => 'Kitchen — Thyme',
            'stats' => $stats,
            'tab' => $tab,
            'tabCounts' => $tabCounts,
            'sort' => $sort,
            'items' => $items,
            'lowItems' => $lowItems,
            'success' => $this->takeFlash('pantry_success'),
            'error' => $this->takeFlash('pantry_error'),
            'units' => self::UNITS,
            'storages' => self::STORAGES,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function addItem(): void
    {
        $this->requireLogin();

        $name = trim((string) ($_POST['name'] ?? ''));
        $quantity = str_replace(',', '.', (string) ($_POST['quantity'] ?? ''));
        $unit = (string) ($_POST['unit'] ?? 'pcs');
        $storage = (string) ($_POST['storage'] ?? 'Fridge');
        $category = (string) ($_POST['category'] ?? 'Other');
        $expiresOn = (string) ($_POST['expires_on'] ?? '');
        $lowThresholdRaw = str_replace(',', '.', (string) ($_POST['low_threshold'] ?? ''));

        if ($name === '' || mb_strlen($name) > 120) {
            $this->flash('pantry_error', 'Enter an item name (max 120 characters).');
            $this->redirect('/');
        }
        if (!in_array($unit, self::UNITS, true)) {
            $unit = 'pcs';
        }
        if (!in_array($storage, self::STORAGES, true)) {
            $storage = 'Fridge';
        }
        if (!in_array($category, self::CATEGORIES, true)) {
            $category = 'Other';
        }
        if (!is_numeric($quantity) || (float) $quantity <= 0 || (float) $quantity > 99999999) {
            $this->flash('pantry_error', 'Enter a quantity greater than zero.');
            $this->redirect('/');
        }
        if ($expiresOn !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiresOn)) {
            $expiresOn = '';
        }

        $lowThreshold = null;
        if ($lowThresholdRaw !== '') {
            if (!is_numeric($lowThresholdRaw) || (float) $lowThresholdRaw <= 0 || (float) $lowThresholdRaw > 99999999) {
                $this->flash('pantry_error', 'Low-stock alert must be a number greater than zero.');
                $this->redirect('/');
            }
            $lowThreshold = (float) $lowThresholdRaw;
        }

        $catalogIngredientId = $this->resolveCatalogIngredient($name);

        Database::getConnection()->prepare(
            'INSERT INTO ingredients (user_id, name, quantity, unit, storage, category, expires_on, low_stock_threshold, catalog_ingredient_id)
             VALUES (:user_id, :name, :quantity, :unit, :storage, :category, :expires_on, :low_threshold, :catalog_ingredient_id)',
        )->execute([
            'user_id' => (int) $_SESSION['user_id'],
            'name' => $name,
            'quantity' => (float) $quantity,
            'unit' => $unit,
            'storage' => $storage,
            'category' => $category,
            'expires_on' => $expiresOn !== '' ? $expiresOn : null,
            'low_threshold' => $lowThreshold,
            'catalog_ingredient_id' => $catalogIngredientId,
        ]);

        $this->flash('pantry_success', sprintf('%s added to your pantry.', $name));
        $this->redirect('/');
    }

    public function deleteItem(int $id): void
    {
        $this->requireLogin();

        $statement = Database::getConnection()->prepare(
            'DELETE FROM ingredients WHERE id = :id AND user_id = :user_id',
        );
        $statement->execute(['id' => $id, 'user_id' => (int) $_SESSION['user_id']]);

        if ($statement->rowCount() === 1) {
            $this->flash('pantry_success', 'Item removed from your pantry.');
        } else {
            $this->flash('pantry_error', 'That item could not be found.');
        }
        $this->redirect('/');
    }

    public function setThreshold(int $id): void
    {
        $this->requireLogin();

        $raw = str_replace(',', '.', (string) ($_POST['threshold'] ?? ''));
        $threshold = null;

        if ($raw !== '') {
            if (!is_numeric($raw) || (float) $raw <= 0 || (float) $raw > 99999999) {
                $this->flash('pantry_error', 'Low-stock alert must be a number greater than zero.');
                $this->redirect('/');
            }
            $threshold = (float) $raw;
        }

        $statement = Database::getConnection()->prepare(
            'UPDATE ingredients
             SET low_stock_threshold = :threshold
             WHERE id = :id AND user_id = :user_id',
        );
        $statement->execute([
            'threshold' => $threshold,
            'id' => $id,
            'user_id' => (int) $_SESSION['user_id'],
        ]);

        if ($statement->rowCount() === 1) {
            $this->flash(
                'pantry_success',
                $threshold === null
                    ? 'Low-stock alert turned off.'
                    : sprintf('Low-stock alert set: you will see it under Running low at %s or less.', rtrim(rtrim(number_format($threshold, 2, '.', ''), '0'), '.')),
            );
        } else {
            $this->flash('pantry_error', 'That item could not be found.');
        }
        $this->redirect('/');
    }

    /**
     * Resolves a free-text pantry item name to a catalog ingredient by
     * canonical name or alias; returns null when unknown (the recipe
     * matcher then falls back to fuzzy text matching).
     */
    private function resolveCatalogIngredient(string $name): ?int
    {
        $statement = Database::getConnection()->prepare(
            'SELECT id
             FROM (
                 SELECT id FROM catalog_ingredients WHERE LOWER(name) = LOWER(:name)
                 UNION ALL
                 SELECT catalog_ingredient_id FROM catalog_aliases WHERE LOWER(alias) = LOWER(:name)
             ) s
             LIMIT 1',
        );
        $statement->execute(['name' => $name]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    /**
     * Header stats: total items, items to use within a week, expired items.
     *
     * @return array{total: int, use_soon: int, expired: int, low: int}
     */
    private function fetchStats(\PDO $db, int $userId): array
    {
        $row = $db->prepare(
            'SELECT
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE expires_on IS NOT NULL AND expires_on < CURRENT_DATE + INTERVAL \'7 days\') AS use_soon,
                COUNT(*) FILTER (WHERE expires_on IS NOT NULL AND expires_on < CURRENT_DATE) AS expired,
                COUNT(*) FILTER (WHERE low_stock_threshold IS NOT NULL AND quantity <= low_stock_threshold) AS low
             FROM ingredients
             WHERE user_id = :user_id',
        );
        $row->execute(['user_id' => $userId]);
        $row = $row->fetch();

        return [
            'total' => (int) $row['total'],
            'use_soon' => (int) $row['use_soon'],
            'expired' => (int) $row['expired'],
            'low' => (int) $row['low'],
        ];
    }

    /**
     * Pantry rows for the active tab (the full list — searching is
     * done client-side over these rows).
     */
    private function fetchItems(\PDO $db, int $userId, string $tab, string $sort): array
    {
        $conditions = ['user_id = :user_id'];
        $parameters = ['user_id' => $userId];

        if ($tab === 'soon') {
            $conditions[] = "expires_on IS NOT NULL AND expires_on < CURRENT_DATE + INTERVAL '7 days'";
        } elseif ($tab === 'low') {
            $conditions[] = 'low_stock_threshold IS NOT NULL AND quantity <= low_stock_threshold';
        }

        $orderBy = match ($sort) {
            'name' => 'name ASC',
            'category' => 'category ASC, name ASC',
            default => 'expires_on ASC NULLS LAST, name ASC',
        };

        $statement = $db->prepare(
            'SELECT id, name, quantity, unit, storage, category, expires_on, low_stock_threshold
             FROM ingredients
             WHERE ' . implode(' AND ', $conditions) . '
             ORDER BY ' . $orderBy,
        );
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    /**
     * Items at or below their low-stock threshold, lowest first.
     */
    private function fetchLowItems(\PDO $db, int $userId): array
    {
        $statement = $db->prepare(
            'SELECT name, quantity, unit
             FROM ingredients
             WHERE user_id = :user_id
               AND low_stock_threshold IS NOT NULL
               AND quantity <= low_stock_threshold
             ORDER BY quantity / low_stock_threshold ASC
             LIMIT 5',
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }
}
