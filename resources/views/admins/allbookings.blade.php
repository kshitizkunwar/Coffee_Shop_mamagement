@extends('layouts.admin')
@section('content')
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
              <h5 class="card-title mb-4 d-inline">Bookings</h5>
            
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">first_name</th>
                    <th scope="col">last_name</th>
                    <th scope="col">date</th>
                    <th scope="col">time</th>
                    <th scope="col">phone</th>
                    <th scope="col">message</th>
                    <th scope="col">created_at</th>
                    <th scope="col">status</th>
                    <th scope="col">change status </th>
                    <th scope="col">delete</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($allbooking as $booking)
                  <tr>
                    <th scope="row">{{$booking -> id}}</th>
                    <td>{{$booking -> first_name}}</td>
                    <td>{{$booking -> last_name}}</td>
                    <td>{{$booking -> date}}</td>
                    <td>{{$booking -> time}}</td>
                    <td>{{$booking -> phone}}</td>
                    <td>{{$booking -> message}}</td>
                    <td>{{$booking -> created_at}}</td>
                    <td>{{$booking -> status}}</td>
                    <td><a href="{{route('edit.booking',$booking->id)}}" class="btn btn-warning text-white text-center ">Change Status</a></td>
                    <td><a href="{{route('delete.booking',$booking->id)}}" class="btn btn-danger  text-center ">delete</a></td>
                  </tr>
                 @endforeach
                  <!-- <tr>
                    <th scope="row">1</th>
                    <td>MOhamed</td>
                    <td>Hassan</td>
                    <td>04/12/2023 </td>
                    <td>3:13 PM</td>
                    <td>01929923</td>
                    <td>Rapidiously expedite team driven potentialities with interoperable "outside the box" thinking. Professionally formulate cross-platform interna</td>
                    <td>Pending</td>
                    <td>2023-04-09 15:13:17</td>
                     <td><a href="delete-bookings.html" class="btn btn-danger  text-center ">delete</a></td>
                  </tr>
                  <tr>
                    <th scope="row">1</th>
                    <td>MOhamed</td>
                    <td>Hassan</td>
                    <td>04/12/2023 </td>
                    <td>3:13 PM</td>
                    <td>01929923</td>
                    <td>Rapidiously expedite team driven potentialities with interoperable "outside the box" thinking. Professionally formulate cross-platform interna</td>
                    <td>Pending</td>
                    <td>2023-04-09 15:13:17</td>
                     <td><a href="delete-bookings.html" class="btn btn-danger  text-center ">delete</a></td>
                  </tr> -->
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>
@endsection