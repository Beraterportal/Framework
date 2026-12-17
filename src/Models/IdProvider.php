<?php

namespace Framework\Models;

/**
 * Represents an encapsulated ID.
 */
interface IdProvider
{
    /**
     * @var int Represents the ID.
     */
    public int $id {
        get;
    }
}