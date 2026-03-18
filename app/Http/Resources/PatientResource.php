<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return parent::toArray($request);
        return [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'medical_history' => $this->medical_history,
            'medical_file' => Storage::disk('public')->url($this->medical_file),
        ];
    
    }
}
