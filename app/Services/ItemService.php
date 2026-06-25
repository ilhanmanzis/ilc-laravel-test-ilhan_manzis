<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Pagination\LengthAwarePaginator;

class ItemService
{
    /**
     * Get paginated list of items with category relation.
     */
    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Item::with('category')->latest()->paginate($perPage);
    }

    /**
     * Create a new item.
     */
    public function create(array $data): Item
    {
        return Item::create($data);
    }

    /**
     * Update an existing item.
     */
    public function update(Item $item, array $data): bool
    {
        return $item->update($data);
    }

    /**
     * Delete an item.
     */
    public function delete(Item $item): bool
    {
        return $item->delete();
    }
}
