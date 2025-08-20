<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Validator;

class SurveyValidator
{
    /**
     * Validate survey data.
     *
     * @param array $data
     * @return bool
     */
    public static function validate(array $data): bool
    {
        $rules = [
            'response_id'   => 'required|integer',
            'survey_name'   => 'required|string',
            'question_id'   => 'required|integer',
            'user_name'     => 'required|string',
            'email'         => 'required|email',
            'answer'        => 'required|integer', 
            'submitted_at'  => 'required|date',
        ];
        

        $validator = Validator::make($data, $rules);

        return !$validator->fails();
    }
}
