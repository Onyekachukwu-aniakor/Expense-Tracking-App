<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Database\Seeders\ExampleDataSeeder;

test('it seeds five categories, budgets and expenses for the first user', function () {
    $firstUser = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->seed(ExampleDataSeeder::class);

    expect(Category::where('user_id', $firstUser->id)->count())->toBe(5)
        ->and(Budget::where('user_id', $firstUser->id)->where('month', now()->month)->where('year', now()->year)->count())->toBe(5)
        ->and(Expense::where('user_id', $firstUser->id)->whereNotNull('category_id')->count())->toBe(5)
        ->and(Category::where('user_id', $otherUser->id)->count())->toBe(0);
});

test('running it again does not create duplicates', function () {
    User::factory()->create();

    $this->seed(ExampleDataSeeder::class);
    $this->seed(ExampleDataSeeder::class);

    expect(Category::count())->toBe(5)
        ->and(Budget::count())->toBe(5)
        ->and(Expense::count())->toBe(5);
});
