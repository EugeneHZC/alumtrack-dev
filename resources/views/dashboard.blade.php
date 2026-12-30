@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
    <div>
        <div class="w-full mx-auto bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl text-white p-8 flex justify-between items-center">
            <div>
                <span class="bg-indigo-500 rounded-2xl px-4 py-1 mb-3 block w-fit font-bold tracking-widest text-sm">SYSTEM OVERVIEW</span>
                <h2 class="text-2xl font-bold mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
                <p class="text-slate-100">Here is the latest engagement summary and metrics for AlumTrack.</p>
            </div>
            <div>
                <a class="btn bg-white text-indigo-700 hover:text-white hover:bg-indigo-500 transition duration-300">
                    <i class="fa-solid fa-file-export mr-2"></i>Export
                </a>
            </div>
        </div>

        <select name="institution" id="institution" class="form-control mt-5 bg-white">
            <option value="">All Institutions</option>
            @foreach ($institutions as $institution)
                <option value="{{ $institution->id }}">{{ $institution->name }}</option>
            @endforeach
        </select>

        <div class="my-5 md:grid md:grid-cols-3 flex flex-col gap-3">
            <div class="card">
                <div>
                    <p class="card-title">TOTAL INSTITUTIONS</p>
                    <p class="card-stats" id="total-institutions-label">0</p>
                </div>
                <div class="p-4 text-red-700 rounded-2xl bg-red-100 w-fit">
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>

            <div class="card">
                <div>
                    <p class="card-title">TOTAL ALUMNI</p>
                    <p class="card-stats" id="total-alumni-label">0</p>
                </div>
                <div class="p-4 text-blue-700 rounded-2xl bg-blue-100 w-fit">
                    <i class="fa-duotone fa-solid fa-user-graduate"></i>
                </div>
            </div>

            <div class="card">
                <div>
                    <p class="card-title">EMPLOYMENT RATE</p>
                    <p class="card-stats" id="employment-rate-label">0%</p>
                </div>
                <div class="p-4 text-green-700 rounded-2xl bg-green-100 w-fit">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5">
            <div class="card mb-5 flex flex-col gap-5 h-fit">
                <h3 class="font-bold text-lg mb-3 text-center">Employment Type Chart</h3>
                <canvas id="employment-pie-chart"></canvas>
            </div>

            <div class="card mb-5 items-start">
                <table class="border-collapse w-full">
                    <caption class="font-bold text-lg mb-5">Alumni Employments</caption>
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                            <th class="pb-3">Company</th>
                            <th class="pb-3">Job Details</th>
                            <th class="pb-3">Contact Person</th>
                            <th class="pb-3">Address</th>
                            <th class="pb-3">Sector</th>
                            <th class="pb-3 text-center">Duration</th>
                            <th class="pb-3 text-center">Employment Type</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm" id="employments-list">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card flex flex-col">
            <label for="report" class="font-bold text-lg">AI Insight</label>
            <textarea name="report" id="report" class="form-control my-4 resize-none" rows="10" readonly></textarea>
            <button class="btn btn-primary" id="generate-report-btn" type="button">Generate Insight</button>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function () {
            let pieChart;

            fetchStatistics();

            $('#institution').on('change', function () {
                $(this).prop('disabled', true);
                fetchStatistics($(this).val());
            });

            $('#generate-report-btn').on('click', function (e) {
                e.preventDefault();
                $('#generate-report-btn').prop('disabled', true);

                $.ajax({
                    method: "POST",
                    url: "{{ route('generate_report') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        institution_id: $('#institution').val()
                    },
                    success: function (data) {
                        $('#report').val(data.report);
                        $('#generate-report-btn').prop('disabled', false);
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        console.error(xhr.responseJSON?.message);
                        alert('Oops! Something went wrong.');
                        $('#generate-report-btn').prop('disabled', false);
                    }
                })
            });

            function fetchStatistics(institutionId = '') {
                $.ajax({
                    method: "GET",
                    url: "{{ route('dashboard_statistics') }}",
                    data: {
                        institution_id: institutionId
                    },
                    success: function (data) {
                        $('#institution').prop('disabled', false);
                        updateStatisticsDisplay(data.data);
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        console.error(xhr.responseJSON?.message);
                        alert(xhr.responseJSON?.message);
                    }
                })
            }

            function updateStatisticsDisplay(data) {
                // update card labels
                $('#total-institutions-label').text(data.totalInstitutions);
                $('#total-alumni-label').text(data.totalAlumni);
                $('#employment-rate-label').text(Number(data.employmentRate).toFixed(2) + '%');

                // update pie chart
                const employmentTypeCount = data.employmentTypeCount;
                const employmentTypes = Object.keys(employmentTypeCount);
                const count = Object.values(employmentTypeCount);

                pieChart?.destroy();

                pieChart = new Chart($('#employment-pie-chart'), {
                    type: "pie",
                    data: {
                        labels: employmentTypes,
                        datasets: [{
                            data: count,
                            backgroundColor: ['#4f46e5', '#16a34a', '#f59e0b', '#ef4444', '#0ea5e9', '#94a3b8'],
                        }]
                    }
                });

                // update profiles to update list
                const list = $('#employments-list');
                list.empty();

                data.alumniEmployments.forEach(employment => {
                    if (employment[0]) {
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                        employment.forEach(e => {
                            list.append(
                                '<tr><td class="py-4"><p class="font-semibold">' + e.company_name + '</p>' +
                                '<p>' + e.company_email + '</p>' +
                                '<p>' + e.company_phone + '</p></td>' +
                                '<td class="py-4"><p class="font-semibold">' + e.job_title + ' (' + e.department + ')</p>' +
                                '<p>' + e.job_description + '</p></td>' +
                                '<td class="py-4"><p class="font-semibold">' + e.contact_person_name + '</p>' +
                                '<p>' + e.contact_person_email + '</p>' +
                                '<p>' + e.contact_person_phone + '</p></td>' +
                                '<td class="py-4">' + e.address + '</td>' +
                                '<td class="py-4">' + e.sector + '</td>' +
                                '<td class="py-4 text-center">' + (months[e.start_month - 1] ?? '') + ' ' + e.start_year + ' - ' +
                                (months[e.end_month - 1] ?? 'Current') + ' ' + (e.end_year ?? '') + '</td>' +
                                '<td class="py-4 text-center">' + e.employment_type + '</td>' +
                                '</tr>'
                            );
                        });
                    }
                });
            }
        });
    </script>
@endsection