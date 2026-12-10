<?php

namespace App\Filament\Resources\Contexts\Tables;

use App\Filament\Resources\Contexts\ContextResource;
use App\Filament\Resources\Contexts\Pages\ViewContext;
use App\Models\Context;
use App\Support\ContextTree;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Contexts as an indented tree: each parent followed by its children.
 */
class ContextsTable
{
    public static function configure(Table $table): Table
    {
        $rows = collect(ContextTree::rows())->keyBy(fn (array $row): int => $row['context']->id);

        return $table
            ->modifyQueryUsing(function (Builder $query) use ($rows): Builder {
                $query->withCount([
                    'entries',
                    'creatives' => fn (Builder $creatives) => $creatives->whereNull('discarded_at'),
                    'sites',
                    'pages',
                ]);

                if ($rows->isEmpty()) {
                    return $query;
                }

                $cases = $rows->keys()->map(fn (int $id, int $position): string => "WHEN {$id} THEN {$position}")->implode(' ');

                return $query->orderByRaw("CASE contexts.id {$cases} ELSE 99999 END");
            })
            ->columns([
                TextColumn::make('name')
                    ->label(fn (): string => __('contexts.fields.context.name'))
                    ->weight('medium')
                    ->icon(fn (Context $record): ?string => $record->parent_id !== null ? 'heroicon-m-arrow-turn-down-right' : null)
                    ->extraAttributes(fn (Context $record): array => ['style' => 'padding-inline-start: '.(($rows[$record->id]['depth'] ?? 0) * 1.5).'rem']),
                TextColumn::make('type')
                    ->label(fn (): string => __('contexts.fields.context.type'))
                    ->formatStateUsing(fn (Context $record): string => $record->type->label())
                    ->badge()
                    ->color('gray'),
                TextColumn::make('entries_count')
                    ->label(fn (): string => __('contexts.fields.context.entries'))
                    ->numeric(),
                TextColumn::make('creatives_count')
                    ->label(fn (): string => __('contexts.fields.context.creatives'))
                    ->numeric(),
                TextColumn::make('usage')
                    ->label(fn (): string => __('contexts.fields.context.usage'))
                    ->state(fn (Context $record): string => self::usage($record))
                    ->color('gray'),
                TextColumn::make('updated_at')
                    ->label(fn (): string => __('contexts.fields.context.updated_at'))
                    ->since()
                    ->color('gray'),
            ])
            ->recordUrl(fn (Context $record): string => ViewContext::getUrl(['record' => $record]))
            ->recordActions([
                ActionGroup::make([
                    ContextResource::addChildAction(),
                    ContextResource::editAction(),
                    ContextResource::duplicateAction(),
                    ContextResource::deleteAction(),
                ]),
            ])
            ->paginated(false)
            ->emptyStateIcon('heroicon-o-square-3-stack-3d')
            ->emptyStateHeading(fn (): string => __('contexts.empty.heading'))
            ->emptyStateDescription(fn (): string => __('contexts.empty.description'))
            ->emptyStateActions([ContextResource::createAction()]);
    }

    /**
     * "2 sites · 1 page", or a dash when nothing uses it directly.
     */
    public static function usage(Context $record): string
    {
        $parts = array_filter([
            $record->sites_count ? trans_choice('contexts.usage.sites', $record->sites_count, ['count' => $record->sites_count]) : null,
            $record->pages_count ? trans_choice('contexts.usage.pages', $record->pages_count, ['count' => $record->pages_count]) : null,
        ]);

        return $parts === [] ? '—' : implode(' · ', $parts);
    }
}
