<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::post('/pi-login', function (Request $request) {
    $piUser = $request->input('user.username');
    $uid = $request->input('user.uid');
    $accessToken = $request->input('accessToken');

    if (!$uid || !$piUser || !$accessToken) {
        return response()->json(['message' => 'بيانات مفقودة من Pi Browser'], 422);
    }

    $user = User::query()->where('pi_uid', $uid)->first();
    if (!$user) {
        return response()->json(['message' => 'المستخدم غير مسجّل في النظام'], 404);
    }

    $user->username = $piUser;
    $user->access_token = $accessToken;
    $user->save();

    return response()->json(['message' => "تم تسجيل دخول $piUser بنجاح!"], 200);
});
