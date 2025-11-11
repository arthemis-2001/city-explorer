<?php

class WorldCityModel {
    public function __construct(
        public int $id,
        public string $city, 
        public string $cityAscii, 
        public string $lat, 
        public string $lng, 
        public string $country, 
        public string $iso2, 
        public string $iso3, 
        public string $adminName, 
        public string $capital, 
        public int $population) {

        }
}