<?php
class OlympicGame {
    private array $athletes = [];
    private array $events = [];
    private array $results = [];

    public function addAthlete (Athlete $athletes){
        $this->athletes [] = $athletes; 
    }

    public function addEvent (Event $events){
        $this->events [] = $events; 
    }

    public function addResult (Result $results){
        $this->results [] = $results; 
    }

    public function getArrayAthletes (): array{
        return $this->athletes; 
    }
    public function getArrayEvents (): array{
        return $this->events; 
    }

    public function getArrayResults (): array{
       return $this->results; 
    }


}