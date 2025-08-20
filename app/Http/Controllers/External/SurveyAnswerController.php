<?php

namespace App\Http\Controllers\External;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\Surveys\SurveyAnswerServiceInterface;
use App\Helpers\SurveyValidator;

class SurveyAnswerController
{
    protected $surveyAnswerService;
    public function __construct(SurveyAnswerServiceInterface $surveyAnswerService)
    {
        $this->surveyAnswerService = $surveyAnswerService;
    }


    public function systemA(Request $request)
    {
        $data = [
            'response_id' => $request->input('response_id'),
            'survey_name' => $survey = $request->input('survey'),
            'question_id' => $qid = $request->input('qid'),
            'user_name' => $user_name = $request->input('user_name'),
            'email' => $email = $request->input('email'),
            'answer' => $request->input('score'),
            'submitted_at' => $request->input('submitted_at')];

        if (!SurveyValidator::validate($data)) {
            return response()->json(['error' => 'Missing or invalid fields'], 400);
        }

        $this->surveyAnswerService->perform($data);
    }


    public function systemB(Request $request)
    {
        $data = [
            'response_id' => $request->input('response_id'),
            'survey_name' => $survey = $request->input('survey_code'),
            'question_id' => $qid = $request->input('external_qid'),
            'user_name' => $user_name = $request->input('participant.first') . ' ' . $request->input('participant.last'),
            'email' => $email = $request->input('participant.email'),
            'answer' => $request->input('rating.value'),
            'submitted_at' => $request->input('created_at')];

        if (!SurveyValidator::validate($data)) {
            return response()->json(['error' => 'Missing or invalid fields'], 400);
        }
    
        $this->surveyAnswerService->perform($data);
    }


    public function systemC(Request $request)
    {
        $data = [
            'response_id' => intval($request->input('id')),
            'survey_name' => $survey = $request->input('survey.surveyId'),
            'question_id' => $qid = $request->input('survey.questionId'),
            'user_name' => $user_name = $request->input('email_recipient'),
            'email' => $email = $request->input('email_recipient') . '@' . $request->input('email_host'),
            'answer' => $request->input('answer'),
            'submitted_at' => $request->input('submitted')];

        if (!SurveyValidator::validate($data)) {
            return response()->json(['error' => 'Missing or invalid fields'], 400);
        }
    
        $this->surveyAnswerService->perform($data);
    }


    public function systemD(Request $request)
    {
        $rawBody = $request->getContent();
    
        if (empty($rawBody)) {
            return response()->json(['status' => 'empty body']);
        }

        $xml = simplexml_load_string($rawBody);
       
        $data = [
            'response_id' => intval((string) $xml->id),
            'survey_name'  => (string) $xml->survey,
            'question_id'  => (string) $xml->question,
            'user_name'    => (string) $xml->participant, 
            'email'        =>  (string) $xml->participant, 
            'answer'       => intval((string) $xml->id),
            'submitted_at' => (string) $xml->date,
        ];
        
        if (!SurveyValidator::validate($data)) {
            return response()->json(['error' => 'Missing or invalid fields'], 400);
        }
        
        $this->surveyAnswerService->perform($data);
    }
    

    public function systemE(Request $request)
    {
        $rawCsv = $request->getContent();

        if (empty($rawCsv)) {
            return response()->json(['error' => 'Empty CSV body'], 400);
        }

        $lines = array_filter(explode("\n", $rawCsv));
        $header = str_getcsv(array_shift($lines));
        $rows = array_map(function ($line) use ($header) {
            $data = str_getcsv($line);
            return array_combine($header, $data);
        }, $lines);

        foreach ($rows as $row) {
            $data = [
                'response_id'  => intval($row['request_id']),
                'survey_name'  => $row['survey'],
                'question_id'  => intval($row['question_id']),
                'user_name'    => explode('@', $row['email'])[0],
                'email'        => $row['email'],
                'answer'       => $row['answer'] ?? null,
                'submitted_at' => $row['answer_time'],
            ];
            
            if (!SurveyValidator::validate($data)) {
                return response()->json(['error' => 'Missing or invalid fields'], 400);
            }
                
            $this->surveyAnswerService->perform($data);
    
        }
       
    }


    public function systemF(Request $request)
    {
        // TODO
    }

}
