<?php

namespace App\Services;

use App\Models\ApprovalHistory;
use App\Models\ApprovalRequest;
use App\Models\Workflow;

/**
 * Contract dùng chung giữa DEV 1 (Kho/Mua hàng), DEV 3 (Nghỉ phép/Onboarding) và DEV 2 (Workflow Engine).
 * DEV 2 sẽ hoàn thiện logic định tuyến nhiều cấp bên trong file này;
 * DEV 1 & DEV 3 chỉ cần gọi submit() và approve() mà không cần sửa code.
 */
class ApprovalService
{
    /**
     * Gửi một yêu cầu mới vào luồng phê duyệt.
     */
    public function submit(string $type, int $referenceId, int $requesterId): ApprovalRequest
    {
        $workflow = Workflow::where('type', $type)->firstOrFail();

        $request = ApprovalRequest::create([
            'workflow_id' => $workflow->id,
            'requester_id' => $requesterId,
            'reference_type' => $type,
            'reference_id' => $referenceId,
            'current_step' => 1,
            'status' => 'pending',
        ]);

        ApprovalHistory::create([
            'request_id' => $request->id,
            'actor_id' => $requesterId,
            'action' => 'submitted',
            'comment' => 'Khởi tạo yêu cầu phê duyệt',
        ]);

        return $request;
    }

    /**
     * Mock tạm thời để DEV 1 & DEV 3 test luồng duyệt; DEV 2 sẽ thay bằng logic kiểm tra cấp duyệt thật.
     */
    public function approve(ApprovalRequest $request, int $actorId, ?string $comment = null): ApprovalRequest
    {
        $request->update(['status' => 'approved']);

        ApprovalHistory::create([
            'request_id' => $request->id,
            'actor_id' => $actorId,
            'action' => 'approved',
            'comment' => $comment ?? 'Đã phê duyệt',
        ]);

        return $request->refresh();
    }

    public function reject(ApprovalRequest $request, int $actorId, string $comment): ApprovalRequest
    {
        $request->update(['status' => 'rejected']);

        ApprovalHistory::create([
            'request_id' => $request->id,
            'actor_id' => $actorId,
            'action' => 'rejected',
            'comment' => $comment,
        ]);

        return $request->refresh();
    }
}
