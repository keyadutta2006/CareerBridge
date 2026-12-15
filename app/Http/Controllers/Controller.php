<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function user(): User
    {
        /** @var User $user */
        return Auth::user();
    }

    protected function authorizeCompanyOwner(Model $record): void
    {
        abort_unless(
            $record->company_id === $this->user()->company?->id,
            403
        );
    }

    protected function togglePublished(Model $record): bool
    {
        $record->update([
            'is_published' => ! $record->is_published,
        ]);

        return (bool) $record->is_published;
    }
}