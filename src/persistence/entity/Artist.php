<?php
class Artist
{
    private int $id;
    private string $name;
    private string $country;
    private int $debutYear;
    private string $bio;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->country = "";
        $this->debutYear = 0;
        $this->bio = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): void
    {
        $this->name = $value;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $value): void
    {
        $this->country = $value;
    }

    public function getDebutYear(): int
    {
        return $this->debutYear;
    }

    public function setDebutYear(int $value): void
    {
        $this->debutYear = $value;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function setBio(string $value): void
    {
        $this->bio = $value;
    }
}
