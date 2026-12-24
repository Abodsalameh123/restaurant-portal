<?php

class Validator
{
    private $errors = [];

    public function validate($data, $rules)
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = $data[$field] ?? null;

            $fieldRules = explode('|', $fieldRules);

            foreach ($fieldRules as $rule) {

                if ($rule === 'required' && empty($value) && $value !== '0') {
                    $this->errors[$field][] = "$field is required";
                }

                if ($rule === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "$field must be a valid email";
                }

                if (str_starts_with($rule, 'min:') && !empty($value)) {
                    $min = (int) substr($rule, 4);

                    if (strlen($value) < $min) {
                        $this->errors[$field][] = "$field must be at least $min characters";
                    }
                }

                if (str_starts_with($rule, 'max:') && !empty($value)) {
                    $max = (int) substr($rule, 4);

                    if (strlen($value) > $max) {
                        $this->errors[$field][] = "$field must not exceed $max characters";
                    }
                }

            }
        }

        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public function hasErrors()
    {
        return !empty($this->errors);
    }
}
