<?php

namespace App\Services\AI;

use App\Models\AiLog;

/**
 * Contract dùng chung cho 6 AI Agents (DEV 2 triển khai API thật + Laravel Queue).
 * DEV 1 & DEV 3 có thể gọi analyze() ngay để test hiển thị cảnh báo trên giao diện.
 */
class AIService
{
    /**
     * @return array{summary: string, warnings: array<int, string>}
     */
    public function analyze(string $agentName, string $referenceType, int $referenceId, array $payload = []): array
    {
        $mockResult = [
            'summary' => "[Mock {$agentName}] Đã tiếp nhận dữ liệu để phân tích.",
            'warnings' => [],
        ];

        AiLog::create([
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'agent_name' => $agentName,
            'summary' => $mockResult['summary'],
            'warning_json' => $mockResult['warnings'],
        ]);

        return $mockResult;
    }
}
