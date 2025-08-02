@extends('layouts.app')

@section('template_title')
    {{ $client->name ?? __('Show') . " " . __('Client') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Client</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('clients.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Contact Name:</strong>
                                    {{ $client->contact_name }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Contact Email:</strong>
                                    {{ $client->contact_email }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Contact Phone Number:</strong>
                                    {{ $client->contact_phone_number }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Company Name:</strong>
                                    {{ $client->company_name }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Company Address:</strong>
                                    {{ $client->company_address }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Company City:</strong>
                                    {{ $client->company_city }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Company Zip:</strong>
                                    {{ $client->company_zip }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Company Vat:</strong>
                                    {{ $client->company_vat }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
