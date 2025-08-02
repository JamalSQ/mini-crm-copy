<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="contact_name" class="form-label">{{ __('Contact Name') }}</label>
            <input type="text" name="contact_name" class="form-control @error('contact_name') is-invalid @enderror" value="{{ old('contact_name', $client?->contact_name) }}" id="contact_name" placeholder="Contact Name">
            {!! $errors->first('contact_name', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="contact_email" class="form-label">{{ __('Contact Email') }}</label>
            <input type="text" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $client?->contact_email) }}" id="contact_email" placeholder="Contact Email">
            {!! $errors->first('contact_email', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="contact_phone_number" class="form-label">{{ __('Contact Phone Number') }}</label>
            <input type="text" name="contact_phone_number" class="form-control @error('contact_phone_number') is-invalid @enderror" value="{{ old('contact_phone_number', $client?->contact_phone_number) }}" id="contact_phone_number" placeholder="Contact Phone Number">
            {!! $errors->first('contact_phone_number', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="company_name" class="form-label">{{ __('Company Name') }}</label>
            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $client?->company_name) }}" id="company_name" placeholder="Company Name">
            {!! $errors->first('company_name', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="company_address" class="form-label">{{ __('Company Address') }}</label>
            <input type="text" name="company_address" class="form-control @error('company_address') is-invalid @enderror" value="{{ old('company_address', $client?->company_address) }}" id="company_address" placeholder="Company Address">
            {!! $errors->first('company_address', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="company_city" class="form-label">{{ __('Company City') }}</label>
            <input type="text" name="company_city" class="form-control @error('company_city') is-invalid @enderror" value="{{ old('company_city', $client?->company_city) }}" id="company_city" placeholder="Company City">
            {!! $errors->first('company_city', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="company_zip" class="form-label">{{ __('Company Zip') }}</label>
            <input type="text" name="company_zip" class="form-control @error('company_zip') is-invalid @enderror" value="{{ old('company_zip', $client?->company_zip) }}" id="company_zip" placeholder="Company Zip">
            {!! $errors->first('company_zip', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="company_vat" class="form-label">{{ __('Company Vat') }}</label>
            <input type="text" name="company_vat" class="form-control @error('company_vat') is-invalid @enderror" value="{{ old('company_vat', $client?->company_vat) }}" id="company_vat" placeholder="Company Vat">
            {!! $errors->first('company_vat', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>