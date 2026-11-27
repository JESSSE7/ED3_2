<?php
class RepositoryAlbum extends Repository
{
    public function __construct()
    {
        $this->table = "album";
    }

    protected function toObject($row): Album
    {
        $obj = new Album();
        $obj->setId((int) $row["id"]);
        $obj->setArtistId((int) $row["artist_id"]);
        $obj->setTitle($row["title"]);
        $obj->setReleaseYear((int) $row["release_year"]);
        $obj->setGenre($row["genre"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "artist_id" => $object->getArtistId(),
            "title" => $object->getTitle(),
            "release_year" => $object->getReleaseYear(),
            "genre" => $object->getGenre()
        ];
    }
}
