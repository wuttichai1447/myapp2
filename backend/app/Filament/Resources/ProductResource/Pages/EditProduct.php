<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Mutate form data before saving the record.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // จัดการรูปภาพ: ถ้ามีการอัปโหลดไฟล์ ให้ใช้ไฟล์ที่อัปโหลด, ถ้าไม่มีให้ใช้ URL
        if (isset($data['image']) && $data['image']) {
            // ถ้าเป็น array (Filament file upload) ให้ใช้ path แรก
            if (is_array($data['image'])) {
                $data['image'] = !empty($data['image']) ? \Storage::disk('public')->url($data['image'][0]) : null;
            }
            // ถ้าเป็น path ของไฟล์ที่อัปโหลด ให้แปลงเป็น URL
            elseif (!filter_var($data['image'], FILTER_VALIDATE_URL)) {
                $data['image'] = \Storage::disk('public')->url($data['image']);
            }
        } elseif (isset($data['image_url']) && $data['image_url']) {
            // ถ้าไม่มีไฟล์ที่อัปโหลด แต่มี URL ให้ใช้ URL
            $data['image'] = $data['image_url'];
        }

        // ลบ image_url ออกเพราะไม่ได้เก็บใน database
        unset($data['image_url']);

        return $data;
    }
}
