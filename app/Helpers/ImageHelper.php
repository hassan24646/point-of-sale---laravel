<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageHelper
{
    public static function saveImage($file, $folder)
    {
        if ($file && $file->isValid()) {
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/' . $folder), $filename);
            return 'uploads/' . $folder . '/' . $filename;
        }
        return null;
    }
    

    public static function saveImageFromApi($base64Image, $path)
    {
        // dd($base64Image);
        $originalImage = base64_decode($base64Image);

        $manager = new ImageManager(new Driver());

        // Read the image
        $image = $manager->read($originalImage);

        // Define the storage path
        $originalPath = 'public/' . $path;

        // Generate a unique filename
        $filename = uniqid() . '.png';

        // Save the image to the storage
        Storage::put($originalPath . '/' . $filename, (string) $image->toPng());

        // Return the path to the saved image
        return $path . '/' . $filename;
    }


    public function deleteImage($path)
    {
        $image_path = public_path() . $path;
        unlink($image_path);
    }


    // composer require intervention/image

    // in config/app.php add to $providers
    // Intervention\Image\ImageServiceProvider::class
    // add to aliases
    // 'Image' => Intervention\Image\Facades\Image::class

}
