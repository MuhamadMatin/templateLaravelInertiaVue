<?php
namespace App\Http\Controllers;
use Inertia\Inertia;

class IndexController extends Controller
{
  public function index()
  {
    return Inertia::render('index');
  }

  public function login()
  {
    return Inertia::render('Auth/login');
  }
  public function register()
  {
    return Inertia::render('Auth/register');
  }
}
