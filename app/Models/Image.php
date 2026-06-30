<?php

class Image extends Model
{
    use HasFactory;

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset($this->image);
        }
        return null;
    }

    public function hub() {
        return $this->belongsTo(Hub::class, 'hubs_id', 'id');
    }

    public function gallerys() {
        return $this->belongsTo(Gallery::class, 'gallery_id', 'id');
    }
}

 
