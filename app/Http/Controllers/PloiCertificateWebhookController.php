<?php

namespace App\Http\Controllers;

use App\Actions\MarkDomainProvisioned;
use App\Models\Domain;
use App\Support\CurrentAccount;
use Illuminate\Http\Response;

/**
 * Called by Ploi when a tenant certificate is issued. The URL is signed per
 * domain (checked by the `signed` middleware); there is no user session.
 * Idempotent, and it answers the same whatever the domain state.
 */
class PloiCertificateWebhookController extends Controller
{
    public function __invoke(int $domain, CurrentAccount $currentAccount, MarkDomainProvisioned $markProvisioned): Response
    {
        $record = Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->with('account')->find($domain);

        if ($record !== null) {
            $currentAccount->set($record->account);
            $markProvisioned->handle($record);
        }

        return response()->noContent();
    }
}
