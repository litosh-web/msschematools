<?php


class msstchunks
{

    public function review($author = '', $date = '', $text = '', $name = '', $value = '')
    {
        return [
            '@type' => 'Review',
            'author' => $author,
            'datePublished' => $date,
            'reviewBody' => $text,
            'name' => $name,
            'reviewRating' => [
                '@type' => "Rating",
                'bestRating' => 5,
                'ratingValue' => $value,
                'worstRating' => 1,
            ]
        ];
    }

    public function aggregateRating($rating = '', $count = '')
    {
        return [
            '@type' => 'aggregateRating',
            'ratingValue' => $rating,
            'reviewCount' => $count,
        ];
    }
}