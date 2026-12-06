<?php

namespace core;

abstract class Model
{
    public const RULE_REQUIRED = 'required';
    public const RULE_EMAIL = 'email';
    public const RULE_MIN = 'min';
    public const RULE_MAX = 'max';
    public const RULE_MATCH = 'match';
    public const RULE_UNIQUE = 'unique';
    public const RULE_REQUIRED_IF_NO_FILE = 'required_if_no_file';

    public array $errors = [];

    abstract public function rules(): array;

    public function loadData(array $data)
    {
        foreach ($data as $key => $value) {
            if (!property_exists($this, $key)) {
                continue;
            }
            // Prevent mass assignment of security/identity-sensitive fields.
            if ($this->isProtectedField($key)) {
                continue;
            }
            // Convert empty strings to null for nullable properties
            // This prevents SQL errors for DATE/INT columns and is standard for web forms
            if ($value === '' && $this->isNullableProperty($key)) {
                $this->{$key} = null;
                continue;
            }
            $this->{$key} = $value;
        }
    }

    /**
     * Fields that must never be set from user-controlled request data.
     * These are controlled server-side (verification, status, roles, tokens).
     */
    private function isProtectedField(string $property): bool
    {
        static $protected = [
            'id', 'uuid', 'created_at', 'updated_at', 'last_seen',
            'status', 'is_verified', 'verification_status', 'role',
            'email_verified_at', 'otp_code', 'otp_expires_at',
            'verification_token', 'reset_password_token', 'reset_token_expires_at',
        ];
        return in_array($property, $protected, true);
    }

    private function isNullableProperty(string $property)
    {
        $rp = new \ReflectionProperty($this, $property);
        $type = $rp->getType();
        return $type && $type->allowsNull();
    }

    private function isNumericProperty(string $property)
    {
        $rp = new \ReflectionProperty($this, $property);
        $type = $rp->getType();
        if (!$type) return false;
        
        $typeName = $type->getName();
        return $typeName === 'int' || $typeName === 'float';
    }

    public function validate()
    {
        foreach ($this->rules() as $attribute => $rules) {
            $value = $this->{$attribute};
            foreach ($rules as $rule) {
                $ruleName = $rule;
                if (!is_string($ruleName)) {
                    $ruleName = $rule[0];
                }
                if ($ruleName === self::RULE_REQUIRED && !$value) {
                    $this->addErrorForRule($attribute, self::RULE_REQUIRED);
                }
                if ($ruleName === self::RULE_REQUIRED_IF_NO_FILE && !$value && empty($this->file_path) && empty($this->file_name)) {
                    $this->addErrorForRule($attribute, self::RULE_REQUIRED);
                }
                if ($ruleName === self::RULE_EMAIL && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addErrorForRule($attribute, self::RULE_EMAIL);
                }
                if ($ruleName === self::RULE_MIN && strlen($value) < $rule['min']) {
                    $this->addErrorForRule($attribute, self::RULE_MIN, $rule);
                }
                if ($ruleName === self::RULE_MAX && strlen($value) > $rule['max']) {
                    $this->addErrorForRule($attribute, self::RULE_MAX, $rule);
                }
                if ($ruleName === self::RULE_MATCH && $value !== $this->{$rule['match']}) {
                    $rule['match'] = $this->getLabel($rule['match']);
                    $this->addErrorForRule($attribute, self::RULE_MATCH, $rule);
                }
                if ($ruleName === self::RULE_UNIQUE) {
                    $className = $rule['class'];
                    $uniqueAttr = $rule['attribute'] ?? $attribute;
                    $tableName = $className::tableName();
                    
                    $conditions = ["$uniqueAttr = :attr"];
                    $params = [':attr' => $value];


                    // Exclude current record if it exists
                    if ($this instanceof DbModel) {
                        $primaryKey = $this->primaryKey();
                        if (!empty($this->{$primaryKey})) {
                            $conditions[] = "$primaryKey != :pk";
                            $params[':pk'] = $this->{$primaryKey};
                        }
                    }

                    $sql = "SELECT * FROM $tableName WHERE " . implode(" AND ", $conditions);
                    $statement = Application::$app->db->pdo->prepare($sql);
                    
                    foreach ($params as $param => $val) {
                        $statement->bindValue($param, $val);
                    }
                    
                    $statement->execute();
                    $record = $statement->fetch();
                    if ($record) {
                        $this->addErrorForRule($attribute, self::RULE_UNIQUE, ['field' => $this->getLabel($attribute)]);
                    }
                }
            }
        }

        return empty($this->errors);
    }

    private function addErrorForRule(string $attribute, string $rule, array $params = [])
    {
        $message = $this->errorMessages()[$rule] ?? '';
        foreach ($params as $key => $value) {
            $message = str_replace("{{$key}}", $value, $message);
        }
        $this->errors[$attribute][] = $message;
    }

    public function addError(string $attribute, string $message)
    {
        $this->errors[$attribute][] = $message;
    }

    public function errorMessages()
    {
        return [
            self::RULE_REQUIRED => 'This field is required',
            self::RULE_EMAIL => 'This field must be valid email address',
            self::RULE_MIN => 'Min length of this field must be {min}',
            self::RULE_MAX => 'Max length of this field must be {max}',
            self::RULE_MATCH => 'This field must be the same as {match}',
            self::RULE_UNIQUE => 'Record with this {field} already exists',
        ];
    }

    public function hasError(string $attribute)
    {
        return $this->errors[$attribute] ?? false;
    }

    public function getFirstError(string $attribute)
    {
        return $this->errors[$attribute][0] ?? false;
    }

    public function getLabel(string $attribute)
    {
        return $this->labels()[$attribute] ?? $attribute;
    }

    public function labels(): array
    {
        return [];
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
