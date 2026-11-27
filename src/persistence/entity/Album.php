<?php
class Album
{
    private int $id;
    private int $artistId;
    private string $title;
    private int $releaseYear;
    private string $genre;

    public function __construct()
    {
        $this->id = 0;
        $this->artistId = 0;
        $this->title = "";
        $this->releaseYear = 0;
        $this->genre = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getArtistId(): int
    {
        return $this->artistId;
    }

    public function setArtistId(int $value): void
    {
        $this->artistId = $value;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $value): void
    {
        $this->title = $value;
    }

    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(int $value): void
    {
        $this->releaseYear = $value;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function setGenre(string $value): void
    {
        $this->genre = $value;
    }
}
