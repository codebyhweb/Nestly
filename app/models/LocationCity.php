<?php

namespace app\models;

use core\DbModel;

class LocationCity extends DbModel
{
    public int $state_id = 0;
    public string $name = '';

    public static function tableName(): string
    {
        return 'locations_cities';
    }

    public function attributes(): array
    {
        return ['state_id', 'name'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public static function getAll(array $where = [], ?int $limit = null)
    {
        $tableName = static::tableName();
        $sql = "SELECT * FROM $tableName";
        $conditions = [];
        $params = [];
        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = :$key";
            $params[$key] = $value;
        }
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY name ASC";
        if ($limit) {
            $sql .= " LIMIT $limit";
        }
        $statement = self::prepare($sql);
        foreach ($params as $key => $value) {
            $statement->bindValue(":$key", $value);
        }
        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_CLASS, static::class);
    }

    public function getAxes(): array
    {
        return LocationAxis::getAll(['city_id' => $this->id]);
    }
}
