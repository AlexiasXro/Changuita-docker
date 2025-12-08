<?php

namespace App\Services\Implementations;

use App\Services\Contracts\JobCategoryServiceInterface;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class JobCategoryServiceImpl implements JobCategoryServiceInterface {

    /**
     * Devuelve todas las categorías disponibles.
     */
    public function allCategories() {
        return JobCategory::all();
    }

    /**
     * Crea una nueva categoría a partir del Request.
     * Valida datos básicos antes de guardar.
     */
    public function storeCategory(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        JobCategory::create($request->all());

        return "Categoria creada";
    }

    /**
     * Trae una categoría específica para edición.
     */
    public function editCategory($id) {
        return JobCategory::findOrFail($id);
    }

    /**
     * Elimina una categoría por su ID.
     */
    public function destroyCategory($id) {
        $category = JobCategory::findOrFail($id);
        $category->delete();

        return "Categoria eliminada con exito";
    }

    /**
     * Actualiza una categoría existente.
     */
    public function updateCategory(Request $request, $id) {

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        $category = JobCategory::findOrFail($id);
        $category->update($request->only('name', 'description'));

        return "Categoria actualizada con exito";
    }
}
