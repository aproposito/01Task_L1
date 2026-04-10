<?php
class Athlete {
    private string $athleteName;
    private string $country;

    public function __construct (string $athleteName, string $country ) {
        if (trim($athleteName) === '') {
            throw new Exception("The athlete must have a name");
        }
        if (trim($country) === ''){
            throw new Exception ("The athlete must belong to a country");
        }
        $this->athleteName = $athleteName;
        $this->country = $country;
    }

    public function getAthleteName (): string{
        return $this->athleteName; 
    }
    public function getCountry(): string{
        return $this->country;
    }

}
