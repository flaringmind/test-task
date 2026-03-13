<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

class MediaRepository
{
    public function addMediaToMediaCollection(Model $model, array $files, string $collectionName): void
    {
        foreach ($files as $file) {
            $model
                ->addMedia($file)
                ->toMediaCollection($collectionName);
        }
    }
}
