<?php

namespace App\Enums;

/**
 * Role of a person inside an account (`account_user.role`). Today every
 * account has a single Owner; more roles arrive with team accounts.
 */
enum AccountRole: string
{
    case Owner = 'owner';
}
