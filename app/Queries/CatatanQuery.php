<?php

namespace App\Queries;

use App\Models\Catatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatatanQuery
{
    /**
     * @return array{q?: string|null, tab?: string|null, sort?: string|null, direction?: string|null}
     */
    public function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tab' => ['nullable', Rule::in(['active', 'archived'])],
            'sort' => ['nullable', Rule::in(['created_at', 'updated_at', 'judul'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);
    }

    /**
     * @param  array{q?: string|null, tab?: string|null, sort?: string|null, direction?: string|null}  $filters
     * @return Builder<Catatan>
     */
    public function forUser(User $user, array $filters): Builder
    {
        $query = $user->catatan()->getQuery();

        if (($filters['tab'] ?? 'active') === 'archived') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';

        return $query
            ->orderBy($sort, $direction)
            ->orderByDesc('id');
    }
}
