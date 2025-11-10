<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    // modellezzük a filmeket egy tömbbel
    public static function getMusic() {
        return [
           
 1 => ['title' => 'Back in Black', 'artist' => 'AC/DC', 'year' => 1980, 'genre' => 'rock',
'description' => 'A klasszikus hard rock album.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/9/92/ACDC_Back_in_Black.png'],
 2 => ['title' => 'Thriller', 'artist' => 'Michael Jackson', 'year' => 1982, 'genre' => 'pop',
'description' => 'Minden idők legnagyobb példányszámú albuma.', 'image' => 'https://upload.wikimedia.org/wikipedia/en/thumb/5/55/Michael_Jackson_-_Thriller.png/250px-Michael_Jackson_-_Thriller.png'],
 3 => ['title' => 'Kind of Blue', 'artist' => 'Miles Davis', 'year' => 1959, 'genre' => 'jazz',
'description' => 'A jazz egyik legikonikusabb lemeze.', 'image' => 'https://cdn-p.smehost.net/sites/c5d2b1a28fd246bfafed3b8dbafc1352/wp-content/uploads/2021/05/cover-45.jpg'],
 4 => ['title' => 'Solo', 'artist' => 'Tunya Csáp', 'year' => 2015, 'genre' => 'jazz',
'description' => 'Solo jazz album.', 'image' => 'https://lh3.googleusercontent.com/proxy/zopOzwvg0u4Ts0WGIutfUsnRMxrcSSIB1D7tvhcr9TSDdEa_ipqswTBfL0MIAhu7jy_LLJuEwVXmBguiNXuYBmp6VHGnecv1QZfHjOjaam2tNNHAjQ'],
 5 => ['title' => 'Hooodini', 'artist' => 'Dua Lipa', 'year' => 2020, 'genre' => 'pop',
'description' => 'Dua lipa hoodini albuma top 10 feltörekvő előadó.', 'image' => 'https://i.discogs.com/Bwvt4yB89HMMLs2bPf7D-rDd-pYUi3DG4Ue394M5Tnk/rs:fit/g:sm/q:90/h:599/w:600/czM6Ly9kaXNjb2dz/LWRhdGFiYXNlLWlt/YWdlcy9SLTI5NTk1/MjMyLTE3MDcxNjcx/MzItMTE2MC5qcGVn.jpeg'],
 6 => ['title' => 'Mennyország Tourist', 'artist' => 'Tankcsapdta', 'year' => 1999, 'genre' => 'rock',
'description' => 'Magyar rock top1 albuma', 'image' => 'https://m.blog.hu/lo/lonblog/tcs.jpg'],

        ];
    }
}
