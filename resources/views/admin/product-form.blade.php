@extends('admin.layouts.app')

@section('title', ($product ? 'Edit' : 'Add') . ' Product - Yanto Shoes Bali Admin')

@section('content')
<div class="container-fluid px-0">

  <!-- Page Header -->
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1" style="font-size: 0.8rem;">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--admin-gold, #dba24c);">Admin</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.products') }}" style="color: var(--admin-gold, #dba24c);">Products</a></li>
          <li class="breadcrumb-item active" aria-current="page" style="color: var(--admin-muted);">{{ $product ? 'Edit' : 'Add' }}</li>
        </ol>
      </nav>
      <h1 class="h3 fw-bold mb-0" style="color: var(--admin-text); font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.85rem;">
        {{ $product ? 'Edit Product' : 'Add Product' }}
      </h1>
    </div>
    <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" style="font-size: 0.85rem; border-color: var(--admin-border); color: var(--admin-text); border-radius: 6px;">
      <i class="bi bi-arrow-left"></i>
      <span>Back to Products</span>
    </a>
  </div>

  @if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <form
    action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
  >
    @csrf
    @if($product) @method('PUT') @endif

    <div class="row g-4">
      <!-- Left Column: Product Details -->
      <div class="col-12 col-lg-8">
        <div class="card p-3 p-md-4">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold" style="font-size: 0.82rem;">Product Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" required placeholder="e.g. Classic Tan Cowboy Boots" value="{{ old('name', $product->name ?? '') }}" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold" style="font-size: 0.82rem;">Series</label>
              <input type="text" class="form-control" name="series" placeholder="e.g. Heritage Classic Series" value="{{ old('series', $product->series ?? '') }}" />
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold" style="font-size: 0.82rem;">Category</label>
              <select class="form-select" name="category_id">
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold" style="font-size: 0.82rem;">Turnaround</label>
              <input type="text" class="form-control" name="turnaround" placeholder="e.g. 6-7 Days" value="{{ old('turnaround', $product->turnaround ?? '') }}" />
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold" style="font-size: 0.82rem;">Leather Material</label>
              <input type="text" class="form-control" name="leather" placeholder="e.g. Full Grain Cowhide" value="{{ old('leather', $product->leather ?? '') }}" />
            </div>
          </div>
        </div>

        @php
          $existingMeasurements = old('custom_measurment', $product->custom_measurment ?? []);
          if (is_string($existingMeasurements)) {
              $existingMeasurements = json_decode($existingMeasurements, true) ?: [];
          }
        @endphp

        <!-- Custom Measurement Card -->
        <div class="card p-3 p-md-4 mt-4">
          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
              <label class="form-label fw-semibold mb-0" style="font-size: 0.9rem;">
                <i class="bi bi-rulers me-1" style="color: var(--admin-gold, #dba24c);"></i> Custom Measurement Criteria
              </label>
              <div class="text-muted" style="font-size: 0.75rem;">
                Tentukan kriteria ukuran khusus untuk produk ini. Kriteria ini akan dimuat otomatis saat pengunjung memilih produk ini di modal WhatsApp.
              </div>
            </div>
            <!-- Preset Buttons -->
            <div class="btn-group btn-group-sm">
              <button type="button" class="btn btn-outline-secondary" id="btnPresetBoots" title="Muat 8 titik ukuran standar sepatu boots">
                <i class="bi bi-magic me-1"></i> Boots (8)
              </button>
              <button type="button" class="btn btn-outline-secondary" id="btnPresetShoes" title="Muat 3 titik ukuran standar sepatu rendah">
                <i class="bi bi-magic me-1"></i> Shoes (3)
              </button>
              <button type="button" class="btn btn-outline-danger" id="btnClearMeasurements" title="Hapus semua kriteria">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </div>

          <!-- Measurement Items Container -->
          <div id="measurementsContainer" class="d-flex flex-column gap-2 mb-3">
            <!-- Will be populated dynamically by JS -->
          </div>

          <!-- Empty State -->
          <div id="measurementsEmpty" class="text-center py-4 px-3 rounded-3" style="display: none; border: 1px dashed var(--admin-border); background: var(--admin-surface-soft);">
            <i class="bi bi-rulers text-muted" style="font-size: 1.8rem;"></i>
            <p class="mb-1 mt-2 text-muted" style="font-size: 0.82rem;">Belum ada kriteria custom measurement untuk produk ini.</p>
            <small class="text-muted" style="font-size: 0.72rem;">Klik tombol "+ Tambah Kriteria" atau pilih preset di atas.</small>
          </div>

          <!-- Add Button -->
          <div class="d-flex justify-content-start mt-2">
            <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2" id="btnAddMeasurement">
              <i class="bi bi-plus-circle"></i>
              <span>Tambah Kriteria Measurement</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Right Column: Images -->
      <div class="col-12 col-lg-4">
        <div class="card p-3 p-md-4">
          <label class="form-label fw-semibold mb-3" style="font-size: 0.82rem;">
            <i class="bi bi-images me-1" style="color: var(--admin-gold);"></i> Product Images
          </label>

          <!-- Existing Images -->
          @if($product && $product->images->count())
          <div class="mb-3">
            <div class="row g-2">
              @foreach($product->images as $img)
              <div class="col-4" id="img-wrap-{{ $img->id }}">
                <div class="position-relative" style="border-radius: 8px; overflow: hidden; border: 1px solid var(--admin-border);">
                  <img src="{{ asset($img->image_path) }}" alt="Product image" style="width: 100%; height: 80px; object-fit: cover;" />
                  <form action="{{ route('admin.products.image.delete', $img) }}" method="POST" class="position-absolute" style="top: 4px; right: 4px;" onsubmit="return confirm('Delete this image?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm p-0 d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; border-radius: 50%; font-size: 0.65rem;">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  </form>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @endif

          <!-- Upload New Images -->
          <div class="upload-zone" id="uploadZone" style="border: 2px dashed var(--admin-border); border-radius: 10px; padding: 1.5rem; text-align: center; cursor: pointer; transition: all 0.2s ease; background: var(--admin-surface-soft);">
            <i class="bi bi-cloud-arrow-up" style="font-size: 2rem; color: var(--admin-gold);"></i>
            <p class="mb-1 mt-2" style="font-size: 0.82rem; color: var(--admin-text); font-weight: 500;">
              Click or drag images here
            </p>
            <small class="text-muted" style="font-size: 0.72rem;">JPG, PNG, WebP, SVG — Max 5MB each, up to 10 files</small>
            <input type="file" name="image_files[]" id="imageInput" multiple accept="image/*" class="d-none" />
          </div>

          <!-- Preview Area -->
          <div id="imagePreview" class="row g-2 mt-2"></div>
        </div>

        @php
          $existingGuides = old('custom_guide', $product->custom_guide ?? []);
          if (is_string($existingGuides)) {
              $existingGuides = json_decode($existingGuides, true) ?: [];
          }
        @endphp

        <!-- Measurement Guide Images Card -->
        <div class="card p-3 p-md-4 mt-4">
          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
              <label class="form-label fw-semibold mb-0" style="font-size: 0.85rem;">
                <i class="bi bi-card-image me-1" style="color: var(--admin-gold);"></i> Measurement Guide Images
              </label>
              <div class="text-muted" style="font-size: 0.72rem;">
                Foto panduan ukuran khusus produk (tampil di modal WhatsApp visitor).
              </div>
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btnPresetGuides" title="Muat 2 foto panduan standar (Foot & Leg Guide)" style="font-size: 0.75rem;">
              <i class="bi bi-magic me-1"></i> Default Guides
            </button>
          </div>

          <!-- Guides List -->
          <div id="guidesContainer" class="d-flex flex-column gap-3 mb-3">
            <!-- Will be populated dynamically by JS -->
          </div>

          <!-- Empty State -->
          <div id="guidesEmpty" class="text-center py-3 px-2 rounded-3 mb-2" style="display: none; border: 1px dashed var(--admin-border); background: var(--admin-surface-soft);">
            <i class="bi bi-images text-muted" style="font-size: 1.5rem;"></i>
            <p class="mb-1 mt-1 text-muted" style="font-size: 0.78rem;">Belum ada foto panduan khusus.</p>
            <small class="text-muted" style="font-size: 0.70rem;">Otomatis menggunakan panduan standar jika kosong.</small>
          </div>

          <!-- Add Guide Button -->
          <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-2 w-100" id="btnAddGuide" style="font-size: 0.8rem;">
            <i class="bi bi-plus-circle"></i>
            <span>Tambah Foto Panduan</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Submit -->
    <div class="d-flex justify-content-end gap-2 mt-4">
      <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary px-4">Cancel</a>
      <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
        <i class="bi bi-save"></i>
        {{ $product ? 'Update Product' : 'Save Product' }}
      </button>
    </div>
  </form>

