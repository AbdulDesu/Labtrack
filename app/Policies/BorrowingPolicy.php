<?php

namespace App\Policies;

use App\Models\Borrowing;
use App\Models\User;

class BorrowingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $borrowing->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isUser();
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $borrowing->user_id === $user->id && $borrowing->isPending();
    }

    public function approve(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() && $borrowing->isPending();
    }

    public function reject(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() && $borrowing->isPending();
    }

    public function markReturned(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() && $borrowing->isApproved();
    }
}
