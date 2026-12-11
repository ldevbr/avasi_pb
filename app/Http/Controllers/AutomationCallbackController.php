<?php

namespace App\Http\Controllers;

use App\Actions\CompleteAutomationTask;
use App\Enums\AutomationTaskStatus;
use App\Models\AutomationTask;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Answer of the automation service for one task. The signature is checked
 * by VerifyAutomationSignature; the task must belong to the account named
 * in the answer. Repeated answers are accepted and ignored.
 */
class AutomationCallbackController extends Controller
{
    public function __invoke(Request $request, CompleteAutomationTask $complete): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'uuid'],
            'account_id' => ['required', 'integer'],
            'status' => ['required', Rule::in([AutomationTaskStatus::Completed->value, AutomationTaskStatus::Failed->value])],
            'result' => ['nullable', 'array'],
            'error' => ['nullable', 'string', 'max:1000'],
        ]);

        $task = AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)
            ->where('uuid', $data['id'])
            ->where('account_id', $data['account_id'])
            ->first();

        abort_if($task === null, 404);

        $applied = $complete->handle($task, AutomationTaskStatus::from($data['status']), $data['result'] ?? null, $data['error'] ?? null);

        return response()->json(['applied' => $applied]);
    }
}
