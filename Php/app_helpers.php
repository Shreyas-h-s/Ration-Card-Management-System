<?php
function app_value($row, $field) {
    $keys = [
        $field,
        strtolower($field),
        strtoupper($field),
    ];

    $aliases = [
        'father_name' => ['fatherName', 'FATHER_NAME'],
        'mother_name' => ['motherName', 'MOTHER_NAME'],
        'contact_no' => ['contactNo', 'CONTACT_NO'],
        'ward_no' => ['wardNo', 'WARD_NO'],
        'ration_card_id' => ['RATION_CARD_ID', 'id'],
        'date' => ['DATE'],
    ];

    if (isset($aliases[strtolower($field)])) {
        $keys = array_merge($keys, $aliases[strtolower($field)]);
    }

    foreach (array_unique($keys) as $key) {
        if (isset($row[$key]) && $row[$key] !== '') {
            return $row[$key];
        }
    }

    return '';
}
?>
