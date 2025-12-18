<?php

namespace App\Http\Controllers\Files;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Media;
use App\Enums\MediaContext;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{  
    static $default = 'default.jpg';
    static $diskName = 'fundly';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
        'campaign' => ['mp4', 'avi', 'mov', 'mkv', 'webm', 'gif', 'png', 'jpg', 'jpeg', 'svg'],
    ];

    private static function isValidType(string $type) {
        return array_key_exists($type, self::$systemTypes);
    }

    private static function defaultAsset(string $type) {
        return asset('uploads_'.$type . '_media/' . self::$default);
    }

    private static function getFileName(string $type, int $id) {
        $fileName = null;
        switch($type) {
            case 'profile':
                $user = User::find($id);
                if ($user && $user->profilePicture) {
                    $fileName = $user->profilePicture->relative_path;
                }
                break;
            case 'campaign':
                $media = Media::find($id);
                if ($media) {
                    $fileName = $media->relative_path;
                }
                break;
        }
        return $fileName;
    }

    static function get(string $type, int $id) {
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }

        $fileName = self::getFileName($type, $id);
        if ($fileName) {
            return asset($fileName);
        }

        return self::defaultAsset($type);
    }

    function upload(Request $request) {
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        
        if (!$file) {
            return redirect()->back()->withErrors(['file' => 'No file uploaded']);
        }

        if (!self::isValidType($type)) {
            return redirect()->back()->withErrors(['file' => 'Invalid file type']);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::$systemTypes[$type])) {
            return redirect()->back()->withErrors(['file' => 'Invalid file extension']);
        }

        $context = match($type) {
            'profile' => MediaContext::PROFILE,
            'campaign' => MediaContext::CAMPAIGN,
            default => null,
        };

        if (!$context) {
            return redirect()->back()->withErrors(['file' => 'Invalid context']);
        }

        $fileName = $file->hashName();
        $file->storeAs($type, $fileName, self::$diskName);

        return redirect()->back()->with('success', 'File uploaded successfully');
    }

    function delete(Request $request) {
        $type = $request->type;
        $id = $request->id;

        if (!self::isValidType($type)) {
            return redirect()->back()->withErrors(['file' => 'Invalid file type']);
        }

        $fileName = self::getFileName($type, $id);
        if ($fileName && Storage::disk(self::$diskName)->exists($fileName)) {
            Storage::disk(self::$diskName)->delete($fileName);
        }

        return redirect()->back()->with('success', 'File deleted successfully');
    }
}
