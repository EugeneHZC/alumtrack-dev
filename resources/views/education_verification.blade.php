@extends('layouts.layout')

@section('title', 'Education Verification')

@section('content')
    <div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 rounded-2xl px-4 py-3 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="text-red-700 text-sm bg-red-300 mb-3 p-4 rounded-xl">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Verification Modal -->
        <x-form-modal id="verify-education-modal" title="Verify Education">
            <form action="" method="post" id="verify-education-form">
                @csrf
                <p>Are you sure you want to approve/reject the verification of this education record?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit confirm-btn" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Education Verification</h2>
                <p class="text-slate-500">Review and approve education records submitted by alumni.</p>
            </div>
        </div>

        <div class="mb-5">
            <select name="institution-filter" id="institution-filter" class="form-control">
                <option value="">All Institutions</option>
                @foreach ($institutions as $institution)
                    <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Major</th>
                        <th class="pb-3">Degree</th>
                        <th class="pb-3">Institution</th>
                        <th class="pb-3">Faculty</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">CGPA</th>
                        <th class="pb-3 text-center">Verification Status</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm" id="education-table-list">
                    @foreach ($education as $e)
                                    <tr>
                                        <td class="py-4 font-semibold" id="programme-name">{{ $e->programme->name }}</td>
                                        <td class="py-4 font-semibold" id="degree">{{ $e->degree }}</td>
                                        <td class="py-4" id="name">{{ $e->institution()->name }}</td>
                                        <td class="py-4">{{ $e->programme->faculty->name }}</td>
                                        <td class="py-4 text-center" id="duration">
                                            {{ date('M', mktime(0, 0, 0, $e->start_month, 1)) }}
                                            {{ $e->start_year }} -
                                            {{ date('M', mktime(0, 0, 0, $e->end_month, 1)) }}
                                            {{ $e->end_year }}
                                        </td>
                                        <td class="py-4 text-center" id="cgpa">{{ $e->cgpa }}</td>
                                        <td class="py-4 text-center" id="verification-status">
                                            <span class="badge badge-{{ match ($e->verification_status) {
                            'Verified' => 'success',
                            'Pending' => 'primary',
                            'Rejected' => 'danger',
                        } }}">
                                                {{ $e->verification_status }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-center text-slate-600">
                                            <div class="flex justify-evenly items-center">
                                                <button class="btn btn-{{ match ($e->verification_status) {
                            'Verified' => 'danger',
                            default => 'primary',
                        } }} w-fit approve-btn" data-education-id="{{ $e->id }}" data-status="{{ $e->verification_status }}">{{ match ($e->verification_status) {
                            'Verified' => 'Reject',
                            default => 'Approve',
                        } }}</button>
                                            </div>
                                        </td>
                                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            const education = @json($education);

            function formatMonthYear(month, year) {
                let monthName = new Date(2000, month - 1).toLocaleString('en', { month: 'short' });
                return `${monthName} ${year}`;
            }

            $('#institution-filter').on('change', function () {
                const institutionId = $(this).val();
                const list = $('#education-table-list');
                list.empty();

                education
                    .filter(e => !institutionId || e.programme.faculty.institution_id == institutionId)
                    .forEach(e => {
                        let statusColor = e.verification_status == 'Verified' ? 'success' :
                            e.verification_status == 'Pending' ? 'primary' :
                                'danger';

                        let buttonLabel = e.verification_status == 'Verified' ? 'Reject' : 'Approve';
                        let buttonColor = e.verification_status == 'Verified' ? 'danger' : 'primary';

                        list.append(
                            '<tr><td class="py-4 font-semibold">' + e.programme.name + '</td>' +
                            '<td class="py-4 font-semibold">' + e.degree + '</td>' +
                            '<td class="py-4">' + e.programme.faculty.institution.name + '</td>' +
                            '<td class="py-4">' + e.programme.faculty.name + '</td>' +
                            '<td class="py-4 text-center">' + formatMonthYear(e.start_month, e.start_year) + ' - ' + formatMonthYear(e.end_month, e.end_year) + '</td>' +
                            '<td class="py-4 text-center">' + e.cgpa + '</td>' +
                            '<td class="py-4 text-center"><span class="badge badge-' + statusColor + '">' + e.verification_status + '</span></td>' +
                            '<td class="py-4 text-center text-slate-600">' +
                            '<div class="flex justify-evenly items-center">' +
                            '<button class="btn btn-' + buttonColor + ' w-fit approve-btn" data-education-id="' + e.id + '" data-status="' + e.verification_status + '">' + buttonLabel + '</button>' +
                            '</div></td></tr>'
                        );
                    });
            });

            $('.approve-btn').on('click', function (e) {
                e.preventDefault();
                const data = $(this).data();
                const uri = data.status == 'Verified' ? "{{ route('education.reject', ['id' => ':id']) }}".replace(':id', data.educationId) : "{{ route('education.approve', ['id' => ':id']) }}".replace(':id', data.educationId);
                $('#verify-education-form').attr('action', uri);
                document.getElementById('verify-education-modal').showModal();
            });

            $('.cancel-btn').on('click', function (e) {
                e.preventDefault();
                closeModal();
            })

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection