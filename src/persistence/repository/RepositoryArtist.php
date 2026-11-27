<?php
class RepositoryArtist extends Repository
{
    public function __construct()
    {
        $this->table = "artist";
    }

    protected function toObject($row): Artist
    {
        $obj = new Artist();
        $obj->setId((int) $row["id"]);
        $obj->setName($row["name"]);
        $obj->setCountry($row["country"]);
        $obj->setDebutYear((int) $row["debut_year"]);
        $obj->setBio($row["bio"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "country" => $object->getCountry(),
            "debut_year" => $object->getDebutYear(),
            "bio" => $object->getBio()
        ];
    }
}
