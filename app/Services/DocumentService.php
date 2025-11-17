<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    protected const BASE_PATH = 'orders';
    protected const MAX_FILE_SIZE = 5120; // 5MB in KB

    public function uploadDocument(Order $order, UploadedFile $file, string $type): OrderDocument
    {
        $this->validateFile($file);

        $path = $this->storeFile($order, $file);

        return OrderDocument::create([
            'order_id' => $order->id,
            'type' => $type,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
        ]);
    }

    public function uploadMultipleDocuments(Order $order, array $files, array $types): array
    {
        $documents = [];
        
        foreach ($files as $index => $file) {
            if ($file instanceof UploadedFile) {
                $type = $types[$index] ?? 'lainnya';
                $documents[] = $this->uploadDocument($order, $file, $type);
            }
        }

        return $documents;
    }

    public function deleteDocument(OrderDocument $document): bool
    {
        if (Storage::disk('public')->exists($document->path)) {
            Storage::disk('public')->delete($document->path);
        }
        return $document->delete();
    }

    protected function storeFile(Order $order, UploadedFile $file): string
    {
        $orderPath = self::BASE_PATH . '/' . $order->id;
        return $file->store($orderPath, 'public');
    }

    protected function validateFile(UploadedFile $file): void
    {
        if ($file->getSize() > self::MAX_FILE_SIZE * 1024) {
            throw new \Exception('File terlalu besar. Maksimal ' . self::MAX_FILE_SIZE . 'KB');
        }

        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $allowed)) {
            throw new \Exception('Tipe file tidak didukung');
        }
    }

    public function getDocumentUrl(OrderDocument $document): string
    {
        return Storage::disk('public')->url($document->path);
    }

    public function getDocumentPath(OrderDocument $document): string
    {
        return Storage::disk('public')->path($document->path);
    }
}
