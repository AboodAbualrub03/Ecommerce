<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // public function index()
    // {
    //     $users = [

    //         ['id' => 1, 'name' => "Khalid"],
    //         ['id' => 2, 'name' => "Omar"],
    //         ['id' => 3, 'name' => "Hassan"]

    //     ];
    //     // foreach ($users as $user) {
    //     //     echo $user['id'].' ,'.$user['name'] ."\n";
    //     // }

    //     return response()->json(["name" => "Khalid"]);
    // }

    // // public function CheckUser(int $id)
    // // {
    // //     // if ($id <= 10  && $id > 0)
    // //     //     return response()->json($id);
    // //     // else
    // //     //      return response()->json($id);

    // //     // if ($id > 10 || $id < 0)
    // //     //     {
    // //     //       return response()->json(['Message' => 'Access Denied, ID exceeds the allowed limit']);
    // //     //     }
    // //     //   else
    // //     //  {
    // //     //     return response()->json(['Message' => 'Welcome id ! your id is valid']);

    // //     //  }

    // //     // return response()->json($name);

    // //     if($id > 10)
    // //         return response()->json(['Message' => 'Access Denid'],403);
    // //     else
    // //         return response()->json(['Message' => 'Access success']);


    // // }
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('user.index', compact('orders'));
    }
}
