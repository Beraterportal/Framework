<?php

namespace Framework\Models\Users;

/**
 * Represents an encapsulated username.
 */
interface UserNameProvider
{
    /**
     * @var string Represents the user's name.
     */
    public string $name {
        get;
    }
}