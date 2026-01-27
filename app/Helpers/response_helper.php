<?php

function apiResponse($status, $message, $data = null, $code = 200)
{
    return service('response')
        ->setStatusCode($code)
        ->setJSON([
            'status'  => $status,
            'message' => $message,
            'data'    => $data
        ]);
}