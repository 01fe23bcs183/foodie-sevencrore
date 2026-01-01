<?php
/**
 * File name: UserController.php
 * Seven Crore Technologies
 * https://7crore.com
 */

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\VendorUsers;


class UserController extends Controller
{

	public function __construct()
    
    {
        $this->middleware('auth');
    }
	

	public function profile()
  	{
      	$user = Auth::user();
        
        $id = Auth::id();
        
        $exist = VendorUsers::where('user_id',$id)->first();
        
        $id=$exist->uuid;
      	
      	return view('users.profile')->with('id',$id);
  	}
  public function restaurant()
  {
   	  $user = Auth::user();
        
      $id = Auth::id();
        
      $exist = VendorUsers::where('user_id',$id)->first();
        
      $id=$exist->uuid;
      	
      return view('restaurant.myrestaurant')->with('id',$id);
  }

}
