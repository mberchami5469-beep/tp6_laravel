<?php

namespace App\Services;
use App\Models\Produit;
use App\DTOs\Produit\CreateProduitDTO;
class ProduitService
{
    /**
     * Create a new class instance.
     */
   public function getAll() { 
    return Produit::all();
     }
     public function getById(int $id): Produit { 
        return Produit::findOrFail($id); 
        }
        public function create(CreateProduitDTO $dto): Produit 
        { 
          return Produit::create($dto->toArray());
           }
}
