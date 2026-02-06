<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class DatabaseController extends Controller
{
    public function store(Request $request)
{
    // 1. Validation
    $validated = $request->validate([
        'username' => 'required|email', // بدلنا string لـ email حيت هو اللي عندك
        'password' => 'required|string',
    ]);

    // 2. البحث عن المستخدم باستعمال الـ Email والجدول الصحيح users
    $user = DB::table('users')
              ->where('email', $validated['username'])
              ->first();

    // 3. التحقق من وجود المستخدم ومطابقة كلمة المرور المشفرة
    // كنستعملو Hash::check حيت المود باس مكنقارنوهش نيشان بـ "where"
    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return redirect()->back()->with('error', 'Le nom d\'utilisateur ou le mot de passe est incorrect.');
    }

    // 4. تسجيل الدخول يدوياً (اختياري ولكن مهم باش السيستم يعرف شكون دخل)
    // Auth::loginUsingId($user->id);

    return redirect()->route('dashboard')->with('message', 'Bienvenue sur le tableau de bord !');
}}


