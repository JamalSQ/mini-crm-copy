@extends('layouts.app')

@section('template_title')
    {{ $project->name ?? __('Show') . " " . __('Project') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Project</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('projects.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Title:</strong>
                                    {{ $project->title }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Description:</strong>
                                    {{ $project->description }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Client Id:</strong>
                                    {{ $project->client_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>User Id:</strong>
                                    {{ $project->user_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Deadline:</strong>
                                    {{ $project->deadline }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Status:</strong>
                                    {{ $project->status }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
