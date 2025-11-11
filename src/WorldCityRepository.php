<?php
declare(strict_types= 1);

class WorldCityRepository {

    public function __construct(private PDO $pdo) {}

    public function fetch(){
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM `worldcities` 
            ORDER BY `population` DESC LIMIT 10
        ");
        $stmt->execute();

        $models = [];

        $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($entries as $entry){
            $models[] = new WorldCityModel(
                $entry['id'],
                $entry['city'],
                $entry['city_ascii'],
                $entry['lat'],
                $entry['lng'],
                $entry['country'],
                $entry['iso2'],
                $entry['iso3'],
                $entry['admin_name'],
                $entry['capital'],
                $entry['population']
            );
            
        }

        return $models;
    }
}