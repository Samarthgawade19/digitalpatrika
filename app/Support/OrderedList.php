<?php

namespace App\Support;

use App\Models\Invitation;
use App\Services\InvitationCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Helpers for child records ordered by a `sort_order` column
 * (events, family members, gallery images).
 */
final class OrderedList
{
    public static function nextPosition(HasMany $siblings): int
    {
        return ((int) $siblings->getQuery()->clone()->max('sort_order')) + 1;
    }

    /** Swap an item with its neighbour ('up' or 'down'). */
    public static function move(HasMany $siblings, Model $item, string $direction): void
    {
        $ids = $siblings->getQuery()->clone()->reorder()->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $index = array_search($item->getKey(), $ids, true);
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index === false || ! isset($ids[$target])) {
            return;
        }

        [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];
        self::apply($siblings, $ids);
    }

    /**
     * Persist a full order. Only ids that belong to $siblings are applied,
     * so a client can never reorder someone else's records.
     *
     * @param  array<int, int|string>  $orderedIds
     */
    public static function apply(HasMany $siblings, array $orderedIds): void
    {
        $owned = $siblings->getQuery()->clone()->pluck('id')->all();
        $orderedIds = array_values(array_filter(array_map('intval', $orderedIds), fn ($id) => in_array($id, $owned, true)));
        // Any owned ids the client omitted keep their relative order at the end.
        $orderedIds = [...$orderedIds, ...array_values(array_diff($owned, $orderedIds))];

        DB::transaction(function () use ($siblings, $orderedIds) {
            $model = $siblings->getRelated();
            foreach ($orderedIds as $position => $id) {
                $model->newQuery()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        // Bulk updates fire no model events, so invalidate the public page cache explicitly.
        if ($siblings->getParent() instanceof Invitation) {
            app(InvitationCache::class)->forget($siblings->getParent()->getKey());
        }
    }
}
