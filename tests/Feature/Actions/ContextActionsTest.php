<?php

namespace Tests\Feature\Actions;

use App\Actions\DeleteContext;
use App\Actions\LinkContexts;
use App\Actions\SaveContextEntry;
use App\Actions\SetEntryHidden;
use App\Actions\UpdateContext;
use App\Enums\ContextEntryKind;
use App\Enums\ContextType;
use App\Models\Context;
use App\Models\Site;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class ContextActionsTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    public function test_a_context_cannot_move_under_its_own_descendant(): void
    {
        [$company, $product] = $this->companyAndProduct();

        $this->expectException(ValidationException::class);

        app(UpdateContext::class)->handle($company, 'Escola Fluent', ContextType::Company, $product->id);
    }

    public function test_a_context_with_children_is_not_deleted(): void
    {
        [$company, $product] = $this->companyAndProduct();

        try {
            app(DeleteContext::class)->handle($company);
            $this->fail('A context with children must not be deleted.');
        } catch (ValidationException) {
            $this->assertModelExists($company);
        }

        app(DeleteContext::class)->handle($product);
        $this->assertModelMissing($product);
    }

    public function test_only_inherited_entries_can_be_hidden(): void
    {
        [, $product] = $this->companyAndProduct();
        $own = $this->entryIn($product, ContextEntryKind::Competitor, ['name' => 'Inglês Express']);

        $this->expectException(ValidationException::class);

        app(SetEntryHidden::class)->handle($product, $own, true);
    }

    public function test_entry_keeps_only_the_kind_fields(): void
    {
        [$company] = $this->companyAndProduct();

        $entry = app(SaveContextEntry::class)->handle($company, ContextEntryKind::Competitor, ['name' => ' Curso Alfa ', 'price' => 'R$ 497', 'secret' => 'x']);

        $this->assertSame(['name' => 'Curso Alfa', 'price' => 'R$ 497'], $entry->data);
    }

    public function test_contexts_of_another_account_cannot_be_linked(): void
    {
        [$company] = $this->companyAndProduct();
        $foreign = Context::factory()->create();
        $site = Site::factory()->for($company->account)->create();

        $this->expectException(ValidationException::class);

        app(LinkContexts::class)->handle($site, [$company->id, $foreign->id]);
    }
}
