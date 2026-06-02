<?php

namespace App\Http\Requests;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use App\Services\FlowCorridorRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateFlowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'source' => $this->string('source')->trim()->toString(),
            'destination' => $this->string('destination')->trim()->toString(),
            'material' => $this->string('material')->trim()->toString(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'source' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'material' => ['required', Rule::enum(FlowMaterial::class)],
            'quantity' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'type' => ['required', Rule::enum(FlowType::class)],
            'date' => ['required', 'date'],
            'zone_id' => ['required', 'integer', 'exists:zones,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($v->errors()->has('material')) {
                return;
            }

            $material = FlowMaterial::tryFrom($this->string('material')->toString());
            if ($material === null) {
                return;
            }

            if (! FlowCorridorRules::isMaterialAllowedForItinerary(
                $this->string('source')->toString(),
                $this->string('destination')->toString(),
                $material,
            )) {
                $v->errors()->add('material', 'Matériau non autorisé pour cet itinéraire');
            }
        });
    }
}
