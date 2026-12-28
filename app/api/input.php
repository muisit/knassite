<?php
// Strenge controle van wat de API binnenkrijgt. De opschoonfuncties van het beheer laten onbekende of
// verkeerde waarden stil vallen; een programma moet horen wat er niet klopt.
declare(strict_types=1);

/** @return list<string> Foutmeldingen; ontbrekende velden zijn toegestaan en blijven leeg. */
function input_errors(array $fields, mixed $input, string $where): array
{
    if (!is_array($input)) {
        return ["$where: verwacht een object."];
    }
    $errors = [];
    foreach ($input as $name => $value) {
        if ($name === 'type' && !isset($fields['type'])) {
            continue;
        }
        $at = "$where.$name";
        $field = $fields[$name] ?? null;
        if ($field === null) {
            $errors[] = "$at: onbekend veld.";
            continue;
        }
        $isList = is_array($value) && array_is_list($value);
        switch ($field['type']) {
            case 'list':
                if (!$isList) {
                    $errors[] = "$at: verwacht een lijst.";
                    break;
                }
                foreach ($value as $i => $item) {
                    $errors = [...$errors, ...input_errors($field['fields'], $item, "$at.$i")];
                }
                break;
            case 'parts':
                if (!$isList) {
                    $errors[] = "$at: verwacht een lijst.";
                    break;
                }
                $types = allowed_parts($field);
                foreach ($value as $i => $part) {
                    $type = is_array($part) && is_string($part['type'] ?? null) ? $part['type'] : '';
                    $errors = [...$errors, ...(isset($types[$type])
                        ? input_errors($types[$type]['fields'], $part, "$at.$i")
                        : ["$at.$i: onbekende of hier niet toegestane soort onderdeel '$type'. Mogelijk: " . implode(', ', array_keys($types)) . '.'])];
                }
                break;
            case 'lines':
                if (!$isList || array_filter($value, fn ($line) => !is_string($line))) {
                    $errors[] = "$at: verwacht een lijst met teksten.";
                }
                break;
            case 'checkbox':
                if (!is_bool($value)) {
                    $errors[] = "$at: verwacht true of false.";
                }
                break;
            case 'select':
                if (!is_string($value) || !isset($field['options'][$value])) {
                    $errors[] = "$at: kies uit " . implode(', ', array_map(fn ($o) => "'$o'", array_keys($field['options']))) . '.';
                }
                break;
            case 'icon':
                if (!is_string($value) || !isset(icon_options()[$value])) {
                    $errors[] = "$at: onbekend pictogram (zie icons in /api/schema).";
                }
                break;
            default:
                if (!is_string($value)) {
                    $errors[] = "$at: verwacht een tekst.";
                }
        }
    }
    return $errors;
}
