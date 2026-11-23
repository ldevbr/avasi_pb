<?php

namespace App\Enums;

enum FileEntryType: string
{
    case Folder = 'folder';
    case File = 'file';
}
