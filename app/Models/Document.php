<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['uploader_id', 'title', 'description', 'stored_path', 'original_name', 'mime_type', 'size'];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}
