<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;
use Override;

class PostJsonApiResource extends JsonApiResource
{
    protected $type = 'post';
    /**
     * The resource's attributes.
     */
    public $attributes = [

        'id',
        'title',
        'content',
        'published_at',
        'status',
        'thumbnail_url',

    ];

    /**
     * The resource's relationships.
     */
    public $relationships = [
        'user' => UserJsonApiResource::class,
        'category' => CategoryJsonApiResource::class,

    ];


    public function toType($request): string
    {
        return 'post';
    }
}
