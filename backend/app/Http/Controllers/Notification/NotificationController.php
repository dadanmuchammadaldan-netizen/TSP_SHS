<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Services\Notification\ApprovalNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(private readonly ApprovalNotificationService $notificationService)
    {
    }

    public function summary(Request $request): JsonResponse
    {
        return response()->json(
            $this->notificationService->getSummaryForUser($request->user())
        );
    }
}
