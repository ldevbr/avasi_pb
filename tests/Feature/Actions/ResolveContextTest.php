<?php

namespace Tests\Feature\Actions;

use App\Actions\LinkContexts;
use App\Actions\ResolveContext;
use App\Actions\SetEntryHidden;
use App\Enums\ContextEntryKind;
use App\Enums\ContextType;
use App\Models\Context;
use App\Models\Creative;
use App\Models\Page;
use App\Models\Site;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class ResolveContextTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $resolved
     * @return list<string>
     */
    private function titles(array $resolved, ContextEntryKind $kind): array
    {
        return array_map(fn (array $item): string => $item['entry']->title(), $resolved['entries'][$kind->value] ?? []);
    }

    public function test_lists_accumulate_down_the_tree_minus_hidden_entries(): void
    {
        [$company, $product] = $this->companyAndProduct();
        $alfa = $this->entryIn($company, ContextEntryKind::Competitor, ['name' => 'Curso Alfa']);
        $this->entryIn($company, ContextEntryKind::Competitor, ['name' => 'Talk Já']);
        $this->entryIn($product, ContextEntryKind::Competitor, ['name' => 'Inglês Express']);
        $offer = Context::factory()->childOf($product, ContextType::Offer)->create();

        app(SetEntryHidden::class)->handle($product, $alfa, true);

        $resolved = app(ResolveContext::class)->forContext($offer);

        $this->assertSame(['Talk Já', 'Inglês Express'], $this->titles($resolved, ContextEntryKind::Competitor));
        $this->assertSame(['Curso Alfa', 'Talk Já'], $this->titles(app(ResolveContext::class)->forContext($company), ContextEntryKind::Competitor));
        $this->assertTrue($resolved['entries']['competitor'][0]['inherited']);
    }

    public function test_child_replaces_keyed_entries_and_segmentation_values(): void
    {
        [$company, $product] = $this->companyAndProduct();
        $company->update(['country' => 'BR', 'ticket' => 'high', 'platforms' => ['meta']]);
        $product->update(['ticket' => 'medium']);
        $this->entryIn($company, ContextEntryKind::Product, ['label' => 'Garantia', 'value' => '7 dias']);
        $this->entryIn($product, ContextEntryKind::Product, ['label' => ' garantia ', 'value' => '30 dias']);

        $resolved = app(ResolveContext::class)->forContext($product);

        $this->assertSame(['ticket' => 'medium', 'country' => 'BR', 'platforms' => ['meta']], $resolved['segmentation']);
        $this->assertCount(1, $resolved['entries']['product']);
        $this->assertSame('30 dias', $resolved['entries']['product'][0]['entry']->value('value'));
    }

    public function test_entity_unites_its_parents_contexts_with_its_own(): void
    {
        [$company, $product] = $this->companyAndProduct();
        $other = Context::factory()->for($company->account)->create(['name' => 'Agência']);
        $this->entryIn($company, ContextEntryKind::BrandVoice, ['label' => 'Tom', 'value' => 'Formal']);
        $this->entryIn($other, ContextEntryKind::BrandVoice, ['label' => 'Tom', 'value' => 'Descontraído']);
        $this->entryIn($other, ContextEntryKind::Audience, ['name' => 'Iniciantes']);
        $site = Site::factory()->for($company->account)->create();
        $page = Page::factory()->for($site)->create();

        app(LinkContexts::class)->handle($site, [$product->id]);
        app(LinkContexts::class)->handle($page, [$other->id]);

        $resolved = app(ResolveContext::class)->forEntity($page);

        $this->assertSame(['Escola Fluent', 'Inglês básico', 'Agência'], array_map(fn (Context $context): string => $context->name, $resolved['contexts']));
        $this->assertSame('Descontraído', $resolved['entries']['brand_voice'][0]['entry']->value('value'));
        $this->assertSame(['Iniciantes'], $this->titles($resolved, ContextEntryKind::Audience));
    }

    public function test_package_carries_reference_creatives_but_not_discarded_ones(): void
    {
        [$company, $product] = $this->companyAndProduct();
        Creative::factory()->for($company)->create(['account_id' => $company->account_id, 'is_reference' => true, 'hook' => 'pergunta']);
        Creative::factory()->for($company)->discarded()->create(['account_id' => $company->account_id, 'is_reference' => true, 'hook' => 'descartado']);
        Creative::factory()->for($product)->create(['account_id' => $company->account_id, 'is_reference' => false]);

        $resolver = app(ResolveContext::class);
        $package = $resolver->package($resolver->forContext($product));

        $this->assertSame(['Escola Fluent (company)', 'Inglês básico (product)'], $package['contexts']);
        $this->assertSame(['pergunta'], array_column($package['reference_creatives'], 'hook'));
    }
}
