<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class UserJsonApiResource extends JsonApiResource
{
    /**
     * The resource's attributes.
     */
    public $attributes = [
        'id',
        'name',
        'username',
        'avatar_url',
    ];

    /**
     * The resource's relationships.
     */
    public $relationships = [
        // ...
    ];
}
