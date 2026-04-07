@extends('admin.layout')

@section('title', 'Edit Buku')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 2rem;
        color: white;
    }

    .page-header h1 {
        color: #333;
        font-size: 2rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .breadcrumb {
        color: #333;
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }

    .breadcrumb a {
        color: #333;
        text-decoration: none;
        font-weight: 600;
    }

    .form-container {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
    }

    .form-group label .required {
        color: #dc3545;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.9rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-group small {
        display: block;
        margin-top: 0.25rem;
        color: #666;
        font-size: 0.85rem;
    }

    .form-group .error {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-input-wrapper input[type="file"] {
        display: none;
    }

    .file-input-label {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        border: 2px dashed #ddd;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-input-label:hover {
        border-color: #667eea;
        background: #f8f9fa;
    }

    .file-preview {
        margin-top: 1rem;
        text-align: center;
    }

    .file-preview img {
        max-width: 200px;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .current-cover {
        margin-bottom: 1rem;
        text-align: center;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 5px;
    }

    .current-cover img {
        max-width: 150px;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .current-cover .no-cover {
        font-size: 3rem;
        color: #667eea;
    }

    .current-cover p {
        margin-top: 0.5rem;
        color: #666;
        font-size: 0.9rem;
    }

    .btn {
        padding: 0.9rem 1.8rem;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 1rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #e9ecef;
        color: #495057;
    }

    .btn-secondary:hover {
        background: #dee2e6;
        transform: translateY(-2px);
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #eee;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Edit Buku</h1>
    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
        <a href="{{ route('buku.index') }}">Kelola Buku</a> /
        <span>Edit: {{ $buku->judul }}</span>
    </div>
</div>

<div class="form-container">
    <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul">Judul Buku <span class="required">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
            @error('judul')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="penulis">Penulis <span class="required">*</span></label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
                @error('penulis')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit <span class="required">*</span></label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
                @error('penerbit')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') }}" required>
                @error('tahun_terbit')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori <span class="required">*</span></label>

                <div style="margin-bottom: 1rem; display: flex; gap: 0.5rem; align-items: center;">
                    <input type="text" id="kategori_baru" placeholder="Ketik kategori baru..." style="flex: 1; padding: 0.7rem; border: 2px solid #e9ecef; border-radius: 8px; transition: border-color 0.3s;" onkeypress="if(event.keyCode === 13) { event.preventDefault(); tambahKategoriBaru(); }">
                    <button type="button" class="btn btn-secondary" onclick="tambahKategoriBaru()" id="btnTambahKategori" style="padding: 0.7rem 1.2rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                    <span id="loading-kategori" style="display: none; align-self: center; margin-left: 0.5rem; color: #667eea;"><i class="fas fa-spinner fa-spin"></i></span>
                </div>
                <div id="pesan-kategori" style="display: none; margin-bottom: 0.5rem; font-size: 0.85rem;"></div>

                <div id="kategoriList" style="border: 2px solid #e9ecef; border-radius: 12px; padding: 1.2rem; max-height: 250px; overflow-y: auto; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
                    @foreach($kategori as $kat)
                    @php
                    $isChecked = in_array($kat->id_kategori, old('kategori_ids', $selectedKategori));
                    @endphp
                    <label class="kategori-checkbox-label {{ $isChecked ? 'aktif' : '' }}" data-checked="{{ $isChecked ? 'true' : 'false' }}">
                        <input type="checkbox" name="kategori_ids[]" value="{{ $kat->id_kategori }}" {{ $isChecked ? 'checked' : '' }}>
                        <span><i class="fas fa-tag" style="margin-right: 0.3rem;"></i>{{ $kat->nama_kategori }}</span>
                    </label>

                    @endforeach
                </div>
                <small style="color: #6c757d; margin-top: 0.5rem; display: block;"><i class="fas fa-info-circle"></i> Pilih satu atau lebih kategori untuk buku ini</small>
                @error('kategori_ids')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="harga">Harga <span class="required">*</span></label>
                <input type="number" id="harga" name="harga" value="{{ old('harga', $buku->harga) }}" min="0" step="1000" required>
                <small>Harga dalam rupiah</small>
                @error('harga')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stok">Stok <span class="required">*</span></label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                <small>Jumlah buku tersedia</small>
                @error('stok')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi <span class="required">*</span></label>
            <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            <small>Deskripsi singkat tentang buku</small>
            @error('deskripsi')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="cover">Cover Buku</label>

            <div class="current-cover">
                @if($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover)))
                <img src="{{ asset('uploads/covers/' . $buku->cover) }}" alt="{{ $buku->judul }}" id="currentCoverImage">
                <p><i class="fas fa-image"></i> Cover saat ini</p>
                @else
                <div class="no-cover"><i class="fas fa-book"></i></div>
                <p>Belum ada cover</p>
                @endif
            </div>

            <div class="file-input-wrapper">
                <input type="file" id="cover" name="cover" accept="image/*" onchange="previewImage(event)">
                <label for="cover" class="file-input-label">
                    <div style="text-align: center;">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #667eea; margin-bottom: 0.5rem;"></i>
                        <div><strong>Klik untuk upload cover baru</strong></div>
                        <small>JPG, PNG (Max 2MB) - Opsional jika ingin mengganti</small>
                    </div>
                </label>
            </div>
            <div class="file-preview" id="imagePreview"></div>
            @error('cover')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Buku
            </button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.innerHTML = '<p style="color: #667eea; margin-bottom: 0.5rem;"><i class="fas fa-image"></i> Preview cover baru:</p><img src="' + e.target.result + '" alt="Preview">';
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function tambahKategoriBaru() {
        const inputStr = document.getElementById('kategori_baru').value.trim();
        const pesan = document.getElementById('pesan-kategori');

        if (!inputStr) {
            pesan.innerHTML = '<span style="color: #dc3545;">Nama kategori tidak boleh kosong.</span>';
            pesan.style.display = 'block';
            return;
        }

        document.getElementById('btnTambahKategori').style.display = 'none';
        document.getElementById('loading-kategori').style.display = 'inline-block';
        pesan.style.display = 'none';

        fetch("{{ route('kategori.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    nama_kategori: inputStr
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('btnTambahKategori').style.display = 'inline-flex';
                document.getElementById('loading-kategori').style.display = 'none';

                if (data.success) {
                    const list = document.getElementById('kategoriList');

                    const label = document.createElement('label');
                    label.className = 'kategori-checkbox-label aktif';
                    label.setAttribute('data-checked', 'true');

                    label.innerHTML = `
                    <input type="checkbox" name="kategori_ids[]" value="${data.data.id_kategori}" checked>
                    <span><i class="fas fa-tag" style="margin-right: 0.3rem;"></i>${data.data.nama_kategori}</span>
                `;

                    // attach event listener just like others
                    label.addEventListener('click', function(e) {
                        if (e.target.tagName !== 'INPUT') {
                            const checkbox = this.querySelector('input[type="checkbox"]');
                            checkbox.checked = !checkbox.checked;

                            if (checkbox.checked) {
                                this.classList.add('aktif');
                                this.setAttribute('data-checked', 'true');
                            } else {
                                this.classList.remove('aktif');
                                this.setAttribute('data-checked', 'false');
                            }
                        } else {
                            if (e.target.checked) {
                                this.classList.add('aktif');
                                this.setAttribute('data-checked', 'true');
                            } else {
                                this.classList.remove('aktif');
                                this.setAttribute('data-checked', 'false');
                            }
                        }
                    });

                    list.insertBefore(label, list.firstChild); // Insert at top

                    document.getElementById('kategori_baru').value = '';
                    pesan.innerHTML = '<span style="color: #28a745;">' + data.message + '</span>';
                    pesan.style.display = 'block';

                    setTimeout(() => {
                        pesan.style.display = 'none';
                    }, 3000);
                } else {
                    pesan.innerHTML = '<span style="color: #dc3545;">Terjadi kesalahan atau kategori sudah ada.</span>';
                    pesan.style.display = 'block';
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('btnTambahKategori').style.display = 'inline-flex';
                document.getElementById('loading-kategori').style.display = 'none';
                pesan.innerHTML = '<span style="color: #dc3545;">Kategori mungkin sudah ada atau terjadi error jaringan.</span>';
                pesan.style.display = 'block';
            });
    }

    // Kategori checkbox interactions
    document.addEventListener('DOMContentLoaded', function() {
        const labels = document.querySelectorAll('.kategori-checkbox-label');

        labels.forEach(label => {
            const checkbox = label.querySelector('input[type="checkbox"]');

            // Hover effect
            label.addEventListener('mouseenter', function() {
                if (!checkbox.checked) {
                    this.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                    this.style.color = 'white';
                    this.style.transform = 'translateX(5px)';
                }
            });

            label.addEventListener('mouseleave', function() {
                if (!checkbox.checked) {
                    this.style.background = 'transparent';
                    this.style.color = 'inherit';
                    this.style.transform = 'translateX(0)';
                }
            });

            // Click effect
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    label.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                    label.style.color = 'white';
                } else {
                    label.style.background = 'transparent';
                    label.style.color = 'inherit';
                }
            });
        });
    });
</script>
@endsection