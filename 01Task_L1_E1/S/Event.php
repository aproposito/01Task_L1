<?php
class Event {
    private string $nameEvent;
    private string $date;

    public function __construct (string $nameEvent, string $date){
        if (trim($nameEvent)===''){
            throw new Exception ("There must be a sport");
        }
        if (trim($date)===''){
            throw new Exception ("There must be a date");
        }
        $this->nameEvent = $nameEvent;
        $this->date = $date;
    }
    public function getNameEvent (): string{
        return $this->nameEvent;
    }

    public function getDate (): string{
        return $this->date;
    }

}