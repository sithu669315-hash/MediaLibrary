<?php

/**
 * Common repository methods
 * shared by all repositories.
 */

interface BaseRepositoryInterface
{
    // Get all records
    public function all();

    // Find single record by ID
    public function find(int $id);

    // Get total record count
    public function count();

    // Delete record by ID
    public function delete(int $id);
}
