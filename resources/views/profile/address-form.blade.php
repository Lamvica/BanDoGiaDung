@extends('layouts.app')

@section('title', isset($address) ? 'Chỉnh sửa địa chỉ' : 'Thêm địa chỉ mới')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i>Thông tin cá nhân
                    </a>
                    <a href="{{ route('profile.addresses') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                    </a>
                    <a href="{{ route('profile.change-password') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-key me-2"></i>Đổi mật khẩu
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-{{ isset($address) ? 'edit' : 'plus' }} me-2"></i>
                        {{ isset($address) ? 'Chỉnh sửa địa chỉ' : 'Thêm địa chỉ mới' }}
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ isset($address) ? route('profile.addresses.update', $address) : route('profile.addresses.store') }}" method="POST">
                        @csrf
                        @if(isset($address))
                            @method('PUT')
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $address->name ?? '') }}" placeholder="Họ và tên" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $address->phone ?? '') }}" placeholder="Số điện thoại" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Tỉnh/Thành phố, Quận/Huyện, Phường/Xã <span class="text-danger">*</span></label>
                                <div class="position-relative" id="vn-address-picker">
                                    <input type="text" class="form-control" id="address_picker_input" placeholder="Tỉnh/ Thành phố, Quận/Huyện, Phường/Xã" readonly required>
                                    <input type="hidden" name="province_code" id="province_code" value="{{ old('province_code', $address->province_code ?? '') }}">
                                    <input type="hidden" name="district_code" id="district_code" value="{{ old('district_code', $address->district_code ?? '') }}">
                                    <input type="hidden" name="ward_code" id="ward_code" value="{{ old('ward_code', $address->ward_code ?? '') }}">
                                    <div class="picker-panel card" id="address_picker_panel" style="display:none; position:absolute; left:0; right:0; top:100%; z-index:1050;">
                                        <div class="card-header bg-white border-bottom-0">
                                            <ul class="nav nav-tabs" id="pickerTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="tab-province" data-bs-toggle="tab" data-bs-target="#pane-province" type="button" role="tab">Tỉnh/Thành phố</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="tab-district" data-bs-toggle="tab" data-bs-target="#pane-district" type="button" role="tab" disabled>Quận/Huyện</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="tab-ward" data-bs-toggle="tab" data-bs-target="#pane-ward" type="button" role="tab" disabled>Phường/Xã</button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="card-body" style="max-height:320px; overflow:auto;">
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="pane-province" role="tabpanel">
                                                <select id="select-provinces" class="form-select"></select>
                                                </div>
                                                <div class="tab-pane fade" id="pane-district" role="tabpanel">
                                                    <div id="list-districts" class="list-group"></div>
                                                </div>
                                                <div class="tab-pane fade" id="pane-ward" role="tabpanel">
                                                    <div id="list-wards" class="list-group"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('province_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                @error('district_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                @error('ward_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            
                            
                            <div class="col-12 mb-3">
                                <label class="form-label d-block mb-2">Loại địa chỉ:</label>
                                <div class="btn-group" role="group" aria-label="Loại địa chỉ">
                                    <input type="radio" class="btn-check" name="type" id="type_home" value="home" {{ old('type', $address->type ?? 'home') === 'home' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-secondary" for="type_home">Nhà Riêng</label>
                                    <input type="radio" class="btn-check" name="type" id="type_office" value="office" {{ old('type', $address->type ?? '') === 'office' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary" for="type_office">Văn Phòng</label>
                                </div>
                                @error('type')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-2">
                                <label for="address" class="form-label">Địa chỉ cụ thể <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Địa chỉ cụ thể" required>{{ old('address', $address->address ?? '') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <button type="button" id="openMapBtn" class="btn btn-outline-secondary">
                                    <i class="fas fa-plus me-1"></i> Thêm vị trí
                                </button>
                            </div>
                            <div class="col-12 mb-3" id="mapContainer" style="display:none;">
                                <div id="pickMap" style="height: 300px; border-radius: 8px;"></div>
                                <small class="text-muted">Chạm vào bản đồ để chọn vị trí. Địa chỉ sẽ được điền tự động.</small>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" {{ old('is_default', $address->is_default ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_default">
                                        Đặt làm địa chỉ mặc định
                                    </label>
                                </div>
                                <div class="form-text">Địa chỉ mặc định sẽ được sử dụng khi thanh toán</div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('profile.addresses') }}" class="btn btn-secondary me-2">Trở Lại</a>
                            <button type="submit" class="btn btn-primary">Hoàn thành</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('address_picker_input');
    const panel = document.getElementById('address_picker_panel');
    const tabProvince = document.getElementById('tab-province');
    const tabDistrict = document.getElementById('tab-district');
    const tabWard = document.getElementById('tab-ward');
    const listProvinces = document.getElementById('select-provinces');
    const listDistricts = document.getElementById('list-districts');
    const listWards = document.getElementById('list-wards');
    const provinceCodeInput = document.getElementById('province_code');
    const districtCodeInput = document.getElementById('district_code');
    const wardCodeInput = document.getElementById('ward_code');

    input.addEventListener('click', () => { panel.style.display = 'block'; if (!listProvinces?.dataset.loaded) loadProvinces(); });
    // Nạp sẵn danh sách tỉnh để khi mở panel là có ngay
    if (!listProvinces?.dataset.loaded) { loadProvinces(); }
    document.addEventListener('click', (e) => { if (!panel.contains(e.target) && e.target !== input) panel.style.display = 'none'; });

    async function loadProvinces(){
        if (!listProvinces) return;
        listProvinces.innerHTML = '<option value="">-- Chọn tỉnh/thành phố --</option>';
        const res = await fetch('/api/address/provinces');
        const json = await res.json();
        if (json.success){
            json.data.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.code; opt.textContent = p.name;
                listProvinces.appendChild(opt);
            });
            if (!listProvinces.dataset.bound) {
                listProvinces.addEventListener('change', function(){
                    const code = this.value; const name = this.options[this.selectedIndex]?.textContent || '';
                    if (code) selectProvince({ code, name });
                });
                listProvinces.dataset.bound = '1';
            }
            listProvinces.dataset.loaded = '1';
        }
    }
    async function selectProvince(p){
        provinceCodeInput.value = p.code; districtCodeInput.value=''; wardCodeInput.value='';
        input.value = p.name;
        await loadDistricts(p.code);
        new bootstrap.Tab(tabDistrict).show(); tabDistrict.disabled=false; tabWard.disabled=true;
    }
    async function loadDistricts(code){
        listDistricts.innerHTML=''; listWards.innerHTML='';
        const res = await fetch(`/api/address/districts?province_code=${code}`);
        const json = await res.json();
        if (json.success){
            json.data.forEach(d => {
                const a = document.createElement('button'); a.type='button'; a.className='list-group-item list-group-item-action'; a.textContent=d.name; a.dataset.code=d.code;
                a.onclick = () => selectDistrict(d, a);
                listDistricts.appendChild(a);
            });
        }
    }
    async function selectDistrict(d, el){
        listDistricts.querySelectorAll('.active').forEach(n=>n.classList.remove('active')); el.classList.add('active');
        districtCodeInput.value = d.code; wardCodeInput.value='';
        const provinceText = listProvinces?.options?.[listProvinces.selectedIndex]?.textContent || input.value.split(',')[0] || '';
        input.value = [provinceText, d.name].filter(Boolean).join(', ');
        await loadWards(d.code);
        new bootstrap.Tab(tabWard).show(); tabWard.disabled=false;
    }
    async function loadWards(code){
        listWards.innerHTML='';
        const res = await fetch(`/api/address/wards?district_code=${code}`);
        const json = await res.json();
        if (json.success){
            json.data.forEach(w => {
                const a = document.createElement('button'); a.type='button'; a.className='list-group-item list-group-item-action'; a.textContent=w.name; a.dataset.code=w.code;
                a.onclick = () => selectWard(w, a);
                listWards.appendChild(a);
            });
        }
    }
    function selectWard(w, el){
        listWards.querySelectorAll('.active').forEach(n=>n.classList.remove('active')); el.classList.add('active');
        wardCodeInput.value = w.code;
        const provinceText = listProvinces?.options?.[listProvinces.selectedIndex]?.textContent || input.value.split(',')[0] || '';
        const districtText = listDistricts.querySelector('.active')?.textContent || '';
        input.value = [provinceText, districtText, w.name].filter(Boolean).join(', ');
        panel.style.display = 'none';
    }

    // Map toggle and picker
    let map, marker;
    const mapBtn = document.getElementById('openMapBtn');
    const mapWrap = document.getElementById('mapContainer');
    mapBtn.addEventListener('click', function(){
        mapWrap.style.display = mapWrap.style.display === 'none' ? 'block' : 'none';
        if (mapWrap.style.display === 'block' && !map) {
            map = L.map('pickMap').setView([10.762622, 106.660172], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            map.on('click', onMapClick);
            // Try geolocation
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(pos => {
                    const { latitude, longitude } = pos.coords;
                    map.setView([latitude, longitude], 15);
                });
            }
        }
        setTimeout(() => { if (map) map.invalidateSize(); }, 300);
    });

    async function onMapClick(e){
        if (marker) { marker.remove(); }
        marker = L.marker(e.latlng).addTo(map);
        // Reverse geocode via Nominatim
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`;
            const res = await fetch(url, { headers: { 'Accept-Language': 'vi' } });
            const data = await res.json();
            if (data && data.display_name) {
                document.getElementById('address').value = data.display_name;
            }
        } catch(err){ console.error(err); }
    }

});
</script>
<style>
#vn-address-picker .picker-panel .list-group-item{ cursor:pointer; }
#vn-address-picker .picker-panel .list-group-item.active{ background:#f5f5f5; }
</style>
@endpush

