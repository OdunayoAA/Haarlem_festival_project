<?php
// App/Repository/Image/IImageRepository.php
namespace App\Repository\Image;

use App\Models\Image;

interface IImageRepository
{
  
    public function findByEventAndTypes(int $eventId, array $types): array;
}