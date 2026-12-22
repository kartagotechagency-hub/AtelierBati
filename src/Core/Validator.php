<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $rulesArr = is_array($ruleString) ? $ruleString : explode('|', $ruleString);
            $value = $data[$field] ?? null;
            $label = $field;
            foreach ($rulesArr as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $name = trim($name);
                if ($name === 'required') {
                    if ($value === null || $value === '' || (is_array($value) && empty($value))) {
                        $errors[$field][] = t('validation.required', ['field' => $label]);
                        break;
                    }
                }
                if ($name === 'email' && $value !== null && $value !== '') {
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) $errors[$field][] = t('validation.email');
                }
                if ($name === 'min' && $value !== null && $value !== '') {
                    if (mb_strlen((string)$value) < (int)$param) $errors[$field][] = t('validation.min', ['min' => $param]);
                }
                if ($name === 'max' && $value !== null && $value !== '') {
                    if (mb_strlen((string)$value) > (int)$param) $errors[$field][] = t('validation.max', ['max' => $param]);
                }
                if ($name === 'numeric' && $value !== null && $value !== '') {
                    if (!is_numeric($value)) $errors[$field][] = t('validation.numeric');
                }
                if ($name === 'in' && $value !== null && $value !== '') {
                    $allowed = explode(',', (string)$param);
                    if (!in_array((string)$value, $allowed, true)) $errors[$field][] = t('validation.in');
                }
                if ($name === 'date' && $value !== null && $value !== '') {
                    $d = date_create((string)$value);
                    if (!$d) $errors[$field][] = t('validation.date');
                }
            }
        }
        return $errors;
    }

    public static function firstError(array $errors): ?string
    {
        foreach ($errors as $fieldErrors) {
            if (!empty($fieldErrors)) return $fieldErrors[0];
        }
        return null;
    }

    public static function sanitizeString(mixed $value): string
    {
        $v = trim((string)($value ?? ''));
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? $v;
        return $v;
    }
}
