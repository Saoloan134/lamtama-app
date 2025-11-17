<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class UploadDocumentsRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'documents' => 'required|array',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
            'document_types.*' => 'required|string|in:akta_kematian,ktp,surat_kuasa,surat_keterangan,lainnya',
        ];
    }

    public function messages()
    {
        return [
            'documents.required' => 'Silakan upload minimal satu dokumen',
            'documents.array' => 'Format dokumen tidak valid',
            'documents.*.mimes' => 'Dokumen harus berformat PDF, JPG, atau PNG',
            'documents.*.max' => 'Ukuran dokumen maksimal 5MB',
            'document_types.*.required' => 'Tipe dokumen harus ditentukan',
        ];
    }
}
