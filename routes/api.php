<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::post('/pi-login', function (Request $request) {

    // بيانات المستخدم من Pi Browser
    $piUser = $request->user['username'];
    $uid = $request->user['uid'];
    $accessToken = $request->accessToken;

    // تخزين أو تحديث المستخدم في قاعدة البيانات
    DB::table('users')->updateOrInsert(
        ['pi_uid' => $uid],
        [
            'username' => $piUser,
            'access_token' => $accessToken,
        ]
    );

    return response()->json([
        "message" => "تم تسجيل دخول $piUser بنجاح!"
    ]);
});
