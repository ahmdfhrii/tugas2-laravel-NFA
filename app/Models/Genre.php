<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'name' => 'Fiction',
            'description' => 'A literary work based on facts and real events'
        ],
        [
            'name' => 'Non-Fiction',
            'description' => ' A literary work based on the imagination and not necessarily on fact'
        ],
        [
            'name' => ' Science Fiction',
            'description' => ' A genre that deals with imaginative and futuristic concepts.'
        ],
        [
            'name' => 'Romance',
            'description' => 'A genre focused on love and relationships'
        ],
        [
            'name' => 'Thriller',
            'description' => 'A genre with suspense, tension, and unexpected twists'
        ]
    ];
    
    public function getGenres() {
        return $this->genres;
    }
}
