<?php

namespace App\Core;

/**
 * Input validation
 */
class Validator
{
    private array $data;
    private array $rules;
    private array $messages;
    private array $errors = [];
    private array $validated = [];

    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
    }

    public function validate(): bool
    {
        foreach ($this->rules as $field => $rules) {
            $ruleList = explode('|', $rules);
            $value = $this->data[$field] ?? null;

            foreach ($ruleList as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                $method = 'validate' . ucfirst($rule);
                if (method_exists($this, $method)) {
                    if (!$this->$method($field, $value, $params)) {
                        $this->addError($field, $rule, $params);
                        break; // Stop on first failed rule for this field
                    }
                }
            }
        }

        if (empty($this->errors)) {
            $this->validated = $this->data;
            return true;
        }

        return false;
    }

    public function validated(): array
    {
        return $this->validated;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    private function addError(string $field, string $rule, array $params): void
    {
        $key = $field . '.' . $rule;
        $message = $this->messages[$key]
            ?? $this->messages[$rule]
            ?? $this->defaultMessage($field, $rule, $params);

        $this->errors[$field][] = $message;
    }

    private function defaultMessage(string $field, string $rule, array $params): string
    {
        $fieldName = ucfirst(str_replace('_', ' ', $field));

        return match ($rule) {
            'required' => __('The :field field is required', ['field' => $fieldName]),
            'email' => __('The :field must be a valid email address', ['field' => $fieldName]),
            'min' => __('The :field must be at least :min characters', ['field' => $fieldName, 'min' => $params[0] ?? '']),
            'max' => __('The :field must not exceed :max characters', ['field' => $fieldName, 'max' => $params[0] ?? '']),
            'numeric' => __('The :field must be a number', ['field' => $fieldName]),
            'integer' => __('The :field must be an integer', ['field' => $fieldName]),
            'boolean' => __('The :field must be true or false', ['field' => $fieldName]),
            'in' => __('The selected :field is invalid', ['field' => $fieldName]),
            'regex' => __('The :field format is invalid', ['field' => $fieldName]),
            'confirmed' => __('The :field confirmation does not match', ['field' => $fieldName]),
            'unique' => __('The :field has already been taken', ['field' => $fieldName]),
            'exists' => __('The selected :field is invalid', ['field' => $fieldName]),
            'file' => __('The :field must be a file', ['field' => $fieldName]),
            'image' => __('The :field must be an image', ['field' => $fieldName]),
            'mimes' => __('The :field must be a file of type: :values', ['field' => $fieldName, 'values' => implode(', ', $params)]),
            'max_size' => __('The :field must not exceed :max KB', ['field' => $fieldName, 'max' => $params[0] ?? '']),
            default => __('The :field is invalid', ['field' => $fieldName]),
        };
    }

    // Validation Rules

    protected function validateRequired(string $field, mixed $value, array $params): bool
    {
        if (is_array($value)) {
            return count($value) > 0;
        }
        return $value !== null && $value !== '';
    }

    protected function validateEmail(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true; // Skip if empty and not required
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    protected function validateMin(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        $min = (int)($params[0] ?? 0);
        if (is_string($value)) return mb_strlen($value) >= $min;
        if (is_array($value)) return count($value) >= $min;
        if (is_numeric($value)) return $value >= $min;
        return false;
    }

    protected function validateMax(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        $max = (int)($params[0] ?? 0);
        if (is_string($value)) return mb_strlen($value) <= $max;
        if (is_array($value)) return count($value) <= $max;
        if (is_numeric($value)) return $value <= $max;
        return false;
    }

    protected function validateNumeric(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        return is_numeric($value);
    }

    protected function validateInteger(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    protected function validateBoolean(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        return in_array($value, [true, false, 0, 1, '0', '1', 'true', 'false'], true);
    }

    protected function validateIn(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        return in_array($value, $params, true);
    }

    protected function validateRegex(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        $pattern = $params[0] ?? '';
        return preg_match($pattern, $value) === 1;
    }

    protected function validateConfirmed(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        $confirmField = $field . '_confirmation';
        return $value === ($this->data[$confirmField] ?? '');
    }

    protected function validateUnique(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        [$table, $column, $ignoreId, $ignoreColumn] = array_pad($params, 4, null);
        $column = $column ?? $field;

        $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value";
        $queryParams = ['value' => $value];

        if ($ignoreId && $ignoreColumn) {
            $sql .= " AND {$ignoreColumn} != :ignore_id";
            $queryParams['ignore_id'] = $ignoreId;
        }

        $count = (int)Database::getInstance()->fetchColumn($sql, $queryParams);
        return $count === 0;
    }

    protected function validateExists(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateRequired($field, $value, [])) return true;
        [$table, $column] = array_pad($params, 2, null);
        $column = $column ?? 'id';

        $count = (int)Database::getInstance()->fetchColumn(
            "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value",
            ['value' => $value]
        );
        return $count > 0;
    }

    protected function validateFile(string $field, mixed $value, array $params): bool
    {
        return isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK;
    }

    protected function validateImage(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateFile($field, $value, [])) return false;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
        finfo_close($finfo);

        return str_starts_with($mime, 'image/');
    }

    protected function validateMimes(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateFile($field, $value, [])) return false;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
        finfo_close($finfo);

        return in_array($mime, $params, true);
    }

    protected function validateMaxSize(string $field, mixed $value, array $params): bool
    {
        if (!$this->validateFile($field, $value, [])) return false;

        $maxKb = (int)($params[0] ?? 0);
        $maxBytes = $maxKb * 1024;

        return $_FILES[$field]['size'] <= $maxBytes;
    }
}