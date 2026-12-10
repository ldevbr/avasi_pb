<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'pages';
    }

    public function publish(User $user, Page $page): bool
    {
        return $this->allowsOnRecord($user, 'publish', $page);
    }
}
