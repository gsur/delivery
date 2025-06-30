<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateDelivery extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Измените на true, если хотите разрешить всем пользователям
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //Обязательные параметры
            'to' => 'required|string',
            'weight' => 'required|numeric',
            'service' => 'required|string|in:' . implode(',',  array_keys( config('services.delivery.services', [] ) ) ),
            // Формат: "длина*ширина*высота" указан в сантиметрах, например "100*50*30"
            'dimensions' => 'required|regex:/^\d+\*\d+\*\d+$/',

            //Необязательные параметры
            'count' => 'numeric|min:1',
            'price' => 'numeric',
                /**
                 * card (карта)
                 * cash (наличные)
                 * cashless (безналичный расчёт)
                 * prepay (специальный тип: предоплата)
                 * upon_receipt (специальный тип: оплата при получении).
                 */
            'payment' => 'string|in:card, cash, cashless, prepay, upon_receipt',
            'offers' => 'array',
            'offers.*' => 'json|nullable',
            'address' => 'string',
            'force' => 'boolean',
        ];
    }

    public function wantsJson()
    {
        // Возвращаем true, чтобы указать, что запрос ожидает JSON-ответ
        return false;
    }
}
