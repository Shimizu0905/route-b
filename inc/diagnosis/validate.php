<?php
function diagnosis_validate(array $raw, array $map): array
{
    $errors = [];

    if (empty($map['fields'])) {
        $errors[] = '診断設定が不正です';
        return $errors;
    }

    foreach ($map['fields'] as $fieldKey => $fieldConfig) {
        if (empty($fieldConfig['required'])) {
            continue;
        }

        if (
            !isset($raw[$fieldKey]) ||
            $raw[$fieldKey] === null ||
            $raw[$fieldKey] === ''
        ) {
            $errors[$fieldKey] = '必須項目です';
        }
    }

    return $errors;
}