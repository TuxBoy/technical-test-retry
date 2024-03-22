<?php

// DO NOT MODIFY THIS FILE

namespace App\Domain\Persistence;

use App\Domain\Model\Category;

interface CategoryRepositoryInterface extends RepositoryInterface
{
    public function add(Category $category): void;

    public function get(string $id): ?Category;

    public function getByName(string $name): ?Category;
}
