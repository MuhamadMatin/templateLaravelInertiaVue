<?php
namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
  public function redirectToProvider()
  {
    return Socialite::driver('google')->redirect();
  }
  public function handleLoginGoogle()
  {
    try {
      $google = Socialite::driver('google')->user();
      $user   = User::where('provider_auth', 'google')->where('id_auth_user', $google->id)->first();

      if (! $user) {
        $user = User::create([
          'id_user'       => strtotime(now()) . uniqid(),
          'name'          => $google->name,
          'username'      => $google->user->nickname ?? $google->name . uniqid(),
          'email'         => $google->email,
          'password'      => Hash::make(env('NEW_USER_PASSWORD')),
          'id_auth_user'  => $google->id,
          'provider_auth' => 'google',
          'created_at'    => now(),
          'created_by'    => 'controller',
          'updated_at'    => NULL,
        ]);
      }

      Auth::login($user);

      return redirect('/dashboard');
    } catch (Exception $e) {
      return redirect('/login');
    }
  }

  public function handleRegisterGoogle()
  {
    try {
      $google = Socialite::driver('google')->user();

      $user = User::create([
        'id_user'       => strtotime(now()) . uniqid(),
        'name'          => $google->name,
        'username'      => $google->user->nickname ?? $google->name . uniqid(),
        'email'         => $google->email,
        'password'      => Hash::make(env('NEW_USER_PASSWORD')),
        'id_auth_user'  => $google->id,
        'provider_auth' => 'google',
        'created_at'    => now(),
        'created_by'    => 'controller',
        'updated_at'    => NULL,
      ]);

      return redirect('/login');
    } catch (Exception $e) {
      return redirect('/register');
    }
  }
}
