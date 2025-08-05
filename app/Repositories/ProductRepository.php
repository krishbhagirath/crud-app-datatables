<?php

namespace App\Repositories;

use App\Models\Product; // pull Product model in

class ProductRepository implements ProductRepositoryInterface // blueprint of the repository interface (requires the declared methods)
{
    public function all()
    {
        return Product::where('user_id', auth()->id()); // fetch all products for the authenticated user (where() parameters - first is the column name, second is the value to match)
    }   // without ->get(), i am returning a query builder instance, not the actual data

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data)
    {
        return $product->update($data);
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }
}
