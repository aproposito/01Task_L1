<?php

interface IMachinePowerControl
{
    public function turnOn(): string;
    public function turnOff(): string;
}
