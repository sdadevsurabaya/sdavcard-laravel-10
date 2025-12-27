@extends('layouts.admin')
@section('title','VCards')

@section('content')
<div class="card shadow-sm">
  <div class="card-header">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <h5 class="mb-0"><i class="fa-solid fa-address-card me-2"></i>Daftar VCards</h5>
      <div class="d-flex gap-2">
        <form method="get" class="d-flex">
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="fa fa-search"></i></span>
            <input type="search" name="q" value="{{ $q }}" class="form-control" style="width:260px"
                   placeholder="Cari nama / slug / email / org...">
          </div>
        </form>
        <a href="{{ route('admin.vcards.create') }}" class="btn btn-primary">
          <i class="fa fa-plus me-1"></i> Tambah
        </a>
      </div>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 table-nowrap">
        <thead class="table-light">
          <tr>
            <th style="width:56px">Foto</th>
            <th>Nama</th>
            <th>Slug</th>
            <th>Org / Jabatan</th>
            <th>Kontak</th>
            <th>Status</th>
            <th class="text-end sticky-actions">Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($vcards as $v)
          @php
            $photo = $v->photo_path ? asset('storage/'.$v->photo_path) : asset('vcard-assets/img/default-avatar.png');
          @endphp
          <tr>
            <td><img src="{{ $photo }}" class="avatar-sm" alt=""></td>
            <td>
              <div class="fw-semibold">{{ $v->full_name }}</div>
              <div class="text-muted small">{{ $v->email ?: '—' }}</div>
            </td>
            <td><code>{{ $v->slug }}</code></td>
            <td>
              <div>{{ $v->org ?: '—' }}</div>
              <div class="text-muted small">{{ $v->title ?: '—' }}</div>
            </td>
            <td class="small">
              {{ $v->tel_cell ?: '—' }}<br>
              {{ $v->tel_work ?: '—' }}
            </td>
            <td>
              @if($v->active)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge text-bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end sticky-actions">
              <div class="d-inline-flex gap-1">
                <a class="btn btn-outline-secondary btn-icon" target="_blank" title="Lihat publik"
                   data-bs-toggle="tooltip" href="{{ url('/v/'.$v->slug) }}">
                  <i class="fa fa-eye"></i>
                </a>
                <a class="btn btn-warning btn-icon" title="Edit" data-bs-toggle="tooltip"
                   href="{{ route('admin.vcards.edit',$v) }}">
                  <i class="fa fa-edit"></i>
                </a>
                <form action="{{ route('admin.vcards.destroy',$v) }}" method="post" class="d-inline"
                      onsubmit="return confirm('Hapus vcard {{ $v->full_name }}?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-icon" title="Hapus" data-bs-toggle="tooltip">
                    <i class="fa fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card-footer d-flex justify-content-between align-items-center">
    <div class="text-muted small">
      Menampilkan {{ $vcards->firstItem() ?? 0 }}–{{ $vcards->lastItem() ?? 0 }} dari {{ $vcards->total() }} data
    </div>
    <div>
      {{ $vcards->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>
@endsection
