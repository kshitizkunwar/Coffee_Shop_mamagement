@extends('layouts.admin')
@section('content')
<div class="container-fluid">

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <div class="container">
	              @if( Session::has('update'))
	                 <p class="alert {{Session::get('alert-class','alert-info')}}">{{Session::get('update')}}</p>
	              @endif
	            </div>
              <div class="container">
	              @if( Session::has('delete'))
	                 <p class="alert {{Session::get('alert-class','alert-info')}}">{{Session::get('delete')}}</p>
	              @endif
	            </div>
              <h5 class="card-title mb-4 d-inline">Orders</h5>
            
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">first_name</th>
                    <th scope="col">last_name</th>
                    <!-- <th scope="col">state</th> -->
                    <th scope="col">address</th>
                    <th scope="col">city</th>
                    <th scope="col">zip_code</th>
                    <th scope="col">phone</th>
                    <!-- <th scope="col">email</th> -->
                    <th scope="col">total_price</th>
                    <th scope="col">status</th>
                    <th scope="col">Change status</th>
                    <th scope="col">delete</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($allOrders as $order)
                  <tr>
                    <th scope="row">{{$order->id}}</th>
                    <td>{{$order->first_name}}</td>
                    <td>{{$order->last_name}}</td>
                    <!-- <td>{{$order->state}}</td> -->
                    <td>{{$order->address}}</td>
                    <td>{{$order->city}}</td>
                    <td>{{$order->zip_code}}</td>
                    <td>{{$order->phone}} </td>
                    <!-- <td>{{$order->email}}</td> -->
                    <td>{{$order->price}}</td>
                    <td>{{$order->status}}</td>
                    <td><a href="{{route('edit.orders',$order->id)}}" class="btn btn-warning text-white  text-center ">change status</a></td>
                    <td><a href="{{route('delete.orders',$order->id)}}" class="btn btn-danger  text-center ">delete</a></td>
                  </tr>
                @endforeach
                  <!-- <tr>
                    <th scope="row">1</th>
                    <td>MOhamed</td>
                    <td>Hassan</td>
                    <td>town</td>
                    <td>state</td>
                    <td>
                        443223
                    </td>
                    <td>012343223</td>
                    <td>Completely benchmark pandemic synergy vis-a-vis state of the art niches. Quickly mesh functionalized opportunities whereas turnkey solutions. </td>
                    <td>$20</td>

                    <td>Pending</td>
                    <td><a href="delete-orders.html" class="btn btn-danger  text-center ">delete</a></td>
                  </tr>
                  <tr>
                    <th scope="row">1</th>
                    <td>MOhamed</td>
                    <td>Hassan</td>
                    <td>town</td>
                    <td>state</td>
                    <td>
                        443223
                    </td>
                    <td>012343223</td>
                    <td>Completely benchmark pandemic synergy vis-a-vis state of the art niches. Quickly mesh functionalized opportunities whereas turnkey solutions. </td>
                    <td>$20</td>

                    <td>Pending</td>
                    <td><a href="delete-orders.html" class="btn btn-danger  text-center ">delete</a></td>
                  </tr> -->
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>
  </div>
@endsection