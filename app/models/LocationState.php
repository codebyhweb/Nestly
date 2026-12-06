<?php

namespace app\models;

use core\DbModel;

class LocationState extends DbModel
{
    public string $name = '';

    public static function tableName(): string
    {
        return 'locations_states';
    }

    public function attributes(): array
    {
        return ['name'];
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

    public function getCities(): array
    {
        return LocationCity::getAll(['state_id' => $this->id]);
    }
}
