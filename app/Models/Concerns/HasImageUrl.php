<?php

namespace App\Models\Concerns;

trait HasImageUrl
{
    /**
     * URL of the attached image (served through the logged-in /media route), or null.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? route('media.show', ['path' => $this->image_path])
            : null;
    }
}
