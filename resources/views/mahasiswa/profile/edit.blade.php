@extends('layouts.mahasiswa')

@section('title', 'Pengaturan Profil')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<style>
/* Crop Modal Styles */
.crop-modal-overlay {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(15, 23, 42, 0.7); z-index: 9999;
    display: none; align-items: center; justify-content: center;
    backdrop-filter: blur(4px);
}
.crop-modal-content {
    background: white; padding: 1.5rem; border-radius: 16px;
    width: 90%; max-width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.crop-modal-image-container {
    max-height: 400px; width: 100%; overflow: hidden; margin-bottom: 1rem; border-radius: 8px; background: #f8fafc;
}
.crop-modal-image-container img {
    max-width: 100%; display: block;
}
</style>
@endpush

@section('content')
<div class="dashboard-grid" style="display: block;">
    
    <div class="section-card" style="max-width: 600px; margin: 0 auto; background: white; border-radius: 16px; padding: 2rem; border: 1px solid #f8fafc; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);">
        <div class="section-header" style="margin-top: 0; text-align: center; display: block; margin-bottom: 2rem;">
            <h3>Pengaturan Profil</h3>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">Perbarui foto profil Anda agar mudah dikenali oleh instruktur.</p>
        </div>

        <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="avatar_base64" id="avatarBase64">

            <div style="display: flex; flex-direction: column; align-items: center; gap: 1.5rem; margin-bottom: 2rem;">
                {{-- Current Avatar Preview --}}
                <div style="position: relative; width: 120px; height: 120px; border-radius: 50%; padding: 4px; background: linear-gradient(135deg, #eef2ff, #eff6ff); border: 1px dashed #cbd5e1;">
                    @if($user->avatar && Storage::disk('public')->exists($user->avatar))
                        <img id="previewImage" src="{{ Storage::url($user->avatar) }}" alt="Avatar Preview" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    @else
                        <img id="previewImage" src="https://ui-avatars.com/api/?name={{ urlencode($user->nama) }}&background=0D8ABC&color=fff&size=200" alt="Avatar Preview" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    @endif
                    <label for="avatarInput" style="position: absolute; bottom: 0; right: 0; background: #2563eb; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: all 0.2s;">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                
                {{-- File Input --}}
                <div style="text-align: center; width: 100%;">
                    <input type="file" name="avatar" id="avatarInput" accept="image/png, image/jpeg, image/jpg" style="display: none;" onchange="previewFile()">
                    <span id="fileName" style="display: block; font-size: 0.8rem; color: #94a3b8; margin-bottom: 0.5rem;">Belum ada file dipilih</span>
                    <small style="color: #64748b; font-size: 0.75rem;">Maksimal 2MB. Format: JPG, JPEG, PNG</small>
                    @error('avatar')
                        <div style="color: #ef4444; font-size: 0.75rem; font-weight: 600; margin-top: 0.5rem; padding: 0.5rem; background: #fef2f2; border-radius: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem;">
                <a href="{{ route('mahasiswa.dashboard') }}" style="display: inline-block; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem; color: #475569; background: #f1f5f9; text-decoration: none; margin-right: 0.5rem; transition: all 0.2s;">Kembali</a>
                <button type="submit" style="display: inline-block; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem; color: white; background: #2563eb; border: none; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 8px rgba(37,99,235,0.2);">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

{{-- Crop Modal --}}
<div class="crop-modal-overlay" id="cropModal">
    <div class="crop-modal-content">
        <h4 style="margin-top:0; margin-bottom: 1rem; font-size:1.1rem; color: #0f172a;"><i class="fas fa-crop-alt" style="color:#2563eb; margin-right:5px;"></i> Atur Posisi Foto</h4>
        <div class="crop-modal-image-container">
            <img id="cropperImage" src="" alt="Pict">
        </div>
        <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
            <button type="button" onclick="closeCropModal()" style="padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem; color: #475569; background: #e2e8f0; border: none; cursor: pointer; transition: all 0.2s;">Batal</button>
            <button type="button" onclick="processCrop()" style="padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem; color: white; background: #2563eb; border: none; cursor: pointer; box-shadow: 0 2px 5px rgba(37,99,235,0.2); transition: all 0.2s;">
                <i class="fas fa-check"></i> Potong & Gunakan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    let cropper;
    const avatarInput = document.getElementById('avatarInput');
    const cropModal = document.getElementById('cropModal');
    const cropperImage = document.getElementById('cropperImage');
    const previewImage = document.getElementById('previewImage');
    const avatarBase64 = document.getElementById('avatarBase64');
    const fileNameSpan = document.getElementById('fileName');

    avatarInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(event) {
                cropperImage.src = event.target.result;
                cropModal.style.display = 'flex';
                
                if (cropper) cropper.destroy();
                cropper = new Cropper(cropperImage, {
                    aspectRatio: 1, // Memaksa rasio 1:1 (persegi) untuk foto profil
                    viewMode: 1,
                    autoCropArea: 1,
                    background: false
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    function closeCropModal() {
        cropModal.style.display = 'none';
        avatarInput.value = ''; // Reset input so same file can be clicked again
        if (cropper) cropper.destroy();
    }

    function processCrop() {
        if (!cropper) return;
        
        // Ambil hasil crop menjadi data URL resolusi 400x400
        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400
        });
        
        const base64Image = canvas.toDataURL('image/png');
        previewImage.src = base64Image;
        avatarBase64.value = base64Image;
        
        fileNameSpan.innerHTML = '<strong style="color: #0f172a;"><i class="fas fa-check-circle" style="color:#10b981;"></i> Foto telah terbingkai siap disimpan</strong>';
        fileNameSpan.style.color = '#10b981';
        
        closeCropModal();
    }
</script>
@endpush
