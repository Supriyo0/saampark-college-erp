@extends('layouts.app')
@section('title', 'Placement & Career Management')
@section('header', 'Placement Drives, Internships, Campus Recruitment & Offers')

@section('content')
    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        @if($canCreateDrive)
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-slate-900">Schedule Placement / Internship Drive</h3>
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-semibold">Can Create &amp;
                        Register Company</span>
                </div>
                <form method="POST" action="{{ route('placements.drives.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    @csrf
                    <select name="placement_company_id" id="placement_company_id" onchange="toggleNewCompanyFields(this.value)"
                        class="rounded border border-slate-300 px-3 py-2">
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}" @selected(old('placement_company_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                        <option value="__new__" @selected(old('placement_company_id') === '__new__' || $companies->isEmpty())>+
                            Register New Company...</option>
                    </select>
                    <select name="drive_type" class="rounded border border-slate-300 px-3 py-2">
                        <option @selected(old('drive_type') === 'Full-Time')>Full-Time</option>
                        <option @selected(old('drive_type') === 'Internship')>Internship</option>
                    </select>

                    <div id="new-company-fields"
                        class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-3 rounded-lg bg-slate-50 border border-slate-200 {{ (old('placement_company_id') === '__new__' || $companies->isEmpty()) ? '' : 'hidden' }}">
                        <div class="sm:col-span-2 text-[11px] font-semibold text-indigo-700">New Company Registration Details</div>
                        <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}"
                            placeholder="Company Name *" class="rounded border border-slate-300 px-3 py-2 bg-white">
                        <input type="text" name="company_industry" id="company_industry" value="{{ old('company_industry') }}"
                            placeholder="Industry (e.g. IT, FinTech) *"
                            class="rounded border border-slate-300 px-3 py-2 bg-white">
                        <input type="text" name="hr_name" value="{{ old('hr_name') }}" placeholder="HR Contact Name"
                            class="rounded border border-slate-300 px-3 py-2 bg-white">
                        <input type="email" name="hr_email" value="{{ old('hr_email') }}" placeholder="HR Email"
                            class="rounded border border-slate-300 px-3 py-2 bg-white">
                        <input type="text" name="hr_phone" value="{{ old('hr_phone') }}" placeholder="HR Phone"
                            class="rounded border border-slate-300 px-3 py-2 bg-white">
                        <input type="text" name="website" value="{{ old('website') }}" placeholder="Company Website"
                            class="rounded border border-slate-300 px-3 py-2 bg-white">
                    </div>

                    <input type="text" name="job_title" value="{{ old('job_title') }}" placeholder="Job Role *" required
                        class="rounded border border-slate-300 px-3 py-2 col-span-2">
                    <input type="number" step="0.1" name="package_lpa" value="{{ old('package_lpa') }}"
                        placeholder="Package (LPA) *" required class="rounded border border-slate-300 px-3 py-2">
                    <input type="number" step="0.1" name="eligibility_cgpa" value="{{ old('eligibility_cgpa', '6.5') }}"
                        placeholder="Min CGPA" class="rounded border border-slate-300 px-3 py-2">
                    <input type="date" name="drive_date" value="{{ old('drive_date') }}" required
                        class="rounded border border-slate-300 px-3 py-2">
                    <button class="rounded-lg bg-indigo-600 text-white font-semibold py-2 hover:bg-indigo-700">Publish
                        Drive</button>
                </form>
            </div>
        @else
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-slate-900">Upcoming Placement &amp; Internship Drives</h3>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">View Only</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-3">Only Super Admin and Faculty Placement Coordinators can register new
                        companies or schedule drives.</p>
                    <div class="space-y-2 max-h-48 overflow-y-auto text-xs">
                        @foreach($drives as $d)
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $d->company->name ?? '' }} &mdash;
                                        {{ $d->job_title }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $d->drive_type }} &bull; Min CGPA
                                        {{ $d->eligibility_cgpa }} &bull; {{ $d->drive_date }}</div>
                                </div>
                                <span class="font-bold text-indigo-700">{{ $d->package_lpa }} LPA</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-3">
                {{ $currentStudent ? 'Apply for Placement / Internship Drive' : 'Nominate / Register Student for Drive' }}
            </h3>
            <form method="POST" action="{{ route('placements.apply') }}" class="space-y-3 text-xs">
                @csrf
                <select name="placement_drive_id" class="w-full rounded border border-slate-300 px-3 py-2">
                    @foreach($drives as $d)
                        <option value="{{ $d->id }}">{{ $d->company->name ?? '' }} - {{ $d->job_title }} ({{ $d->package_lpa }}
                    LPA)</option>@endforeach
                </select>
                @if($currentStudent)
                    <div class="px-3 py-2 rounded border border-slate-200 bg-slate-50 text-slate-700">
                        Applying as: <strong>{{ $currentStudent->unique_student_id }} -
                            {{ $currentStudent->full_name }}</strong>
                    </div>
                @else
                    <select name="student_id" class="w-full rounded border border-slate-300 px-3 py-2">
                        @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->unique_student_id }} - {{ $s->full_name }}</option>@endforeach
                    </select>
                @endif
                <button
                    class="w-full rounded-lg bg-emerald-600 text-white font-semibold py-2 hover:bg-emerald-700">{{ $currentStudent ? 'Apply for Drive' : 'Register Student' }}</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <div class="p-4 border-b font-semibold text-sm">Campus Recruitment &amp; Selection Tracker</div>
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-3">Student</th>
                    <th class="p-3">Company &amp; Role</th>
                    <th class="p-3">Package</th>
                    <th class="p-3">Status</th>@if($canManageStatus)
                    <th class="p-3">Update</th>@endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($applications as $app)
                    <tr>
                        <td class="p-3 font-medium">{{ $app->student->full_name ?? '' }}
                            <div class="text-[10px] text-slate-400">{{ $app->student->course->code ?? '' }}</div>
                        </td>
                        <td class="p-3">{{ $app->drive->company->name ?? '' }} &bull; {{ $app->drive->job_title ?? '' }}</td>
                        <td class="p-3 font-semibold text-indigo-700">{{ $app->drive->package_lpa ?? 0 }} LPA</td>
                        <td class="p-3"><span
                                class="px-2 py-0.5 rounded {{ $app->status === 'Selected' ? 'bg-emerald-100 text-emerald-800 font-bold' : 'bg-slate-100' }}">{{ $app->status }}</span>
                        </td>
                        @if($canManageStatus)
                            <td class="p-3">
                                <form method="POST" action="{{ route('placements.status', $app) }}" class="flex gap-1">
                                    @csrf
                                    <select name="status" class="rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                        @foreach(['Applied', 'Shortlisted', 'Interviewed', 'Selected', 'Rejected'] as $st)
                                        <option @selected($app->status === $st)>{{ $st }}</option>@endforeach
                                    </select>
                                    <button class="px-2 py-1 rounded bg-slate-800 text-white text-[11px]">Save</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($canCreateDrive)
        <script>
            function toggleNewCompanyFields(val) {
                const box = document.getElementById('new-company-fields');
                const nameInput = document.getElementById('company_name');
                const indInput = document.getElementById('company_industry');
                const isNew = val === '__new__';
                box.classList.toggle('hidden', !isNew);
                nameInput.required = isNew;
                indInput.required = isNew;
            }
            document.addEventListener('DOMContentLoaded', function () {
                const sel = document.getElementById('placement_company_id');
                if (sel) toggleNewCompanyFields(sel.value);
            });
        </script>
    @endif
@endsection