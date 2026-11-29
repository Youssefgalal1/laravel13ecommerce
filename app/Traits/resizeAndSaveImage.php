<?php
namespace App\Traits; 

use Illuminate\Support\Facades\Image;

trait resizeAndSaveImage
{
    public function resizeAndSaveImage($image, $imageName, $folder , $width, $height)
    {
        $imagePath = public_path($folder);
        if(!file_exists($imagePath)){
            mkdir($imagePath, 0755, true);
        }
        Image::decode($image)->resize($width,$height)->save($imagePath . '/' . $imageName);
    }
}