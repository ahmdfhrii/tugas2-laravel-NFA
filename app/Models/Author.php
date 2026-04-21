<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
        [
            'name' => 'J.K. Rowling',
            'photo' => 'jk_rowling.jpg',
            'bio' => 'Britis author... '
        ],
        [
            'name' => 'George R.R',
            'photo' => 'george-martin.jpg ',
            'bio' => 'American novelist... '
        ],
        [
            'name' => 'Issac Asimov',
            'photo' => 'issac-asimov.jpg',
            'bio' => 'American author...'
        ],
        [
            'name' => 'Ahmad',
            'photo' => 'ahmad.jpg',
            'bio' => 'aku ahmad yang sangat genius'
        ],
            [
            'name' => 'Fachri',
            'photo' => 'fachri.jpg',
            'bio' => 'aku lebih genius dari ahmad'
        ]
        
    ];
    public function getAuthors() {
        return $this->authors;
    }
}
