<?php

declare(strict_types=1);

namespace App\Controller;

final class RecipeController extends AppController
{
    public function index(): void
    {
        $this->render('recipes', [
            'pageTitle' => 'Recipes — Thyme',
        ]);
    }

    public function show(int $id): void
    {
        $this->render('recipe', [
            'pageTitle' => 'Lemon & spinach pasta — Thyme',
            'recipeId' => $id,
        ]);
    }
}
