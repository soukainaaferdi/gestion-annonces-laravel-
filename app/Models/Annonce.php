<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    //
            protected $table = 'annonces';
        protected $primaryKey="id";
        protected $keyType="int";
        protected $fillable = ['titre','description','type','ville','Superficie','etat','prix','image']; 
}
