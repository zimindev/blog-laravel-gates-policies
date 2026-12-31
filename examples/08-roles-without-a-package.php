<?php

enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Reader = 'reader';

    public function canPublish(): bool
    {
        return $this !== self::Reader;
    }
}
