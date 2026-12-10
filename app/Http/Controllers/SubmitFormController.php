<?php

namespace App\Http\Controllers;

use App\Actions\ResolveSiteDomain;
use App\Actions\SubmitLead;
use App\Models\Form;
use App\PageBuilder\FormSchema;
use App\Support\CurrentAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Public form submissions on customer site hosts (POST /_pb/forms/{form}).
 * No session or CSRF (anonymous visitors on any domain); throttled per IP
 * and protected by the honeypot. The form must belong to the host's site.
 * Answers JSON to the page script, or redirects when JavaScript is off.
 */
class SubmitFormController extends Controller
{
    public function __invoke(Request $request, int $form, ResolveSiteDomain $resolveSiteDomain, CurrentAccount $currentAccount, SubmitLead $submitLead): JsonResponse|RedirectResponse
    {
        $domain = $resolveSiteDomain->handle($request->getHost());

        abort_if($domain === null, 404);

        $currentAccount->set($domain->account);

        $formModel = Form::query()->where('site_id', $domain->site_id)->findOrFail($form);
        $page = $request->filled('_page') ? $domain->site->pages()->find($request->integer('_page')) : null;
        $variant = $page !== null && $request->filled('_variant') ? $page->variants()->find($request->integer('_variant')) : null;

        $utm = collect(FormSchema::UTM_PARAMETERS)
            ->mapWithKeys(fn (string $key): array => [$key => mb_substr(trim((string) $request->input($key, '')), 0, 120)])
            ->filter()
            ->all();

        try {
            $result = $submitLead->handle($formModel, $request->except(['_page', '_variant', ...FormSchema::UTM_PARAMETERS]), [
                'page' => $page,
                'variant' => $variant,
                'utm' => $utm,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (ValidationException $exception) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'invalid', 'errors' => $exception->errors()], 422);
            }

            return redirect()->away($domain->url($page?->publicPath() ?? '/'));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
                'redirect' => $result['redirect'],
            ]);
        }

        $target = $result['redirect'] ?? $page?->publicPath() ?? '/';

        return redirect()->away(str_starts_with($target, '/') ? $domain->url($target) : $target);
    }
}
