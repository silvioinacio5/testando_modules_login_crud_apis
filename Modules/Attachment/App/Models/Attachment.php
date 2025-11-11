<?php

namespace Modules\Attachment\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Attachment\Database\Factories\AttachmentFactory;

class Attachment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'attachments';
    protected $fillable = [
        'file_name',
        'file_path',
        'activity_id',
    ];

    // protected static function newFactory(): AttachmentFactory
    // {
    //     // return AttachmentFactory::new();
    // }
}
