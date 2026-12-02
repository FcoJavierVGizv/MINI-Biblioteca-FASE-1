<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['autor_id', 'titulo', 'isbn', 'anio_publicacion', 'paginas', 'sinopsis'])]
class Libro extends Model
{
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class);
    }
}