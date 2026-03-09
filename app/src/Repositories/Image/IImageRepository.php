<?php
// App/Repositories/Image/IImageRepository.php
namespace App\Repositories\Image;

use App\Models\Image;

interface IImageRepository
{
  
    public function findByEventAndTypes(int $eventId, array $types): array;
}
