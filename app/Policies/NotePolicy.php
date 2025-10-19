<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    /**
     * فقط صاحب جزوه یا ادمین می‌تواند آن را حذف کند.
     */
    public function delete(User $user, Note $note): bool
    {
        return $user->id === $note->user_id || ($user->is_admin ?? false);
    }

    /**
     * صاحب جزوه بتواند آن را ویرایش کند.
     */
    public function update(User $user, Note $note): bool
    {
        return $user->id === $note->user_id || ($user->is_admin ?? false);
    }
}
