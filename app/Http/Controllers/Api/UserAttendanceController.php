<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserLogStatus;
use App\Http\Controllers\Controller;
use App\Models\User\UserLogs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserAttendanceController extends Controller
{
    public function toggle(Request $request): JsonResponse
    {
        $user = $request->user();

        $lastLog = UserLogs::query()
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        $status = ($lastLog?->status === UserLogStatus::ARRIVED)
            ? UserLogStatus::LEFT
            : UserLogStatus::ARRIVED;

        $log = UserLogs::create([
            'user_id' => $user->id,
            'status' => $status->value,
        ]);

        $message = $status === UserLogStatus::ARRIVED
            ? 'Успішно: прийшов'
            : 'Успішно: пішов';

        return response()->json([
            'message' => $message,
            'status' => $status->value,
            'data' => $log,
        ], 201);
    }
}
