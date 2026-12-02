<?php

use App\Models\Jangbu;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated ledger workflows save and update both movement totals', function (string $route, string $quantityField, string $oppositeField, int $direction) {
    $product = Product::create(['name' => 'Fixture Bread', 'price' => 500]);

    $data = [
        'writeday' => '2026-12-03',
        'products_id' => $product->id,
        'price' => 450,
        $quantityField => 3,
        'bigo' => 'Fixture',
    ];

    $this->withSession(['uid' => 1])->post(route($route.'.store'), $data)->assertRedirect();
    $entry = Jangbu::sole();

    $this->assertDatabaseHas('jangbus', [
        'id' => $entry->id,
        'io' => $direction,
        $quantityField => 3,
        $oppositeField => 0,
        'prices' => 1350,
    ]);

    $this->put(route($route.'.update', $entry), array_replace($data, [$quantityField => 5]))->assertRedirect();
    $this->assertDatabaseHas('jangbus', ['id' => $entry->id, 'prices' => 2250]);
})->with([
    'stock in' => ['jangbui', 'numi', 'numo', 0],
    'stock out' => ['jangbuo', 'numo', 'numi', 1],
]);

test('an incomplete movement does not create a ledger entry', function () {
    $this->withSession(['uid' => 1])->post(route('jangbui.store'), [
        'writeday' => '2026-12-03',
    ])->assertSessionHasErrors(['products_id', 'price', 'numi']);

    $this->assertDatabaseCount('jangbus', 0);
});
