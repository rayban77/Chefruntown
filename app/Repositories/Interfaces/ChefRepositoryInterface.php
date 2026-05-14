<?php

namespace App\Repositories\Interfaces;

interface ChefRepositoryInterface
{

    /**
     * Get's Model Instance
     *
     * @param int
     */
    public function model();


    /**
     * Create`s new Chef
     *
     * @param int
     */
    public function create(array $attributes);


    /**
     * Get's a Chef by it's ID
     *
     * @param int
     */
    public function find($id);

    /**
     * Get's all Chefs.
     *
     * @return mixed
     */
    public function all();

    /**
     * Deletes a Chef.
     *
     * @param int
     */
    public function delete($id);

    /**
     * Updates a Chef.
     *
     * @param int
     * @param array
     */
    public function update($id, array $attributes);

     /**
     * Selects a model based on fields provided
     *
     * @param int
     * @param array attributes
     */
    public function select(array $attributes);


    /**
     * Selects a model based on status column
     *
     * @param int
     * @param array attributes
     */
    public function status(string $value);

    /**
     * Counts a model based on given params
     *
     * @param int
     * @param array attributes
     */
    public function count(array $attributes);
}
