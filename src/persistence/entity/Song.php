<?php
class Song
{
    private int $id;
    private int $albumId;
    private string $title;
    private int $durationSec;
    private int $trackNumber;

    public function __construct()
    {
        $this->id = 0;
        $this->albumId = 0;
        $this->title = "";
        $this->durationSec = 0;
        $this->trackNumber = 1;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getAlbumId(): int
    {
        return $this->albumId;
    }

    public function setAlbumId(int $value): void
    {
        $this->albumId = $value;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $value): void
    {
        $this->title = $value;
    }

    public function getDurationSec(): int
    {
        return $this->durationSec;
    }

    public function setDurationSec(int $value): void
    {
        $this->durationSec = $value;
    }

    public function getTrackNumber(): int
    {
        return $this->trackNumber;
    }

    public function setTrackNumber(int $value): void
    {
        $this->trackNumber = $value;
    }
}
