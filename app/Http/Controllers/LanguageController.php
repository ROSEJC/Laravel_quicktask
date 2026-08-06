<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
class LanguageController extends Controller
{
    public function changeLanguage(Request $request, $language)
    {
        // Kiểm tra danh sách ngôn ngữ hợp lệ (tùy chọn)
        if (in_array($language, ['en', 'vi'])) {
            Session::put('locale', $language);
        }
        $previousUrl = url()->previous();
        if (str_contains($previousUrl, '/locale/') || $previousUrl === $request->fullUrl()) {
            return redirect('/');
        }
        return redirect()->back();
    }
}
