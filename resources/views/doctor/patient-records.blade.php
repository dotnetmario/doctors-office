@extends('doctor.doctorlayout')

@section('title')
    <div>
        <h4 class="mb-1">{{ auth()->user()->currentOrgName() }} {{ __('app.workspace-patient-records') }}</h4>
        <p class="text-muted-custom mb-0">
            {{ __('app.manage-appointments') }}
        </p>
    </div>
@endsection

@section('custom-page-js')
    <script src="{{ asset('js/jszip.js') }}"></script>
    <script src="{{ asset('js/docx-preview.js') }}"></script>
    <script src="{{ asset('js/preview.js') }}"></script>
@endsection

@section('content')
    <div class="record-card-table">
        <div class="section-header">
            <div>
                <h2 class="section-heading fs-4 text-start">
                    <i class="bi bi-file-earmark-break mx-2 text-success"></i>
                    {{ __('app.patient-record-directory') }}
                </h2>
                <p class="section-description">
                    {{ __('app.patient-record-directory-info') }}
                </p>
            </div>

            <button class="btn btn-outline-custom commingsoon">
                <i class="bi bi-download me-1"></i>
                {{ __('app.export') }}
            </button>
        </div>

        <!-- SEARCH AND FILTERS -->
        <div>
            <form action="{{ route('patient-records.index') }}" method="get"
                class="row g-2 mb-4 py-3 px-1 px-sm-2 px-md-4 bg-light rounded search-block">
                <div class="col-12 row g-0 my-2">
                    <div class="col-12 col-md-6 my-1 px-md-2">
                        <input type="text" class="form-control" id="searchSearchFilter"
                            placeholder="{{ __('app.searchable-fields') }}" name="search" autocomplete="search"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-12 col-md-6 my-1 ps-1 ps-sm-2 px-md-2">
                        <select class="form-select" name="document_type" id="searchDocumentTypeFilter">
                            <option value="">{{ __('app.all-document-types') }}</option>
                            <option value="image" {{ request('document_type') === 'image' ? 'selected' : '' }}>
                                {{ __('app.images') }}
                            </option>
                            <option value="pdf" {{ request('document_type') === 'pdf' ? 'selected' : '' }}>
                                {{ __('app.pdf') }}
                            </option>
                            <option value="docx" {{ request('document_type') === 'docx' ? 'selected' : '' }}>
                                {{ __('app.word-document') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-12 row g-0 my-2 ">
                    <div class="col-12 col-md-6 my-1 pe-1 pe-sm-2 px-md-2">
                        <input type="hidden" id="patientSearchRoute" value="{{ route('patients.search') }}">
                        <input type="text" class="form-control" id="patientSearch"
                            placeholder="{{ __('app.search-patient-block-info') }}">

                        <div class="list-group position-absolute shadow d-none" id="patientResults"
                            style="z-index: 1050;max-height: 250px;overflow-y: scroll;"></div>

                        <div class="empty-state p-1 d-none" id="patientResultsEmptyState">
                            <i class="bi bi-people text-success m-0"></i>
                            <h6 class="fw-bold">{{ __('app.no-patients-found') }}</h6>
                            <a class="btn btn-primary-custom" href="{{ route('patients.create') }}">
                                {{ __('app.create-patient') }}
                            </a>
                        </div>

                        <div
                            class="list-group-item list-group-item-action appointment-patient-search-info py-3 fw-bold fs-6 {{ request('practice_patient_id') ? '' : 'd-none' }}">
                            <span class="fw-bold w-100 mb-2 d-block">
                                <i class="bi bi-person-fill text-success"></i>
                                <span class="patient-name">
                                    {{ old('practice_patient_name') ?? request('practice_patient_name') ?? '' }}
                                </span>
                            </span>
                            <span class="d-flex justify-content-between text-secondary">
                                <span>
                                    <i class="bi bi-person-vcard-fill text-success"></i>
                                    <span class="patient-reference">
                                        {{ old('practice_patient_reference') ?? request('practice_patient_reference') ?? '' }}
                                    </span>
                                </span>
                                <span>
                                    <i class="bi bi-telephone-fill text-success"></i>
                                    <span class="patient-phone">
                                        {{ old('practice_patient_phone') ?? request('practice_patient_phone') ?? '' }}
                                    </span>
                                </span>
                            </span>
                            <span class="d-flex justify-content-between text-secondary mt-3">
                                <button class="btn btn-danger-custom mx-auto w-100" id="resetPatientFilter">
                                    <i class="bi bi-trash3"></i>
                                    {{ __('app.reset-patient-filter') }}
                                </button>
                            </span>


                        </div>


                        <input type="hidden" class="patient-name" name="practice_patient_name"
                            value="{{ old('practice_patient_name') ?? request('practice_patient_name') ?? '' }}">
                        <input type="hidden" class="patient-reference" name="practice_patient_reference"
                            value="{{ old('practice_patient_reference') ?? request('practice_patient_reference') ?? '' }}">
                        <input type="hidden" class="patient-phone" name="practice_patient_phone"
                            value="{{ old('practice_patient_phone') ?? request('practice_patient_phone') ?? '' }}">

                        <input type="hidden" name="practice_patient_id" id="selectedPatientId"
                            value="{{ old('practice_patient_id') ?? request('practice_patient_id') ?? '' }}">
                    </div>


                    <div class="col-12 col-md-6 my-1 ps-1 ps-sm-2 px-md-2">
                        <select class="form-select" name="uploaded_by" id="searchUploadedByFilter">
                            <option value="">{{ __('app.uploaded-by') }}</option>
                            @foreach ($organizationDoctors as $doctor)
                                <option value="{{ $doctor->id }}" 
                                    {{ request('uploaded_by') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                </div>

                <div class="col-12 my-2">
                    <div class="float-end">
                        <button class="btn btn-primary-custom my-2 mx-3 float-end" type="submit">
                            <i class="bi bi-search"></i>
                            {{ __('app.search') }}
                        </button>
                        <a href="{{ route('patient-records.index') }}"
                            class="btn btn-outline-custom my-2 mx-3 float-end">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            {{ __('app.reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>

        @php
            $sort = request('sort') ? request('sort') : 'created_at';
            $direction = request('direction') ? request('direction') : 'desc';
            $sortLink = function ($column, $label) use ($sort, $direction) {
                $newDirection = ($sort === $column && $direction === 'desc') ? 'asc' : 'desc';
                $icon = '';
                if ($sort === $column) {
                    $icon = $direction === 'desc' ? ' <i class="bi bi-caret-down-fill"></i>' : ' <i
                            class="bi bi-caret-up-fill"></i>';
                }
                $url = request()->fullUrlWithQuery([
                    'sort' => $column,
                    'direction' => $newDirection,
                ]);
                return '<a href="' . $url . '" class="text-decoration-none">' . $label . $icon . '</a>';
            };
        @endphp


        <div class="table-responsive">
            @if($patientRecords->isNotEmpty())
                <table class="table align-middle custom-table">
                    <colgroup>
                        <col style="width: 25%">
                        <col style="width: 25%">
                        <col style="width: 15%">
                        <col style="width: 15%">
                        <col style="width: 20%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>{!! $sortLink('patient.first_name', __('app.patient')) !!}</th>
                            <th>{!! $sortLink('title', __('app.title')) !!}</th>
                            <th>{!! $sortLink('document_type', __('app.document-type')) !!}</th>
                            <th>{!! $sortLink('created_at', __('app.created-at')) !!}</th>
                            <th>{{ __('app.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($patientRecords as $key => $record)
                            <tr class="expandable-row" data-bs-target="#patientRecordsDetails-{{ $key }}"
                                data-id="{{ $record->id }}"
                                data-destroy-patient-record-route="{{ route('patient-records.destroy', ['id' => $record->id]) }}"
                                data-patient-record-title="{{ $record->title }}">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-none d-md-block">
                                            {!! $record->patient->avatarHtml !!}
                                        </div>
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $record->patient->name }}</div>
                                            <small class="text-muted-custom fs-6">
                                                {{ $record->patient->reference }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ $record->title }}</div>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-3 text-center text-success">
                                        {!! $record->documentTypeFormatted !!}
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold fs-6">{{ $record->createdAtFormatted }}</div>
                                </td>

                                <td>
                                    <button class="btn btn-primary-custom btn-icon fs-6 preview-record m-1"
                                        title="{{ __('app.preview') }}"
                                        data-record-file-path="{{ $record->storage_path }}">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button
                                        class="btn btn-warning-custom btn-icon fs-6 text-warning download-record m-1"
                                        title="{{ __('app.download') }}"
                                        data-record-file-path="{{ $record->storage_path }}">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-danger-custom btn-icon fs-6 text-danger destroy-record m-1"
                                        title="{{ __('app.delete') }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>


                            <!-- Hidden details row -->
                            <tr class="details-row">
                                <td colspan="5" class="p-0 border-0">
                                    <div class="collapse" id="patientRecordsDetails-{{ $key }}">
                                        <div class="details-content">
                                            <div class="details-heading">
                                                <i class="bi bi-file-earmark"></i>
                                                {{ __('app.additional-record-info') }}
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="detail-label fs-6">{{ __('app.uploaded-by') }}</div>
                                                    <div class="detail-value fs-6">
                                                        {{ $record->uploadedBy->name }}
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="detail-label fs-6">{{ __('app.original-name') }}</div>
                                                    <div class="detail-value fs-6">{{ $record->original_name }}</div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="detail-label fs-6">{{ __('app.notes') }}</div>
                                                    <div class="detail-value fs-6">
                                                        {!! empty($record->notes) ? '--' : $record->notes !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {!! $patientRecords->links() !!}
            @else
                <div class="empty-state">
                    <i class="bi bi-file-earmark"></i>
                    <h6 class="fw-bold">{{ __('app.no-records-found') }}</h6>
                    <p class="small mb-0">{{ __('app.no-records-found-info') }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- preview documents --}}
    @include('doctor.modals.preview-record-modal')
    {{-- archive patient record --}}
    @include('doctor.modals.archive-patient-record-modal')
@endsection