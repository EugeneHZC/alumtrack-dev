@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
    <div>
        <div class="w-full mx-auto bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl text-white p-8 flex justify-between items-center">
            <div>
                <span class="bg-indigo-500 rounded-2xl px-4 py-1 mb-3 block w-fit font-bold tracking-widest text-sm">SYSTEM OVERVIEW</span>
                <h2 class="text-2xl font-bold mb-1">Welcome back, Alex!</h2>
                <p class="text-slate-100">Here is the latest engagement summary and metrics for AlumTrack.</p>
            </div>
            <div>
                <a class="btn bg-white text-indigo-700 hover:text-white hover:bg-indigo-500 transition duration-300">
                    <i class="fa-solid fa-file-export mr-2"></i>Export
                </a>
            </div>
        </div>

        <div class="my-5 flex gap-5">
            <div class="card">
                <div>
                    <p class="card-title">TOTAL ALUMNI</p>
                    <p class="card-stats">12,480</p>
                </div>
                <div class="p-4 text-blue-700 rounded-2xl bg-blue-100 w-fit">
                    <i class="fa-duotone fa-solid fa-user-graduate"></i>
                </div>
            </div>

            <div class="card">
                <div>
                    <p class="card-title">EMPLOYMENT RATE</p>
                    <p class="card-stats">97.3%</p>
                </div>
                <div class="p-4 text-green-700 rounded-2xl bg-green-100 w-fit">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
            </div>
        </div>
    </div>
@endsection