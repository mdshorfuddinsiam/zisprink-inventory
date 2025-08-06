<?php

namespace App\Services;

use File;

class ImageService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function imageStore($request, $imageName, $folderName){
    	$image = $request->file('image');
        $name = $imageName.time().uniqid().rand(1111, 9999).'.'.$image->getClientOriginalExtension();
        $folder = "uploads/{$folderName}/";
        $image->move($folder,$name);
        return $folder.$name;
    }

    public function imageUpdate($request, $imageName, $folderName, $old_image){
    	if(File::exists($old_image)){
            File::delete($old_image);
        }
    	$image = $request->file('image');
        $name = $imageName.time().uniqid().rand(1111, 9999).'.'.$image->getClientOriginalExtension();
        $folder = "uploads/{$folderName}/";
        $image->move($folder,$name);
        return $folder.$name;
    }

    public function imageDelete($old_image){
    	if(File::exists($old_image)){
            File::delete($old_image);
        }
    }
}
