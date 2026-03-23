<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;
use App\Traits\ApiResponder;

class UserController extends Controller
{
    use ApiResponder;

    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function index()
    {
        $users = User::all();
        return $this->successResponse($users);
    }

    public function add(Request $request)
    {
        $rules = [
            'username' => 'required|max:20',
            'password' => 'required|max:20',
            'gender' => 'required|in:Male,Female',
        ];
        
        $this->validate($request, $rules);
        $user = User::create($request->all());
        
        return $this->successResponse($user, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        try {
            $user = User::findOrFail($id);
            return $this->successResponse($user);
        } catch (\Exception $e) {
            return $this->errorResponse("Does not exist any instance of user with the given id", 
                                        Response::HTTP_NOT_FOUND);
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'username' => 'max:20',
            'password' => 'max:20',
            'gender' => 'in:Male,Female',
        ];
        
        $this->validate($request, $rules);
        
        try {
            $user = User::findOrFail($id);
            $user->fill($request->all());
            
            if ($user->isClean()) {
                return $this->errorResponse('At least one value must change', 
                                           Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            
            $user->save();
            return $this->successResponse($user);
        } catch (\Exception $e) {
            return $this->errorResponse("Does not exist any instance of user with the given id", 
                                        Response::HTTP_NOT_FOUND);
        }
    }

    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return $this->successResponse($user);
        } catch (\Exception $e) {
            return $this->errorResponse("Does not exist any instance of user with the given id", 
                                        Response::HTTP_NOT_FOUND);
        }
    }
}