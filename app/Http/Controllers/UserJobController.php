<?php
namespace App\Http\Controllers;

use App\Models\UserJob;
use App\Traits\ApiResponder;
use Illuminate\Http\Response;

class UserJobController extends Controller
{
    use ApiResponder;

    public function show($id)
    {
        try {
            $userjob = UserJob::findOrFail($id);
            return $this->successResponse($userjob);
        } catch (\Exception $e) {
            return $this->errorResponse('Job ID not found', 404);
        }
    }
}