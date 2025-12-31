@extends('layout')
@section('title','Response Details')
@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
    <h3>Settings</h3>
    <form action="{{route('settings.update')}}" method="post">
        @csrf
        <div class="row">
            <div class="col-6">
                <label>Email ID for Receive Survays:</label>
                <input type="text" name="mail" value="{{$mail ? $mail : ''}}" class="form-control"/>
            </div>
            <div class="col-6">
                <label>Contact Page Url:</label>
                <input type="text" name="contact_url" value="{{$contact_url ? $contact_url : ''}}" class="form-control"/>
            </div>
        </div>
        <br/>
        <input type="submit" value="Submit" name="submit" class="btn btn-primary"/>
    </form>
    </div>
    </div>
</div>
@endsection