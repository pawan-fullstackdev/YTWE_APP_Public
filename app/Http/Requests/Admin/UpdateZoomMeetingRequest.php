<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateZoomMeetingRequest extends StoreZoomMeetingRequest
{
    public function rules()
    {
        $rules = parent::rules();
        $rules['meeting_id'] = 'required|string';
        $rules['start_url'] = 'required|url';
        $rules['join_url'] = 'required|url';
        return $rules;
    }
}