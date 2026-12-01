<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\User\User;
use App\Services\Notification\ApprovalNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationApiController extends Controller
{
    public function __construct(private readonly ApprovalNotificationService $notificationService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User)) {
            return response()->json([
                'success' => true,
                'message' => 'Notifikasi persetujuan.',
                'data' => ['applications' => 0, 'dp_requests' => 0, 'settlements' => 0, 'total' => 0],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan notifikasi persetujuan.',
            'data' => $this->notificationService->getSummaryForUser($actor),
        ]);
    }
}
