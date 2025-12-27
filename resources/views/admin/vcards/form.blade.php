{{-- resources/views/admin/vcards/form.blade.php --}}
@extends('layouts.admin')
@section('title', $mode==='create' ? 'Tambah Vcard' : 'Edit Vcard')
@section('content')
<form method="post" enctype="multipart/form-data"
      action="{{ $mode==='create' ? route('admin.vcards.store') : route('admin.vcards.update', $v) }}">
  @csrf
  @if($mode==='edit') @method('PUT') @endif

  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label d-block">Foto</label>
      @php
        $photo = $v->photo_path ? asset('storage/'.$v->photo_path) : asset('vcard-assets/img/default-avatar.png');
      @endphp
      <img src="{{ $photo }}" class="rounded mb-2" style="width:100%;object-fit:cover;aspect-ratio:1/1">
      <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
      @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-9">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Slug (URL)</label>
          <input type="text" name="slug" value="{{ old('slug',$v->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="aguss">
          @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <small class="text-muted">Akan menjadi /v/<strong>slug</strong></small>
        </div>
        <div class="col-md-8">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="full_name" value="{{ old('full_name',$v->full_name) }}" class="form-control @error('full_name') is-invalid @enderror">
          @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" value="{{ old('first_name',$v->first_name) }}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" value="{{ old('last_name',$v->last_name) }}" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Perusahaan (ORG)</label>
          <input type="text" name="org" value="{{ old('org',$v->org) }}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Jabatan (TITLE)</label>
          <input type="text" name="title" value="{{ old('title',$v->title) }}" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="{{ old('email',$v->email) }}" class="form-control @error('email') is-invalid @enderror">
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Website</label>
          <input type="text" name="website_url" value="{{ old('website_url',$v->website_url) }}" class="form-control" placeholder="www.sda.co.id">
        </div>

        <div class="col-md-4">
          <label class="form-label">Telp Mobile</label>
          <input type="text" name="tel_cell" value="{{ old('tel_cell',$v->tel_cell) }}" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Telp Office</label>
          <input type="text" name="tel_work" value="{{ old('tel_work',$v->tel_work) }}" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Hotline (WA)</label>
          <input type="text" name="tel_hotline" value="{{ old('tel_hotline',$v->tel_hotline) }}" class="form-control">
        </div>

        <div class="col-12">
          <label class="form-label">Alamat</label>
          <textarea name="address" rows="3" class="form-control">{{ old('address',$v->address) }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Google Maps URL</label>
          <input type="url" name="maps_url" value="{{ old('maps_url',$v->maps_url) }}" class="form-control">
        </div>

        <div class="col-md-3 form-check mt-2">
          <input class="form-check-input" type="checkbox" name="active" value="1" id="activeCheck"
                 {{ old('active',$v->active) ? 'checked' : '' }}>
          <label class="form-check-label" for="activeCheck">Active</label>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">{{ $mode==='create' ? 'Simpan' : 'Update' }}</button>
        <a href="{{ route('admin.vcards.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </div>
  </div>
</form>
@endsection
