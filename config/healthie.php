<?php

declare(strict_types=1);

return [
    'intake_form' => [
        'id' => env('INTAKE_FORM_ID'),
        'dietitian_id' => env('INTAKE_FORM_DIETITIAN_ID'),
        'id_card_field_id' => env('INTAKE_FORM_ID_CARD_FIELD_ID'),
    ],
    'provider_review_chart' => [
        'form_id' => env('PROVIDER_REVIEW_NOTE_FORM_ID'),
        'medication_field_id' => env('PROVIDER_REVIEW_NOTE_MEDICATION_FIELD_ID'),
        'dosage_semaglutide_field_id' => env('PROVIDER_REVIEW_NOTE_DOSAGE_SEMAGLUTIDE_FIELD_ID'),
        'dosage_tirzepatide_field_id' => env('PROVIDER_REVIEW_NOTE_DOSAGE_TIRZEPATIDE_FIELD_ID'),
    ],
    'superbill' => [
        'icd_code_id' => env('HEALTHIE_SUPERBILL_ICD_CODE', ),
        'place_of_service_id' => env('HEALTHIE_SUPERBILL_PLACE_OF_SERVICE_ID'),
    ],
    'chats' => [
        'read_only_conversation_owners' => [
            env('HEALTHIE_PAYMENT_TEAM_USER_ID'),
        ],
    ],
];
