@extends('layout.master')

@section('PageHeader')
        <div class="text-center my-5">
                    <h1 class="fw-bolder">Contact Point of Camps BD</h1>
                    <p class="lead mb-0">A Bootstrap 5 starter layout for your next blog homepage</p>
        </div>
@endsection

@section('content')
<div>
    <h1> This is the contact point of Camps BD</h1>

    <x-header>
        <span> This is Sub Header of CAMPS contact</span>
        <x-slot:title>
            <span> The is 3rd Header of CAMPS contact </span>
        </x-slot:title>
    </x-header>
</div>
@endsection