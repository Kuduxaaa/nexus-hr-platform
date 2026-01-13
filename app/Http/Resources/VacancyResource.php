<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VacancyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'company' => [
                'id' => $this->company->id,
                'name' => $this->company->name,
                'subdomain' => $this->company->subdomain,
                'logo_url' => $this->company->logo
                    ? asset('storage/'.$this->company->logo)
                    : null,
            ],
            'description' => $this->description,
            'location' => $this->location,
            'employment_type' => $this->employment_type,
            'employment_type_label' => $this->getEmploymentTypeLabel(),
            'status' => $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
            'expiration_date' => $this->expiration_date?->format('Y-m-d'),
            'expires_in_days' => $this->getDaysUntilExpiration(),
            'is_active' => $this->isActive(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
