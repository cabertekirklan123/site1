<?php
namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponder
{
    /**
     * Build success response with site identifier
     */
    public function successResponse($data, $code = Response::HTTP_OK)
    {
        return response()->json([
            'data' => $data,
            'site' => 1  // Site1 identifier
        ], $code);
    }

    /**
     * Build error response
     */
    public function errorResponse($message, $code)
    {
        return response()->json([
            'error' => $message, 
            'code' => $code,
            'site' => 1  // Site1 identifier
        ], $code);
    }

    /**
     * Build error message
     */
    public function errorMessage($message, $code)
    {
        return response($message, $code)->header('Content-Type', 'application/json');
    }
}