<?php

namespace App\Http\Requests\Api\Car;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'brand_id' => 'required|exists:car_brands,id',
            'model_id' => [
                'required',
                'exists:car_models,id',
                Rule::exists('car_models', 'id')->where('brand_id', $this->brand_id)
            ],
            'release_year' => 'nullable|integer',
            'mileage' => 'nullable|integer',
            'color' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Поле user_id обязательно',
            'user_id.exists' => 'Поле user_id обязательно должно существовать в базе данных',
            'brand_id.required' => 'Выбранный бренд обязательно должен существовать в базе данных.',
            'model_id.required' => 'Выбранная модель обязательно должна существовать в базе данных.',
            'model_id.exists' => 'Выбранная модель не принадлежит указанному бренду.',
            'release_year.integer' => 'Год релиза должен быть числом',
            'mileage.integer' => 'Пробег должен быть числом',
            'color.string' => 'Цвет должен быть строкой',
        ];
    }
}
