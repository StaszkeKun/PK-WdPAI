<?php

declare(strict_types=1);

namespace App\Controller;

final class RecipeController extends AppController
{
    public function index(): void
    {
        $this->requireLogin();
        $this->render('recipes', [
            'pageTitle' => 'Recipes — Thyme',
        ]);
    }

    public function show(int $id): void
    {
        $this->requireLogin();
        $this->render('recipe', [
            'pageTitle' => 'Lemon & spinach pasta — Thyme',
            'recipeId' => $id,
        ]);
    }
}
