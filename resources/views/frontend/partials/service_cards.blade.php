@foreach($services as $service)
    @php
        $isGovt = ($service->sector ?? null)
            ? $service->sector === 'govt'
            : (in_array($service->type, ['police', 'fire_service'])
                || preg_match('/(govt|government|suhrawardy|kurmitola|bsmmu|dhaka medical|sir salimullah|mugda medical|nicvd|nitor|nins|nidch|nimh|tuberculosis hospital)/i', $service->name_en));
        $sector = $isGovt ? 'govt' : 'private';
        $is247 = in_array($service->type, ['police', 'fire_service', 'ambulance'])
            || preg_match('/(emergency|hospital|icu|ambulance|24\/7|central)/i', $service->name_en);

        $serviceDivision = $service->division ?? 'Dhaka';
        $serviceDistrict = $service->district ?? 'Dhaka';
        $districtBn = $divisionsData[$serviceDivision]['districts'][$serviceDistrict]['bn'] ?? $serviceDistrict;
        $districtEn = $divisionsData[$serviceDivision]['districts'][$serviceDistrict]['en'] ?? $serviceDistrict;

        $catInfo = match($service->type) {
            'ambulance' => ['en' => 'Ambulance', 'bn' => 'অ্যাম্বুলেন্স', 'icon' => 'fa-truck-medical', 'class' => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25'],
            'fire_service' => ['en' => 'Fire Service', 'bn' => 'ফায়ার সার্ভিস', 'icon' => 'fa-fire-extinguisher', 'class' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25'],
            'hospital' => ['en' => 'Hospital', 'bn' => 'হাসপাতাল', 'icon' => 'fa-hospital', 'class' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25'],
            'pharmacy' => ['en' => 'Pharmacy', 'bn' => 'ফার্মেসি', 'icon' => 'fa-prescription-bottle-medical', 'class' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25'],
            'police' => ['en' => 'Police', 'bn' => 'পুলিশ', 'icon' => 'fa-building-shield', 'class' => 'bg-secondary bg-opacity-10 text-main border border-secondary border-opacity-25'],
            default => ['en' => ucfirst($service->type), 'bn' => $service->type, 'icon' => 'fa-layer-group', 'class' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25']
        };

        $hasDistance = isset($service->distance_km) && $service->distance_km < 90000;
        $gmapsUrl = ($service->lat && $service->lng)
            ? 'https://maps.google.com/?q=' . $service->lat . ',' . $service->lng
            : 'https://maps.google.com/?q=' . urlencode(($service->name_en ?? $service->name_bn) . ', ' . ($service->address ?? $serviceDistrict));
    @endphp
    <div class="col service-card-item"
         data-lat="{{ $service->lat }}"
         data-lng="{{ $service->lng }}"
         data-name="{{ $service->name_bn ?? $service->name_en }}"
         data-address="{{ $service->address ?? '' }}"
         data-phone="{{ $service->phone }}"
         data-type="{{ $service->type }}">
        <div class="common-service-card h-100 d-flex flex-column p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <span class="service-type-badge py-1 px-2 {{ $catInfo['class'] }}">
                    <i class="fa-solid {{ $catInfo['icon'] }} me-1"></i>
                    <span class="lang" data-en="{{ $catInfo['en'] }}" data-bn="{{ $catInfo['bn'] }}">{{ $catInfo['bn'] }}</span>
                </span>

                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                    @if($hasDistance)
                        <span class="distance-badge py-1 px-2">
                            <i class="fa-solid fa-location-arrow me-1"></i>{{ number_format((float)$service->distance_km, 1) }} <span class="lang" data-en="km" data-bn="কিমি">কিমি</span>
                        </span>
                    @endif
                    @if($is247)
                        <span class="service-type-badge hours-badge py-1 px-2">
                            <i class="fa-solid fa-bolt me-1 text-warning"></i><span class="lang" data-en="24/7" data-bn="২৪/৭">২৪/৭</span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="search-content mb-3">
                <h5 class="service-title service-title-clamp mb-2">
                    <span class="lang" data-en="{{ $service->name_en }}" data-bn="{{ $service->name_bn ?? $service->name_en }}">{{ $service->name_bn ?? $service->name_en }}</span>
                </h5>
                <div class="d-flex align-items-center flex-wrap gap-2 small mb-2" style="line-height: 1.4;">
                    <span class="text-sub fw-semibold">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i><span class="lang" data-en="{{ $districtEn }}" data-bn="{{ $districtBn }}">{{ $districtBn }}</span>
                    </span>
                    <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $isGovt ? 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' : 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' }}" style="font-size: 0.7rem;">
                        <i class="fa-solid {{ $isGovt ? 'fa-building-columns' : 'fa-hospital-user' }} me-1"></i><span class="lang" data-en="{{ $isGovt ? 'Govt' : 'Private' }}" data-bn="{{ $isGovt ? 'সরকারি' : 'বেসরকারি' }}">{{ $isGovt ? 'সরকারি' : 'বেসরকারি' }}</span>
                    </span>
                </div>
                @if($service->address)
                    <div class="service-address text-sub">
                        <i class="fa-solid fa-map-pin text-muted flex-shrink-0 mt-1"></i>
                        <span>{{ $service->address }}</span>
                    </div>
                @endif
            </div>

            <div class="mt-auto pt-3 service-card-footer">
                <div class="d-flex align-items-center gap-2">
                    <a href="tel:{{ $service->phone }}" class="btn btn-dark btn-sm rounded-pill flex-grow-1 fw-bold py-2 px-3 d-inline-flex align-items-center justify-content-center gap-2 service-call-action text-truncate">
                        <i class="fa-solid fa-phone flex-shrink-0"></i>
                        <span class="text-truncate"><span class="lang" data-en="Call" data-bn="কল করুন">কল করুন</span> • {{ $service->phone }}</span>
                    </a>
                    <button type="button" class="btn-card-icon flex-shrink-0"
                        data-bs-toggle="tooltip"
                        title="নম্বর কপি করুন"
                        onclick="copyServicePhone('{{ $service->phone }}', this)">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                    @if($service->lat && $service->lng)
                        <button type="button" class="btn-card-icon flex-shrink-0"
                            data-bs-toggle="tooltip"
                            title="ম্যাপে দেখুন"
                            onclick="openMapModal('{{ $service->lat }}', '{{ $service->lng }}', '{{ addslashes($service->name_en) }}', '{{ addslashes($service->name_bn ?? $service->name_en) }}', '{{ addslashes($service->address ?? '') }}', '{{ addslashes($service->phone ?? '') }}', '{{ $sector }}', this)">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </button>
                    @else
                        <a href="{{ $gmapsUrl }}" target="_blank" rel="noopener noreferrer" class="btn-card-icon flex-shrink-0 text-decoration-none"
                            data-bs-toggle="tooltip"
                            title="গুগল ম্যাপে দিকনির্দেশনা">
                            <i class="fa-solid fa-diamond-turn-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach
