<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    // Đây là các trường mà có thể sửa được
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'is_published',
    ];

    //Khóa ngoại liên kết tới bảng User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
