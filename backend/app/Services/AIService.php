<?php

namespace App\Services;

class AIService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fastModel($data)
    {
        $result = [];
        $result['status'] = 'success';
        $result['data'] = $data;
        return $result;
    }

    public function complexModel($data)
    {
        $result = [];
        $result['status'] = 'success';
        $result['data'] = $data;
        return $result;
    }
}
