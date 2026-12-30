<?php

namespace App\Models;

use App\Support\Html;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'organization', 'organization_url', 'period', 'body', 'skills', 'image', 'position'])]
class Experience extends Model
{
    /**
     * The only version of the body that may be rendered as HTML.
     *
     * @return Attribute<string, never>
     */
    protected function safeBody(): Attribute
    {
        return Attribute::get(fn () => Html::clean($this->body));
    }

    /**
     * The order the page lists them in.
     *
     * @param  Builder<Experience>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderByDesc('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            ...$this->only('id', 'title', 'organization', 'organization_url', 'period', 'skills', 'image'),
            'body' => $this->safe_body,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['position' => 'integer'];
    }
}
