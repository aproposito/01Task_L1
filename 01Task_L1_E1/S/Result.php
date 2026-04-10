<?php
class Result {
    private string $medal;
    private Athlete $athlete;
    private Event $event;

    public function __construct (Athlete $athlete, Event $event, string $medal) {
        $this->athlete = $athlete;
        $this->event = $event;
        $this->medal = $medal;
    }

     public function getMedal (): string{
        return $this->medal;
    }
    public function getAthlete (): Athlete{
        return $this->athlete;
    }

    public function getEvent (): Event{
        return $this->event;
    }
}