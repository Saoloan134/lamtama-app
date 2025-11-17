<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required|date_format:H:i',
            'location_address' => 'required|string|min:10|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'special_requests' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'scheduled_date.required' => 'Tanggal jadwal harus dipilih',
            'scheduled_date.after' => 'Tanggal jadwal harus di hari depan',
            'scheduled_time.required' => 'Waktu jadwal harus dipilih',
            'location_address.required' => 'Alamat lokasi harus diisi',
            'location_address.min' => 'Alamat lokasi minimal 10 karakter',
        ];
    }
}
