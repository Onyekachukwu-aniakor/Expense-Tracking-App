<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExampleDataSeeder extends Seeder
{
    /**
     * Example categories with their monthly budget and one expense each.
     *
     * @var array<int, array{name: string, color: string, icon: string, budget: string, expense: array{title: string, description: string, amount: string, day: int, type: string, recurring_frequency: ?string}}>
     */
    private const array EXAMPLES = [
        [
            'name' => 'Food & Groceries',
            'color' => '#22C55E',
            'icon' => '🛒',
            'budget' => '400.00',
            'expense' => ['title' => 'Weekly groceries', 'description' => 'Supermarket run: produce, dairy and pantry staples', 'amount' => '86.45', 'day' => 3, 'type' => 'one-time', 'recurring_frequency' => null],
        ],
        [
            'name' => 'Transportation',
            'color' => '#3B82F6',
            'icon' => '🚗',
            'budget' => '150.00',
            'expense' => ['title' => 'Fuel refill', 'description' => 'Full tank at the petrol station', 'amount' => '52.30', 'day' => 8, 'type' => 'one-time', 'recurring_frequency' => null],
        ],
        [
            'name' => 'Housing & Utilities',
            'color' => '#F97316',
            'icon' => '🏠',
            'budget' => '1200.00',
            'expense' => ['title' => 'Apartment rent', 'description' => 'Monthly rent payment', 'amount' => '1100.00', 'day' => 1, 'type' => 'recurring', 'recurring_frequency' => 'monthly'],
        ],
        [
            'name' => 'Entertainment',
            'color' => '#EF4444',
            'icon' => '🎬',
            'budget' => '100.00',
            'expense' => ['title' => 'Movie night', 'description' => 'Cinema tickets and snacks for two', 'amount' => '28.50', 'day' => 12, 'type' => 'one-time', 'recurring_frequency' => null],
        ],
        [
            'name' => 'Health & Fitness',
            'color' => '#14B8A6',
            'icon' => '💪',
            'budget' => '80.00',
            'expense' => ['title' => 'Gym membership', 'description' => 'Monthly gym subscription', 'amount' => '45.00', 'day' => 5, 'type' => 'recurring', 'recurring_frequency' => 'monthly'],
        ],
    ];

    /**
     * Seed 5 example categories, budgets and expenses for the first registered user.
     *
     * Safe to run repeatedly: existing example records are updated, not duplicated.
     */
    public function run(): void
    {
        $user = User::query()->orderBy('id')->firstOrFail();
        $startOfMonth = now()->startOfMonth();

        foreach (self::EXAMPLES as $example) {
            $category = Category::updateOrCreate(
                ['user_id' => $user->id, 'name' => $example['name']],
                ['color' => $example['color'], 'icon' => $example['icon']],
            );

            Budget::updateOrCreate(
                ['user_id' => $user->id, 'category_id' => $category->id, 'month' => $startOfMonth->month, 'year' => $startOfMonth->year],
                ['amount' => $example['budget']],
            );

            $expense = $example['expense'];
            $isRecurring = $expense['type'] === 'recurring';

            Expense::updateOrCreate(
                ['user_id' => $user->id, 'category_id' => $category->id, 'title' => $expense['title']],
                [
                    'date' => $startOfMonth->copy()->addDays($expense['day'] - 1)->toDateString(),
                    'amount' => $expense['amount'],
                    'description' => $expense['description'],
                    'type' => $expense['type'],
                    'recurring_frequency' => $expense['recurring_frequency'],
                    'recurring_start_date' => $isRecurring ? $startOfMonth->toDateString() : null,
                ],
            );
        }
    }
}
