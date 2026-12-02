<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class LedgerMovementRequest extends FormRequest
{
    private const MAX_INTEGER = 2147483647;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'writeday' => ['required', 'date_format:Y-m-d'],
            'products_id' => ['required', 'integer', 'exists:products,id'],
            'price' => ['required', 'integer', 'min:0', 'max:'.self::MAX_INTEGER],
            $this->quantityField() => ['required', 'integer', 'min:1', 'max:'.self::MAX_INTEGER],
            'bigo' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'writeday.required' => '날짜는 필수입력입니다.',
            'writeday.date_format' => '날짜형식이 잘못되었습니다.',
            'products_id.required' => '제품명은 필수입력입니다.',
            'products_id.exists' => '등록된 제품을 선택하세요.',
        ];
    }

    public function movement(): array
    {
        $input = $this->validated();
        $field = $this->quantityField();
        $price = (int) $input['price'];
        $quantity = (int) $input[$field];

        if ($price > intdiv(self::MAX_INTEGER, $quantity)) {
            throw ValidationException::withMessages(['prices' => '합계가 저장할 수 있는 범위를 초과했습니다.']);
        }

        return [
            'io' => $field === 'numo' ? 1 : 0,
            'writeday' => $input['writeday'],
            'products_id' => (int) $input['products_id'],
            'price' => $price,
            'numi' => $field === 'numi' ? $quantity : 0,
            'numo' => $field === 'numo' ? $quantity : 0,
            'prices' => $price * $quantity,
            'bigo' => $input['bigo'] ?? null,
        ];
    }

    private function quantityField(): string
    {
        return $this->routeIs('jangbuo.*') ? 'numo' : 'numi';
    }
}
