<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Containeraquafrost extends Model
{
    use HasFactory;
    protected $table="container_table";
    protected $fillable=['judul','isi','class-icon','status'];
}
