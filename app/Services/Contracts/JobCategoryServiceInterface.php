<?php

namespace App\Services\Contracts;




use Illuminate\Http\Request;

interface JobCategoryServiceInterface
{
    /**
     * Obtiene todas las categorías registradas.
     *
     * @return \Illuminate\Support\Collection|\App\Models\JobCategory[]
     */
    public function allCategories();

    /**
     * Crea una nueva categoría de trabajo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\JobCategory
     */
    public function storeCategory(Request $request);

    /**
     * Obtiene una categoría específica por su ID para ser editada.
     *
     * @param  int  $id  ID de la categoría a buscar.
     * @return \App\Models\JobCategory|null
     */
    public function editCategory($id);

    /**
     * Elimina una categoría por su ID.
     *
     * @param  int  $id  ID de la categoría a eliminar.
     * @return bool  True si se eliminó correctamente, false en caso contrario.
     */
    public function destroyCategory($id);

    /**
     * Actualiza una categoría existente.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  ID de la categoría a actualizar.
     * @return \App\Models\JobCategory
     */
    public function updateCategory(Request $request, $id);
}