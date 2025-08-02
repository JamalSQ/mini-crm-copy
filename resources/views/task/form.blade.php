<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="title" class="form-label">{{ __('Title') }}</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $task?->title) }}" id="title" placeholder="Title">
            {!! $errors->first('title', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="description" class="form-label">{{ __('Description') }}</label>
            <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description', $task?->description) }}" id="description" placeholder="Description">
            {!! $errors->first('description', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="client_id" class="form-label">{{ __('Choose Client') }}</label>
            <select  name="client_id" class="form-select @error('client_id') is-invalid @enderror" value="{{ old('client_id', $task?->client_id) }}" id="client_id" placeholder="Client Id">
                @foreach($clients as $client)
                 <option value="{{$client->id}}" {{$task->client->id == $client->id ? 'selected':''}}>{{$client->contact_name}}</option>
                @endforeach
            </select>
            {!! $errors->first('client_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="project_id" class="form-label">{{ __('Choose Project') }}</label>
             <select  name="project_id" class="form-select @error('project_id') is-invalid @enderror" value="{{ old('project_id', $task?->project_id) }}" id="project_id" placeholder="Project Id">
                @foreach($projects as $project)
                 <option value="{{$project->id}}" {{$task->project->id == $project->id ? 'selected':''}}>{{$project->title}}</option>
                @endforeach
            </select>
            {!! $errors->first('project_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="user_id" class="form-label">{{ __('Choose User') }}</label>
             <select  name="user_id" class="form-select @error('user_id') is-invalid @enderror" value="{{ old('user_id', $task?->user_id) }}" id="user_id" placeholder="User Id">
                @foreach($users as $user)
                 <option value="{{$user->id}} {{$task->user->id == $user->id ? 'selected':''}}">{{$user->name}}</option>
                @endforeach
            </select>
            {!! $errors->first('user_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="deadline" class="form-label">{{ __('Deadline') }}</label>
            <input type="date" name="deadline" class="form-control @error('deadline') is-invalid @enderror" value="{{ old('deadline', $task?->deadline?->format('Y-m-d'))}}" id="deadline" placeholder="Deadline">
            {!! $errors->first('deadline', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="status" class="form-label">{{ __('Status') }}</label>
            <input type="text" name="status" class="form-control @error('status') is-invalid @enderror" value="{{ old('status', $task?->status) }}" id="status" placeholder="Status">
            {!! $errors->first('status', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>