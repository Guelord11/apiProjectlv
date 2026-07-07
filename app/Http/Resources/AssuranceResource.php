<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssuranceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'libelle' => strtoupper($this->libelle),
            'montant' => $this->montant . ' FRCFA',
            'bonus'   => $this->bonus . ' FRCFA',
        ];
    }
}
