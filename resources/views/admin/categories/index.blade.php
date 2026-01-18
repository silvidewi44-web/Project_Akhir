@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="container-fluid">
        
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <h3 class="fw-bold text-dark mb-0">Daftar Kategori</h3>
            
            <div class="d-flex gap-2">
                <form action="{{ route('categories.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari kategori..." 
                               value="{{ request('search') }}">
                        
                        @if(request('search'))
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary" title="Reset">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <a href="{{ route('categories.create') }}" class="btn btn-primary text-nowrap">
                    <i class="bi bi-plus-lg"></i> Tambah Kategori
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Nama Kategori</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-sm btn-warning text-white">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form id="deleteForm{{ $category->id }}"
                                                action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete({{ $category->id }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        @if(request('search'))
                                            <i class="bi bi-search fs-1 d-block mb-2 opacity-50"></i>
                                            <h5>Kategori "{{ request('search') }}" tidak ditemukan.</h5>
                                        @else
                                            <i class="bi bi-folder-x fs-1 d-block mb-2 opacity-50"></i>
                                            <h5>Belum ada data kategori.</h5>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    function confirmDelete(id) {
        swal({
            title: "Yakin ingin menghapus?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                // Jika user klik OK, submit form penghapusan
                document.getElementById('deleteForm' + id).submit();
            }
        });
    }
</script>
@endsection