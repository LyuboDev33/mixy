<?php

namespace App\Http\Requests\Admin\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateProductRequest extends FormRequest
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
     * @return array
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['required', 'string', 'max:255', Rule::unique('products', 'sku')],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'stock'       => ['required', 'integer', 'min:0'],

            // Pricing
            'purchase_price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'retailer_price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'price'          => ['required', 'numeric', 'min:0', 'decimal:0,2'],

            'discount'   => ['nullable', 'numeric', 'min:0', 'max:99'],
            'video_link' => ['string', 'nullable'],

            'main_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            'gallery'    => ['required', 'array'],
            'gallery.*'  => ['image', 'mimes:jpg,jpeg,png,webp'],

            'attribute_values' => ['nullable', 'array'],

            'selected_glass_id'    => ['nullable', 'exists:glasses,id'],
            'glass_values'         => ['nullable', 'array'],
            'glass_values.*.price' => ['nullable', 'numeric', 'min:0'],

            'lens_indexes'           => ['nullable', 'array'],
            'lens_indexes.*.enabled' => ['nullable'],
            'lens_indexes.*.price'   => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Името на продукта е задължително.',

            'sku.required' => 'SKU е задължително.',
            'sku.unique'   => 'Вече съществува продукт със същото SKU.',

            // Purchase price
            'purchase_price.required' => 'Доставната цена е задължителна.',
            'purchase_price.numeric'  => 'Доставната цена трябва да бъде число.',
            'purchase_price.min'      => 'Доставната цена не може да бъде отрицателна.',
            'purchase_price.decimal'  => 'Доставната цена може да има максимум 2 знака след десетичната запетая.',

            // B2B price
            'retailer_price.required' => 'B2B цената е задължителна.',
            'retailer_price.numeric'  => 'B2B цената трябва да бъде число.',
            'retailer_price.min'      => 'B2B цената не може да бъде отрицателна.',
            'retailer_price.decimal'  => 'B2B цената може да има максимум 2 знака след десетичната запетая.',

            // End customer price
            'price.required' => 'Крайната продажна цена е задължителна.',
            'price.numeric'  => 'Крайната продажна цена трябва да бъде число.',
            'price.min'      => 'Крайната продажна цена не може да бъде отрицателна.',
            'price.decimal'  => 'Крайната продажна цена може да има максимум 2 знака след десетичната запетая.',

            'discount.max' => 'Максималната отстъпка може да бъде 99%',
            'discount.min' => 'Минималната отстъпка трябва да бъде 0%',

            'category_id.required' => 'Моля изберете категория.',
            'category_id.exists'   => 'Избраната категория не съществува.',

            'description.required' => 'Описанието на продукта е задължително.',

            'main_image.required' => 'Главната снимка е задължителна.',
            'main_image.image'    => 'Файлът трябва да бъде изображение.',
            'main_image.mimes'    => 'Главната снимка трябва да бъде JPG, JPEG, PNG или WEBP.',

            'gallery.required' => 'Моля качете снимки в галерията.',
            'gallery.array'    => 'Галерията е невалидна.',

            'gallery.*.image' => 'Всеки файл в галерията трябва да бъде изображение.',
            'gallery.*.mimes' => 'Снимките в галерията трябва да бъдат JPG, JPEG, PNG или WEBP.',

            'selected_glass_id.exists' => 'Избраният тип стъкло не съществува.',

            'glass_values.array'           => 'Стойностите за стъкла са невалидни.',
            'glass_values.*.price.numeric' => 'Цената за стъкло трябва да бъде число.',
            'glass_values.*.price.min'     => 'Цената за стъкло не може да бъде отрицателна.',

            'lens_indexes.array'           => 'Индексите на изтъняване са невалидни.',
            'lens_indexes.*.price.numeric' => 'Цената за индекс трябва да бъде число.',
            'lens_indexes.*.price.min'     => 'Цената за индекс не може да бъде отрицателна.',
        ];
    }
}
