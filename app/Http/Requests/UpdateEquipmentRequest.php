<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim($this->code ?? '')),
            'name' => trim($this->name ?? ''),
        ]);
    }

    public function rules(): array
    {
        $equipment = $this->route('equipment');

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipment', 'code')->ignore($equipment?->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'brand' => [
                'nullable',
                'string',
                'max:255',
            ],
            'condition' => [
                'required',
                Rule::in(['baik', 'perlu servis', 'rusak']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'code.required' => 'Kode alat wajib diisi.',
            'code.unique' => 'Kode alat sudah digunakan.',
            'name.required' => 'Nama alat wajib diisi.',
            'brand.max' => 'Merek maksimal 255 karakter.',
            'condition.required' => 'Kondisi alat wajib dipilih.',
            'condition.in' => 'Kondisi harus baik, perlu servis, atau rusak.',
        ];
    }
}
