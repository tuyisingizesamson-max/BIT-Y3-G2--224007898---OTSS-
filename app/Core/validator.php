<?php
class Validator
{
    private $errors = [];

    public function required($field, $value)
    {
        if (!is_string($value) || trim($value) === '') {
            $this->errors[] = $field . ' is required.';
        }
    }

    public function email($field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = $field . ' must be a valid email address.';
        }
    }

    public function minLength($field, $value, $length)
    {
        if (strlen((string) $value) < $length) {
            $this->errors[] = $field . ' must be at least ' . $length . ' characters.';
        }
    }

    public function administratorPassword($value)
    {
        if (strlen((string) $value) < 12 ||
            !preg_match('/[A-Z]/', $value) ||
            !preg_match('/[a-z]/', $value) ||
            !preg_match('/[0-9]/', $value) ||
            !preg_match('/[^A-Za-z0-9]/', $value)) {
            $this->errors[] = 'Administrator passwords must be at least 12 characters and include uppercase and lowercase letters, a number, and a symbol.';
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function passed()
    {
        return $this->errors === [];
    }
}
