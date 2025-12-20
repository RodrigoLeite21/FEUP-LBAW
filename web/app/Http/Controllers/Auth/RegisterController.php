<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Enums\MediaContext;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Str;
use Illuminate\Http\UploadedFile;
use App\Models\User;

class RegisterController extends Controller
{
    private function getInitials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));
        $initials = '';

        foreach ($words as $word) {
            $initials .= strtoupper($word[0]);
        }

        return substr($initials, 0, 2);
    }

    private function randomColor(): array
    {
        return [
            'r' => rand(50, 200),
            'g' => rand(50, 200),
            'b' => rand(50, 200),
        ];
    }

    private function createAvatar(string $initials, array $color): string
    {
        $width = 300;
        $height = 300;
        $fontSize = 100;

        $img = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($img, $color['r'], $color['g'], $color['b']);
        imagefill($img, 0, 0, $bg);

        $white = imagecolorallocate($img, 255, 255, 255);

        $fontPath = storage_path('app/private/fonts/Inter-Bold.ttf');

        $bbox = imagettfbbox($fontSize, 0, $fontPath, $initials);
        $textWidth = $bbox[2] - $bbox[0];
        $textHeight = $bbox[1] - $bbox[7];

        $x = ($width - $textWidth) / 2;
        $y = ($height + $textHeight) / 2;

        imagettftext($img, $fontSize, 0, $x, $y, $white, $fontPath, $initials);

        $filename = Str::uuid() . '.png';
        $fullPath = storage_path('app/public/uploads/' . $filename);

        imagepng($img, $fullPath);
        imagedestroy($img);

        return $filename;
    }



    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        DB::beginTransaction();

        try {
            $mediaId = null;

            $request->validate([
                'name' => ['required', 'string', 'max:250'],
                'username' => ['required', 'string', 'max:64', 'unique:users'],
                'email' => ['required', 'email', 'max:250', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'picture' => ['nullable', 'file'],
            ]);

            if ($request->hasFile('picture')) {
                $media = Media::upload($request->file('picture'), MediaContext::PROFILE);
                $mediaId = $media->id;
            } else {
                $initials = $this->getInitials($request->name);
                $color = $this->randomColor();
                $path = $this->createAvatar($initials, $color);
                $file = new UploadedFile(
                    storage_path("app/public/uploads/{$path}") ,
                    basename($path),
                    'image/png',
                    null,
                    true
                );
                $media = Media::upload($file, MediaContext::PROFILE);
                $mediaId = $media->id;
            }
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->username,
                'hashed_password' => $request->password,
                'profile_picture' => $mediaId ?? ""
            ]);

            DB::commit();
        } catch (ValidationException $e) {
            DB::rollBack();
            error_log($e->getMessage());
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            error_log($e->getMessage());
            return redirect()->back()
                ->withErrors(['register_error' => 'Registration failed, please try again.']);
        }

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        $request->session()->regenerate();

        return redirect()->route('home')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
