<?php

namespace Modules\Activity\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Activity\Database\Factories\ActivityFactory;
use Modules\User\App\Models\User;
use Modules\Project\App\Models\Project;
use Modules\Category\App\Models\Category;

class Activity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'activities';
    protected $fillable = [
        'id',
        'title',
        'description',
        'status',
        'assigned_to',
        'start_date',
        'end_date',
        'priority',
        'project_id',
        'category_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }


    // protected static function newFactory(): ActivityFactory
    // {
    //     // return ActivityFactory::new();
    // }
}
