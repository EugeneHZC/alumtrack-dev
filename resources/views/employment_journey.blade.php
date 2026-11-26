@extends('layouts.layout')

@section('title', 'Employment Journey')

@section('content')
    <div>
        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Employment Journey</h2>
                <p class="text-slate-500">Track your employment history, career progression, and professional achievements.</p>
            </div>
            <a class="btn btn-primary w-fit" href="">Add Employment Record</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Company</th>
                        <th class="pb-3">Job Title</th>
                        <th class="pb-3">Year Entered</th>
                        <th class="pb-3 text-center">Year Quit</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr>
                        <td class="py-4 font-semibold">Softinn Sdn. Bhd.</td>
                        <td class="py-4">Senior Software Developer</td>
                        <td class="py-4">2023</td>
                        <td class="py-4 text-center">2026</td>
                        <td class="py-4 text-center text-slate-600">
                            <div class="flex justify-evenly items-center">
                                <a href=""><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href=""><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="py-4 font-semibold">Wahdah Car Rental Sdn. Bhd.</td>
                        <td class="py-4">Junior Backend Developer</td>
                        <td class="py-4">2019</td>
                        <td class="py-4 text-center">2023</td>
                        <td class="py-4 text-center text-slate-600">
                            <div class="flex justify-evenly items-center">
                                <a href=""><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href=""><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection