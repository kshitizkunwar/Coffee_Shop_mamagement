<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product\Product;
use App\Models\Product\Booking;
use App\Models\Product\Order;
use App\Models\Admin\Admin;
// use App\Http\Controllers\Admins\Hash;
use Illuminate\Support\Facades\Hash;
use File;
use Redirect;

class AdminsController extends Controller
{
    //
    public function viewLogin(){
        return view('admins.login');
    }

    public function checkLogin(Request $request){
        $remember_me = $request->has('remember_me') ? true : false;

        if (auth()->guard('admin')->attempt(['email' => $request->input("email"), 'password' => $request->input("password")], $remember_me)) {
            
            return redirect() -> route('admins.dashboard');
        }
        return redirect()->back()->with(['error' => 'error logging in']);
    }

    

    public function index(){

        $productsCount = Product::select()->count();
        $ordersCount = Order::select()->count();
        $bookingsCount = Booking::select()->count();
        $adminsCount = Admin::select()->count();
        return view('admins.index',compact('productsCount','ordersCount','bookingsCount','adminsCount'));
    }

    public function displayAllAdmins(){

        $allAdmins = Admin::select()->orderBy('id','desc')->get();
        return view('admins.alladmins',compact('allAdmins'));
    }
    

    
    public function createAdmins(){
        return view('admins.createadmins');
    }

    public function storeAdmins(Request $request){
        Request()->validate([
            "name" => "required|max:40",
            "email" => "required|max:40",
            "password" => "required|max:40",
        ]);

        $storeAdmins = Admin::Create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);
        if($storeAdmins){
            return Redirect::route('all.admins')->with(["success" => "admin created suceessfully"]);

        }
    }
    

    public function displayAllOrder(){

        $allOrders = Order::select()->orderBy('id','desc')->get();
        return view('admins.allorders',compact('allOrders'));
    }

    public function editOrders($id){

        $order = Order::find($id);
        return view('admins.editorders',compact('order'));
    }

    public function updateOrders(Request $request,$id){

        $order = Order::find($id);
        $order->update($request->all());
        if($order){
             return Redirect::route('all.orders')->with(["update" => "order status updated suceessfully"]);
        }
    }

    public function deleteOrders($id){

       $order = Order::find($id);
        $order->delete();
        if($order){
             return Redirect::route('all.orders')->with(["delete" => "order delete suceessfully"]);
        }
    }


    public function displayAllProduct(){

        $allproduct = Product::select()->orderBy('id','desc')->get();
        return view('admins.allproducts',compact('allproduct'));
    }

    public function createProduct(){

        return view('admins.createproducts');
    }

    // public function storeProduct(Request $request,$id){

    //     $order = Product::find($id);
    //     $order->update($request->all());
    //     if($order){
    //          return Redirect::route('all.orders')->with(["update" => " product updated suceessfully"]);
    //     }
    // }
    public function storeProduct(Request $request){
        // Request()->validate([
        //     "name" => "required|max:40",
        //     "email" => "required|max:40",
        //     "password" => "required|max:40",
        // ]);

        $destinationPath = 'assets/images/';
        $myimage = $request->image->getClientOriginalName();
        $request->image->move(public_path($destinationPath), $myimage);
        
        $storeProducts= Product::Create([
            "name" => $request->name,
            "price" => $request->price,
            "image" => $myimage ,
            "description" => $request->description,
            "type" => $request->type,
        ]);
        if($storeProducts){
            return Redirect::route('all.product')->with(["success" => "product  created suceessfully"]);

        }
    }

    public function deleteProduct($id){

        $product = Product::find($id);
         if(File::exists(public_path('assets/images/' . $product->image))){
            File::delete(public_path('assets/images/' . $product->image));
        }else{
            //dd('File does not exists.');
        }

        $product->delete();
        if($product){
             return Redirect::route('all.product')->with(["delete" => "product deleted suceessfully"]);
        }
    }

    public function displayBooking(){

        $allbooking = Booking::select()->orderBy('id','desc')->get();
        return view('admins.allbookings',compact('allbooking'));
    }


    public function editBooking($id){

        $booking = Booking::find($id);
        return view('admins.editbooking',compact('booking'));
    }

    public function updateBooking(Request $request,$id){

        $booking = Booking::find($id);
        $booking->update($request->all());
        if($booking){
             return Redirect::route('all.booking')->with(["update" => "booking status updated suceessfully"]);
        }
    }

    public function deleteBooking($id){

       $booking = Booking::find($id);
        $booking->delete();
        if($booking){
             return Redirect::route('all.booking')->with(["delete" => "booking delete suceessfully"]);
        }
    }

    
}

