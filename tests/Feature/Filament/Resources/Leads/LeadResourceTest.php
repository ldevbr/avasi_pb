<?php

namespace Tests\Feature\Filament\Resources\Leads;

use App\Actions\CreateAccountForUser;
use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Lead;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\Concerns\CreatesForms;
use Tests\TestCase;

class LeadResourceTest extends TestCase
{
    use CreatesForms, LazilyRefreshDatabase;

    private function customerSite(): Site
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return Site::factory()->for($account)->create();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function leadOn(Site $site, array $data, LeadStatus $status = LeadStatus::Accepted): Lead
    {
        $form = $this->formWith(site: $site, settings: ['webhook_url' => 'https://hooks.exemplo.com/lead']);
        $lead = new Lead(['site_id' => $site->id, 'form_id' => $form->id, 'data' => $data, 'status' => $status, 'tags' => [], 'utm' => []]);
        $lead->account_id = $site->account_id;
        $lead->save();
        app(CurrentAccount::class)->clear();

        return $lead;
    }

    public function test_lists_only_the_leads_of_the_account(): void
    {
        $site = $this->customerSite();
        $own = $this->leadOn($site, ['email' => 'ana@exemplo.com']);
        $foreign = $this->leadOn(Site::factory()->create(), ['email' => 'outro@exemplo.com']);

        Livewire::test(ListLeads::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign]);
    }

    public function test_blocked_lead_can_be_accepted_anyway(): void
    {
        Queue::fake();
        $lead = $this->leadOn($this->customerSite(), ['email' => 'ana@exemplo.com'], LeadStatus::Blocked);

        Livewire::test(ListLeads::class)
            ->callAction(TestAction::make('accept')->table($lead))
            ->assertNotified(__('leads.notifications.accepted'));

        $this->assertSame(LeadStatus::Accepted, $lead->refresh()->status);
    }

    public function test_csv_export_neutralizes_spreadsheet_formulas(): void
    {
        $this->leadOn($this->customerSite(), ['nome' => '=HYPERLINK("http://evil")', 'email' => 'ana@exemplo.com']);

        $response = Livewire::test(ListLeads::class)->callAction('export');

        $response->assertFileDownloaded();
        $csv = base64_decode(data_get($response->effects, 'download.content'));
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString('ana@exemplo.com', $csv);
    }
}