</div>
@endsection

@push('styles')
<style>
  .upload-zone:hover,
  .upload-zone.dragover {
    border-color: var(--admin-gold) !important;
    background: rgba(219, 162, 76, 0.06) !important;
  }
  .preview-thumb {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--admin-border);
  }
  .preview-thumb img {
    width: 100%;
    height: 80px;
    object-fit: cover;
  }
  .preview-thumb .remove-btn {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #dc3545;
    color: #fff;
    border: none;
    font-size: 0.65rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
</style>
@endpush

@push('scripts')
<script>
  const uploadZone = document.getElementById('uploadZone');
  const imageInput = document.getElementById('imageInput');
  const imagePreview = document.getElementById('imagePreview');

  // Click to open file picker
  uploadZone.addEventListener('click', function() {
    imageInput.click();
  });

  // Drag and drop
  uploadZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    uploadZone.classList.add('dragover');
  });

  uploadZone.addEventListener('dragleave', function() {
    uploadZone.classList.remove('dragover');
  });

  uploadZone.addEventListener('drop', function(e) {
    e.preventDefault();
    uploadZone.classList.remove('dragover');
    if (e.dataTransfer.files.length) {
      imageInput.files = e.dataTransfer.files;
      showPreviews(e.dataTransfer.files);
    }
  });

  // Show file previews
  imageInput.addEventListener('change', function() {
    showPreviews(this.files);
  });

  function showPreviews(files) {
    imagePreview.innerHTML = '';
    Array.from(files).forEach(function(file, index) {
      if (!file.type.startsWith('image/')) return;
      var reader = new FileReader();
      reader.onload = function(e) {
        var col = document.createElement('div');
        col.className = 'col-4';
        col.innerHTML = '<div class="preview-thumb">' +
          '<img src="' + e.target.result + '" alt="Preview" />' +
          '</div>';
        imagePreview.appendChild(col);
      };
      reader.readAsDataURL(file);
    });
  }

  // --- Custom Measurements Builder ---
  const measurementsContainer = document.getElementById('measurementsContainer');
  const measurementsEmpty = document.getElementById('measurementsEmpty');
  const btnAddMeasurement = document.getElementById('btnAddMeasurement');
  const btnPresetBoots = document.getElementById('btnPresetBoots');
  const btnPresetShoes = document.getElementById('btnPresetShoes');
  const btnClearMeasurements = document.getElementById('btnClearMeasurements');

  const presetBoots = [
    { name: 'Floor to mid-knee', unit: 'cm' },
    { name: 'Under Knee', unit: 'cm' },
    { name: 'Full Calf', unit: 'cm' },
    { name: 'Calf Height', unit: 'cm' },
    { name: '10 inch from ground', unit: 'cm' },
    { name: 'Ankle', unit: 'cm' },
    { name: 'Heel Amount', unit: 'cm' },
    { name: 'Instep', unit: 'cm' }
  ];

  const presetShoes = [
    { name: 'Foot Length', unit: 'cm' },
    { name: 'Ball Width / Girth', unit: 'cm' },
    { name: 'Instep', unit: 'cm' }
  ];

  const initialMeasurements = @json($existingMeasurements);

  function createMeasurementRow(item, index) {
    item = item || { name: '', unit: 'cm' };
    const row = document.createElement('div');
    row.className = 'measurement-row d-flex align-items-center gap-2 p-2 rounded-2';
    row.style.background = 'var(--admin-surface-soft, rgba(255,255,255,0.03))';
    row.style.border = '1px solid var(--admin-border, rgba(255,255,255,0.1))';

    const safeName = (item.name || '').replace(/"/g, '&quot;');
    const safeUnit = (item.unit || 'cm').replace(/"/g, '&quot;');

    row.innerHTML = `
      <span class="badge bg-secondary-subtle text-secondary px-2 py-1 row-index" style="font-size: 0.75rem; min-width: 32px;">#${index + 1}</span>
      <div class="flex-grow-1">
        <input type="text" class="form-control form-control-sm m-name" name="custom_measurment[${index}][name]" placeholder="Nama Kriteria (misal: Floor to mid-knee, Calf Circumference)" value="${safeName}" required />
      </div>
      <div style="width: 85px;">
        <input type="text" class="form-control form-control-sm m-unit" name="custom_measurment[${index}][unit]" placeholder="Unit" value="${safeUnit}" />
      </div>
      <button type="button" class="btn btn-outline-danger btn-sm p-1 btn-remove-m" title="Hapus kriteria ini" style="width: 30px; height: 30px;">
        <i class="bi bi-x-lg"></i>
      </button>
    `;

    row.querySelector('.btn-remove-m').addEventListener('click', function() {
      row.remove();
      updateIndexes();
    });

    return row;
  }

  function updateIndexes() {
    const rows = measurementsContainer.querySelectorAll('.measurement-row');
    if (rows.length === 0) {
      measurementsEmpty.style.display = 'block';
    } else {
      measurementsEmpty.style.display = 'none';
    }

    rows.forEach((row, i) => {
      row.querySelector('.row-index').textContent = '#' + (i + 1);
      row.querySelector('.m-name').name = `custom_measurment[${i}][name]`;
      row.querySelector('.m-unit').name = `custom_measurment[${i}][unit]`;
    });
  }

  function addRow(item) {
    const count = measurementsContainer.querySelectorAll('.measurement-row').length;
    const row = createMeasurementRow(item, count);
    measurementsContainer.appendChild(row);
    updateIndexes();
    return row;
  }

  function loadList(list) {
    measurementsContainer.innerHTML = '';
    if (Array.isArray(list) && list.length > 0) {
      list.forEach(item => addRow(item));
    }
    updateIndexes();
  }

  if (btnAddMeasurement) {
    btnAddMeasurement.addEventListener('click', function() {
      const row = addRow({ name: '', unit: 'cm' });
      row.querySelector('.m-name').focus();
    });
  }

  if (btnPresetBoots) {
    btnPresetBoots.addEventListener('click', function() {
      if (measurementsContainer.querySelectorAll('.measurement-row').length > 0) {
        if (!confirm('Ganti kriteria saat ini dengan Preset Boots (8 titik)?')) return;
      }
      loadList(presetBoots);
    });
  }

  if (btnPresetShoes) {
    btnPresetShoes.addEventListener('click', function() {
      if (measurementsContainer.querySelectorAll('.measurement-row').length > 0) {
        if (!confirm('Ganti kriteria saat ini dengan Preset Shoes (3 titik)?')) return;
      }
      loadList(presetShoes);
    });
  }

  if (btnClearMeasurements) {
    btnClearMeasurements.addEventListener('click', function() {
      if (confirm('Hapus semua kriteria measurement?')) {
        loadList([]);
      }
    });
  }

  // Initial load
  if (Array.isArray(initialMeasurements) && initialMeasurements.length > 0) {
    loadList(initialMeasurements);
  } else {
    updateIndexes();
  }

  // --- Custom Guides Builder ---
  const guidesContainer = document.getElementById('guidesContainer');
  const guidesEmpty = document.getElementById('guidesEmpty');
  const btnAddGuide = document.getElementById('btnAddGuide');
  const btnPresetGuides = document.getElementById('btnPresetGuides');

  const defaultGuidesPreset = [
    { title: 'Foot Size Guide', image: 'images/foot_size_guide.png' },
    { title: 'Leg Measurement Guide', image: 'images/leg_measure_guide.png' }
  ];

  const initialGuides = @json($existingGuides);

  function createGuideRow(item, index) {
    item = item || { title: 'Measurement Guide', image: '' };
    const row = document.createElement('div');
    row.className = 'guide-row p-2 rounded-2 position-relative';
    row.style.background = 'var(--admin-surface-soft, rgba(255,255,255,0.03))';
    row.style.border = '1px solid var(--admin-border, rgba(255,255,255,0.1))';

    const safeTitle = (item.title || 'Measurement Guide').replace(/"/g, '&quot;');
    const safeImage = (item.image || '').replace(/"/g, '&quot;');
    const previewSrc = safeImage ? (safeImage.startsWith('http') || safeImage.startsWith('/') ? safeImage : ('{{ asset('') }}' + safeImage)) : '';

    row.innerHTML = `
      <div class="d-flex align-items-start gap-2">
        <div class="guide-preview-box" style="width: 54px; height: 54px; border-radius: 6px; overflow: hidden; border: 1px solid var(--admin-border); background: #000; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
          ${safeImage ? `<img src="${previewSrc}" alt="Guide" style="width: 100%; height: 100%; object-fit: cover;" class="guide-img-thumb" />` : `<i class="bi bi-image text-muted" style="font-size: 1.3rem;"></i>`}
        </div>
        <div class="flex-grow-1">
          <input type="text" class="form-control form-control-sm mb-1 guide-title-input" name="custom_guide[${index}][title]" placeholder="Judul Panduan" value="${safeTitle}" required />
          <input type="file" class="form-control form-control-sm guide-file-input" name="custom_guide_files[${index}]" accept="image/*" />
          <input type="hidden" class="guide-hidden-image" name="custom_guide[${index}][image]" value="${safeImage}" />
        </div>
        <button type="button" class="btn btn-outline-danger btn-sm p-1 btn-remove-guide" title="Hapus foto panduan ini" style="width: 28px; height: 28px;">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
    `;

    // Local file preview on change
    const fileInput = row.querySelector('.guide-file-input');
    const previewBox = row.querySelector('.guide-preview-box');
    fileInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          previewBox.innerHTML = `<img src="${e.target.result}" alt="Guide" style="width: 100%; height: 100%; object-fit: cover;" class="guide-img-thumb" />`;
        };
        reader.readAsDataURL(this.files[0]);
      }
    });

    row.querySelector('.btn-remove-guide').addEventListener('click', function() {
      row.remove();
      updateGuideIndexes();
    });

    return row;
  }

  function updateGuideIndexes() {
    const rows = guidesContainer.querySelectorAll('.guide-row');
    if (rows.length === 0) {
      guidesEmpty.style.display = 'block';
    } else {
      guidesEmpty.style.display = 'none';
    }

    rows.forEach((row, i) => {
      row.querySelector('.guide-title-input').name = `custom_guide[${i}][title]`;
      row.querySelector('.guide-file-input').name = `custom_guide_files[${i}]`;
      row.querySelector('.guide-hidden-image').name = `custom_guide[${i}][image]`;
    });
  }

  function addGuideRow(item) {
    const count = guidesContainer.querySelectorAll('.guide-row').length;
    const row = createGuideRow(item, count);
    guidesContainer.appendChild(row);
    updateGuideIndexes();
    return row;
  }

  function loadGuideList(list) {
    guidesContainer.innerHTML = '';
    if (Array.isArray(list) && list.length > 0) {
      list.forEach(item => addGuideRow(item));
    }
    updateGuideIndexes();
  }

  if (btnAddGuide) {
    btnAddGuide.addEventListener('click', function() {
      const row = addGuideRow({ title: '', image: '' });
      row.querySelector('.guide-title-input').focus();
    });
  }

  if (btnPresetGuides) {
    btnPresetGuides.addEventListener('click', function() {
      if (guidesContainer.querySelectorAll('.guide-row').length > 0) {
        if (!confirm('Ganti foto panduan saat ini dengan Default Guides?')) return;
      }
      loadGuideList(defaultGuidesPreset);
    });
  }

  // Initial load guides
  if (Array.isArray(initialGuides) && initialGuides.length > 0) {
    loadGuideList(initialGuides);
  } else {
    updateGuideIndexes();
  }
</script>
@endpush
