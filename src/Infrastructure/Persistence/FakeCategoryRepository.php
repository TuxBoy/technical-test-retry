<?php

// YOU CAN ADD THINGS TO THIS FILE BUT NOT MODIFYING EXISTING CODE

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Category;
use App\Domain\Persistence\CategoryRepositoryInterface;

final class FakeCategoryRepository implements CategoryRepositoryInterface
{
    /**
     * @var array<string, Category>
     */
    private array $categories = [];

    public function add(Category $category): void
    {
        $this->categories[$category->id()] = $category;
    }

    public function get(string $id): ?Category
    {
        return $this->categories[$id] ?? null;
    }

    /**
     * @return array<string, Category>
     */
    public function all(): array
    {
        return $this->categories;
    }

    public function getByName(string $name): ?Category
    {
        // TODO: Implement getByName() method.
        // Remove the line below after implementing the method
        return null;
    }
}
