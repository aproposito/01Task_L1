<?php
class InstrumentPlayer {

private InstrumentInterface $instrument;

public function __construct(InstrumentInterface $instrument){
    $this->instrument = $instrument;
}
public function play(): string {
    return $this->instrument->play();
}
}