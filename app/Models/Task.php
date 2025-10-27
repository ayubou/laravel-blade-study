<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    // 一括代入を許可するカラム
    // $fillable は「これらのカラムだけ Task::create() で一括登録を許可する」設定
    protected $fillable = ['title', 'done'];

    // doneをboolとして扱う
    protected $casts = [
        'done' => 'boolean',
    ];
}
