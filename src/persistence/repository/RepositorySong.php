<?php
class RepositorySong extends Repository
{
    public function __construct()
    {
        $this->table = "song";
    }

    protected function toObject($row): Song
    {
        $obj = new Song();
        $obj->setId((int) $row["id"]);
        $obj->setAlbumId((int) $row["album_id"]);
        $obj->setTitle($row["title"]);
        $obj->setDurationSec((int) $row["duration_sec"]);
        $obj->setTrackNumber((int) $row["track_number"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "album_id" => $object->getAlbumId(),
            "title" => $object->getTitle(),
            "duration_sec" => $object->getDurationSec(),
            "track_number" => $object->getTrackNumber()
        ];
    }
}
