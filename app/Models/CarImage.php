<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarImage extends Model
{
    protected $fillable = ['car_id', 'file_path', 'original_name', 'sort_order'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function url(): string
    {
        $seedPath = base_path("python-services/image-service/storage/{$this->file_path}");
        $uploadPath = storage_path("app/public/car-images/{$this->file_path}");

        if (file_exists($seedPath) || file_exists($uploadPath)) {
            return route('cars.image', ['filename' => $this->file_path]);
        }

        $base = rtrim(config('services.image_service.url', 'http://127.0.0.1:8002'), '/');
        return "{$base}/images/{$this->file_path}";
    }
}
