<?php

namespace App\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;

class DestroyEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event && $event->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [];
    }
}
