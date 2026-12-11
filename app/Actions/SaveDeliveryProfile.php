<?php

namespace App\Actions;

use App\Models\DeliveryProfile;
use App\Support\CurrentAccount;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class SaveDeliveryProfile
{
    public function handle(array $data, ?DeliveryProfile $profile = null): DeliveryProfile
    {
        $accountId = app(CurrentAccount::class)->id();
        abort_if($accountId === null || ($profile !== null && (int) $profile->account_id !== $accountId), 403);
        Gate::authorize($profile === null ? 'create' : 'update', $profile ?? DeliveryProfile::class);

        $data['name'] = trim((string) ($data['name'] ?? ''));
        $data = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'allowed_countries' => ['present', 'array'],
            'allowed_countries.*' => ['string', 'regex:/^[A-Z]{2}$/D'],
            'allowed_devices' => ['present', 'array'],
            'allowed_devices.*' => [Rule::in(['mobile', 'desktop'])],
            'blocked_asns' => ['nullable', 'array'],
            'blocked_asns.*' => ['string', 'regex:/^(?:AS)?[1-9][0-9]{0,9}$/iD', 'max:12'],
            'block_datacenter_ips' => ['required', 'boolean'],
            'required_query_params' => ['nullable', 'array'],
            'required_query_params.*' => ['string', 'regex:/^[a-zA-Z0-9_-]+$/D', 'max:100'],
            'block_empty_referer' => ['required', 'boolean'],
        ])->validate();

        $data['blocked_asns'] = array_values(array_unique(array_map(
            fn (string $asn): int => (int) preg_replace('/^AS/i', '', $asn),
            $data['blocked_asns'] ?? [],
        ))) ?: null;
        $data['required_query_params'] = array_values(array_unique($data['required_query_params'] ?? [])) ?: null;

        $profile ??= new DeliveryProfile;
        $profile->fill($data)->save();

        return $profile;
    }
}
