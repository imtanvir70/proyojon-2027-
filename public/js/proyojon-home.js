    window.getSwalThemeOptions = function() {
        let isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            background: isDark ? '#1c1c1e' : '#ffffff',
            color: isDark ? '#ffffff' : '#111111',
            confirmButtonColor: '#ff3b30'
        };
    };

    window.calculateDistanceJs = function(lat1, lon1, lat2, lon2) {
        var aLat = Number(lat1), aLon = Number(lon1), bLat = Number(lat2), bLon = Number(lon2);
        if (!isFinite(aLat) || !isFinite(aLon) || !isFinite(bLat) || !isFinite(bLon)) return 9999;
        if (aLat < -90 || aLat > 90 || bLat < -90 || bLat > 90 || aLon < -180 || aLon > 180 || bLon < -180 || bLon > 180) return 9999;
        if ((aLat === 0 && aLon === 0) || (bLat === 0 && bLon === 0)) return 9999;
        const R = 6371;
        const dLat = (bLat - aLat) * Math.PI / 180;
        const dLon = (bLon - aLon) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(aLat * Math.PI / 180) * Math.cos(bLat * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        const dist = parseFloat((R * c).toFixed(1));
        return dist > 1000 ? 9999 : dist;
    };

    window.locationTranslations = {
        'dhaka': { bn: 'ঢাকা', en: 'Dhaka' },
        'gazipur': { bn: 'গাজীপুর', en: 'Gazipur' },
        'narayanganj': { bn: 'নারায়ণগঞ্জ', en: 'Narayanganj' },
        'tangail': { bn: 'টাঙ্গাইল', en: 'Tangail' },
        'narsingdi': { bn: 'নরসিংদী', en: 'Narsingdi' },
        'faridpur': { bn: 'ফরিদপুর', en: 'Faridpur' },
        'kishoreganj': { bn: 'কিশোরগঞ্জ', en: 'Kishoreganj' },
        'manikganj': { bn: 'মানিকগঞ্জ', en: 'Manikganj' },
        'munshiganj': { bn: 'মুন্সীগঞ্জ', en: 'Munshiganj' },
        'gopalganj': { bn: 'গোপালগঞ্জ', en: 'Gopalganj' },
        'madaripur': { bn: 'মাদারীপুর', en: 'Madaripur' },
        'rajbari': { bn: 'রাজবাড়ী', en: 'Rajbari' },
        'shariatpur': { bn: 'শরীয়তপুর', en: 'Shariatpur' },
        'chattogram': { bn: 'চট্টগ্রাম', en: 'Chattogram' },
        'coxs_bazar': { bn: 'কক্সবাজার', en: "Cox's Bazar" },
        'cumilla': { bn: 'কুমিল্লা', en: 'Cumilla' },
        'feni': { bn: 'ফেনী', en: 'Feni' },
        'brahmanbaria': { bn: 'ব্রাহ্মণবাড়িয়া', en: 'Brahmanbaria' },
        'noakhali': { bn: 'নোয়াখালী', en: 'Noakhali' },
        'chandpur': { bn: 'চাঁদপুর', en: 'Chandpur' },
        'lakshmipur': { bn: 'লক্ষ্মীপুর', en: 'Lakshmipur' },
        'rangamati': { bn: 'রাঙ্গামাটি', en: 'Rangamati' },
        'khagrachhari': { bn: 'খাগড়াছড়ি', en: 'Khagrachhari' },
        'bandarban': { bn: 'বান্দরবান', en: 'Bandarban' },
        'rajshahi': { bn: 'রাজশাহী', en: 'Rajshahi' },
        'bogura': { bn: 'বগুড়া', en: 'Bogura' },
        'pabna': { bn: 'পাবনা', en: 'Pabna' },
        'sirajganj': { bn: 'সিরাজগঞ্জ', en: 'Sirajganj' },
        'naogaon': { bn: 'নওগাঁ', en: 'Naogaon' },
        'natore': { bn: 'নাটোর', en: 'Natore' },
        'chapai_nawabganj': { bn: 'চাঁপাইনবাবগঞ্জ', en: 'Chapai Nawabganj' },
        'joypurhat': { bn: 'জয়পুরহাট', en: 'Joypurhat' },
        'khulna': { bn: 'খুলনা', en: 'Khulna' },
        'jashore': { bn: 'যশোর', en: 'Jashore' },
        'kushtia': { bn: 'কুষ্টিয়া', en: 'Kushtia' },
        'jhenaidah': { bn: 'ঝিনাইদহ', en: 'Jhenaidah' },
        'satkhira': { bn: 'সাতক্ষীরা', en: 'Satkhira' },
        'bagerhat': { bn: 'বাগেরহাট', en: 'Bagerhat' },
        'chuadanga': { bn: 'চুয়াডাঙ্গা', en: 'Chuadanga' },
        'magura': { bn: 'মাগুরা', en: 'Magura' },
        'meherpur': { bn: 'মেহেরপুর', en: 'Meherpur' },
        'narail': { bn: 'নড়াইল', en: 'Narail' },
        'barishal': { bn: 'বরিশাল', en: 'Barishal' },
        'patuakhali': { bn: 'পটুয়াখালী', en: 'Patuakhali' },
        'bhola': { bn: 'ভোলা', en: 'Bhola' },
        'pirojpur': { bn: 'পিরোজপুর', en: 'Pirojpur' },
        'barguna': { bn: 'বরগুনা', en: 'Barguna' },
        'jhalokati': { bn: 'ঝালকাঠি', en: 'Jhalokati' },
        'sylhet': { bn: 'সিলেট', en: 'Sylhet' },
        'moulvibazar': { bn: 'মৌলভীবাজার', en: 'Moulvibazar' },
        'habiganj': { bn: 'হবিগঞ্জ', en: 'Habiganj' },
        'sunamganj': { bn: 'সুনামগঞ্জ', en: 'Sunamganj' },
        'rangpur': { bn: 'রংপুর', en: 'Rangpur' },
        'dinajpur': { bn: 'দিনাজপুর', en: 'Dinajpur' },
        'gaibandha': { bn: 'গাইবান্ধা', en: 'Gaibandha' },
        'kurigram': { bn: 'কুড়িগ্রাম', en: 'Kurigram' },
        'nilphamari': { bn: 'নীলফামারী', en: 'Nilphamari' },
        'lalmonirhat': { bn: 'লালমনিরহাট', en: 'Lalmonirhat' },
        'thakurgaon': { bn: 'ঠাকুরগাঁও', en: 'Thakurgaon' },
        'panchagarh': { bn: 'পঞ্চগড়', en: 'Panchagarh' },
        'mymensingh': { bn: 'ময়মনসিংহ', en: 'Mymensingh' },
        'jamalpur': { bn: 'জামালপুর', en: 'Jamalpur' },
        'netrokona': { bn: 'নেত্রকোণা', en: 'Netrokona' },
        'sherpur': { bn: 'শেরপুর', en: 'Sherpur' },
        'mirpur': { bn: 'মিরপুর, ঢাকা', en: 'Mirpur, Dhaka' },
        'dhanmondi': { bn: 'ধানমন্ডি, ঢাকা', en: 'Dhanmondi, Dhaka' },
        'gulshan': { bn: 'গুলশান, ঢাকা', en: 'Gulshan, Dhaka' },
        'uttara': { bn: 'উত্তরা, ঢাকা', en: 'Uttara, Dhaka' },
        'motijheel': { bn: 'মতিঝিল, ঢাকা', en: 'Motijheel, Dhaka' },
        'mohammadpur': { bn: 'মোহাম্মদপুর, ঢাকা', en: 'Mohammadpur, Dhaka' },
        'badda': { bn: 'বাড্ডা, ঢাকা', en: 'Badda, Dhaka' },
        'old_dhaka': { bn: 'পুরান ঢাকা', en: 'Old Dhaka' }
    };
    window.currentSelectedLocKey = window.currentSelectedLocKey || 'mirpur';
    window.isGpsLocation = false;

    window.syncLocationModalState = function() {
        let locKey = window.currentSelectedLocKey || 'mirpur';
        document.querySelectorAll('.area-card-btn').forEach(card => {
            let locId = card.getAttribute('data-loc-id');
            let isCurrent = (locId === locKey && !window.isGpsLocation);
            card.classList.toggle('active-area-card', isCurrent);
            let statusIcon = card.querySelector('.area-status-icon');
            let iconBox = card.querySelector('.area-icon-box');
            if (statusIcon) {
                statusIcon.innerHTML = isCurrent 
                    ? '<i class="fa-solid fa-circle-check text-danger" style="font-size: 0.88rem;"></i>' 
                    : '<i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.65rem;"></i>';
            }
            if (iconBox) {
                if (isCurrent) {
                    iconBox.style.background = '#ef4444';
                    iconBox.style.color = '#ffffff';
                } else {
                    iconBox.style.background = card.getAttribute('data-default-bg') || '#eff6ff';
                    iconBox.style.color = card.getAttribute('data-default-color') || '#2563eb';
                }
            }
        });
    };

    window.filterByDivision = function(divName, btnEl) {
        document.querySelectorAll('.div-filter-btn').forEach(b => {
            b.classList.remove('active', 'btn-danger');
            b.classList.add('btn-light');
        });
        if (btnEl) {
            btnEl.classList.add('active', 'btn-danger');
            btnEl.classList.remove('btn-light');
        }
        let searchInp = document.getElementById('areaModalSearch');
        if (searchInp) searchInp.value = '';
        let items = document.querySelectorAll('.area-card-item');
        let visibleCount = 0;
        items.forEach(el => {
            let itemDiv = el.getAttribute('data-div');
            let matchesDiv = (divName === 'all' || itemDiv === divName);
            if (matchesDiv) {
                el.classList.remove('d-none');
                visibleCount++;
            } else {
                el.classList.add('d-none');
            }
        });
        let noResult = document.getElementById('noAreaResult');
        if (noResult) noResult.classList.toggle('d-none', visibleCount > 0);
    };

    window.filterAreaCards = function(query) {
        query = (query || '').toLowerCase().trim();
        let activeDivBtn = document.querySelector('.div-filter-btn.active');
        let activeDiv = activeDivBtn ? activeDivBtn.getAttribute('data-div') : 'all';
        let items = document.querySelectorAll('.area-card-item');
        let visibleCount = 0;
        items.forEach(el => {
            let itemDiv = el.getAttribute('data-div');
            let name = (el.getAttribute('data-search') || '').toLowerCase();
            let matchesDiv = (query ? true : (activeDiv === 'all' || itemDiv === activeDiv));
            if (matchesDiv && (!query || name.includes(query))) {
                el.classList.remove('d-none');
                visibleCount++;
            } else {
                el.classList.add('d-none');
            }
        });
        let noResult = document.getElementById('noAreaResult');
        if (noResult) {
            noResult.classList.toggle('d-none', visibleCount > 0);
        }
    };

    window.selectAreaLocation = function(locKey, lat, lng, btnEl) {
        window.currentSelectedLocKey = locKey;
        window.isGpsLocation = false;

        document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
        if (btnEl) {
            btnEl.classList.add('active');
            try {
                btnEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } catch(e){}
        } else {
            const activeEl = document.querySelector(`.nearby-loc-chip[data-loc="${locKey}"]`);
            if (activeEl) {
                document.querySelectorAll(`.nearby-loc-chip[data-loc="${locKey}"]`).forEach(el => el.classList.add('active'));
                try {
                    activeEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                } catch(e){}
            }
        }

        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let locMap = window.locationTranslations;
        let locationName = locMap[locKey] ? (isBn ? locMap[locKey].bn : locMap[locKey].en) : locKey;
        document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locationName);

        if (typeof window.syncLocationModalState === 'function') {
            window.syncLocationModalState();
        }

        window.recalculateNearestUnits(lat, lng);
    };

    window.detectUserLocation = function() {
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        if (!navigator.geolocation) {
            if (window.showAppLocationToast) {
                window.showAppLocationToast(
                    isBn ? 'জিপিএস সেবা নেই' : 'GPS Not Available',
                    isBn ? 'আপনার ডিভাইসে জিপিএস সনাক্তকরণ সমর্থিত নয়।' : 'Your device does not support geolocation detection.',
                    'warning'
                );
            }
            return;
        }

        Swal.fire({
            html: `
                <div class="gps-scan-container text-center py-2">
                    <div class="gps-radar-wrapper mb-3 mx-auto position-relative" style="width: 140px; height: 140px;">
                        <svg class="gps-radar-svg" viewBox="0 0 160 160" width="140" height="140">
                            <defs>
                                <radialGradient id="radarGradient" cx="80" cy="80" r="65" fx="80" fy="80" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#ef4444" stop-opacity="0.38"/>
                                    <stop offset="100%" stop-color="#ef4444" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="centerBeaconGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#ef4444" />
                                    <stop offset="100%" stop-color="#b91c1c" />
                                </linearGradient>
                            </defs>
                            <circle cx="80" cy="80" r="70" fill="none" stroke="rgba(239, 68, 68, 0.15)" stroke-width="1.5" stroke-dasharray="4 4" />
                            <circle cx="80" cy="80" r="50" fill="none" stroke="rgba(239, 68, 68, 0.2)" stroke-width="1.5" />
                            <circle cx="80" cy="80" r="30" fill="none" stroke="rgba(239, 68, 68, 0.28)" stroke-width="1.5" />
                            <circle class="radar-ping-ring radar-ring-1" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.12)" stroke="#ef4444" stroke-width="1.5" />
                            <circle class="radar-ping-ring radar-ring-2" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.08)" stroke="#ef4444" stroke-width="1.2" />
                            <circle class="radar-ping-ring radar-ring-3" cx="80" cy="80" r="16" fill="rgba(239, 68, 68, 0.04)" stroke="#ef4444" stroke-width="1" />
                            <line x1="80" y1="10" x2="80" y2="150" stroke="rgba(239, 68, 68, 0.18)" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="10" y1="80" x2="150" y2="80" stroke="rgba(239, 68, 68, 0.18)" stroke-width="1" stroke-dasharray="3 3" />
                            <g class="radar-scanner">
                                <path d="M 80 80 L 80 15 A 65 65 0 0 1 145 80 Z" fill="url(#radarGradient)" />
                                <line x1="80" y1="80" x2="145" y2="80" stroke="#ef4444" stroke-width="2" />
                            </g>
                            <g class="satellite-orbit">
                                <circle cx="130" cy="45" r="4.5" fill="#ef4444" />
                                <circle cx="130" cy="45" r="7.5" fill="none" stroke="#ef4444" stroke-width="1" opacity="0.6" />
                            </g>
                            <circle cx="80" cy="80" r="13" fill="url(#centerBeaconGradient)" />
                            <circle cx="80" cy="80" r="4.5" fill="#ffffff" />
                        </svg>
                    </div>
                    <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill bg-danger-subtle text-danger mb-2" style="font-size: 0.74rem; font-weight: 700;">
                        <span class="spinner-grow spinner-grow-sm" style="width: 8px; height: 8px;" role="status"></span>
                        <span>${isBn ? 'স্যাটেলাইট জিপিএস সংযোগ...' : 'Connecting to Satellites...'}</span>
                    </div>
                    <h5 class="fw-bold text-main mb-1" style="font-size: 1.12rem;">${isBn ? 'লাইভ লোকেশন স্ক্যান হচ্ছে' : 'Scanning Live Location'}</h5>
                    <p class="text-sub small mb-0 px-2" style="font-size: 0.8rem; line-height: 1.4;">
                        ${isBn ? 'আপনার নিখুঁত অবস্থান ও নিকটবর্তী জরুরি সেবার দূরত্ব নির্ণয় করা হচ্ছে' : 'Calculating precise distance to nearest emergency services'}
                    </p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false,
            background: document.documentElement.getAttribute('data-theme') === 'dark' ? '#18181b' : '#ffffff',
            customClass: {
                popup: 'rounded-5 border-0 shadow-lg p-3'
            }
        });

        var gpsPromise = typeof window.getSmartLocation === 'function'
            ? window.getSmartLocation(true)
            : Promise.resolve(null);

        gpsPromise.then((coords) => {
            if (coords && typeof coords.lat === 'number' && !coords.stale) {
                window.isGpsLocation = true;
                document.querySelectorAll('.nearby-loc-chip').forEach(el => el.classList.remove('active'));
                const locLabel = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
                document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locLabel);
                if (typeof window.syncLocationModalState === 'function') {
                    window.syncLocationModalState();
                }
                window.recalculateNearestUnits(coords.lat, coords.lng);

                Swal.fire({
                    html: `
                        <div class="text-center py-2">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-xs" style="width: 58px; height: 58px; background: #ecfdf5; color: #10b981;">
                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <h5 class="fw-bold text-main mb-1" style="font-size: 1.15rem;">${isBn ? 'অবস্থান সনাক্ত সফল!' : 'Location Detected!'}</h5>
                            <p class="text-sub small mb-0" style="font-size: 0.82rem;">
                                ${isBn ? 'নিকটবর্তী সকল জরুরি সেবার দূরত্ব আপডেট করা হয়েছে' : 'Nearest emergency services updated based on your GPS'}
                            </p>
                        </div>
                    `,
                    timer: 1600,
                    showConfirmButton: false,
                    background: document.documentElement.getAttribute('data-theme') === 'dark' ? '#18181b' : '#ffffff',
                    customClass: {
                        popup: 'rounded-5 border-0 shadow-lg p-3'
                    }
                });
            } else {
                Swal.close();
                if (window.showAppLocationToast) {
                    window.showAppLocationToast(
                        isBn ? 'লোকেশন পাওয়া যায়নি' : 'Location Not Found',
                        isBn ? 'অনুগ্রহ করে অ্যাপ সেটিংসে লোকেশন পারমিশন দিন অথবা এলাকা বেছে নিন।' : 'Please allow location permission in app settings or choose an area.',
                        'warning'
                    );
                }
            }
        });
    };

    window.recalculateNearestUnits = function(userLat, userLng) {
        const url = `/nearby-services?lat=${encodeURIComponent(userLat)}&lng=${encodeURIComponent(userLng)}`;
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                const nearestMap = data && data.nearest ? data.nearest : {};
                Object.keys(nearestMap).forEach(type => {
                    const nearest = nearestMap[type];
                    if (!nearest) return;
                    window.updateCardElement('desktop', type, nearest);
                    window.updateCardElement('mobile', type, nearest);
                });
            })
            .catch(() => {});
    };

    window.updateCardElement = function(prefix, type, item) {
        if (!item) return;
        const nameEls = document.querySelectorAll(`[id="${prefix}-name-${type}"]`);
        const addrEls = document.querySelectorAll(`[id="${prefix}-addr-${type}"]`);
        const distEls = document.querySelectorAll(`[id="${prefix}-dist-${type}"]`);
        const phoneEls = document.querySelectorAll(`[id="${prefix}-phone-${type}"]`);

        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';

        nameEls.forEach(nameEl => {
            nameEl.dataset.nameBn = item.name_bn || item.name_en || '';
            nameEl.dataset.nameEn = item.name_en || item.name_bn || '';
            nameEl.textContent = isBn ? (item.name_bn || item.name_en) : (item.name_en || item.name_bn);
            nameEl.title = nameEl.textContent;
        });
        addrEls.forEach(addrEl => {
            let defAddr = isBn ? 'ঢাকা, বাংলাদেশ' : 'Dhaka, Bangladesh';
            addrEl.innerHTML = `<i class="fa-solid fa-location-dot text-danger me-1"></i> ${item.address || defAddr}`;
            addrEl.title = item.address || defAddr;
        });
        distEls.forEach(distEl => {
            var dVal = Number(item.distance_calc);
            if (!isFinite(dVal) || isNaN(dVal) || dVal < 0 || dVal > 1000) {
                distEl.style.display = 'none';
                return;
            }
            distEl.style.display = 'inline-flex';
            distEl.dataset.distance = dVal;
            distEl.innerHTML = `<i class="fa-solid fa-route"></i> ${dVal} ${isBn ? 'কিমি' : 'km'}`;
        });
        phoneEls.forEach(phoneEl => {
            phoneEl.href = `tel:${item.phone}`;
        });
    };

    function handleHomeLangChanged(e, lang) {
        if (!lang && e && e.detail) lang = e.detail.lang;
        if (!lang) lang = localStorage.getItem('app_lang') || 'bn';
        let isBn = lang === 'bn';

        if (window.isGpsLocation) {
            let gpsText = isBn ? 'আপনার জিপিএস অবস্থান' : 'Live GPS Location';
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = gpsText);
        } else if (window.locationTranslations && window.locationTranslations[window.currentSelectedLocKey]) {
            let locText = isBn ? window.locationTranslations[window.currentSelectedLocKey].bn : window.locationTranslations[window.currentSelectedLocKey].en;
            document.querySelectorAll('.current-location-text, .location-text').forEach(el => el.textContent = locText);
        }

        document.querySelectorAll('.service-name-val').forEach(el => {
            if (isBn && el.dataset.nameBn) {
                el.textContent = el.dataset.nameBn;
            } else if (!isBn && el.dataset.nameEn) {
                el.textContent = el.dataset.nameEn;
            }
        });

        document.querySelectorAll('.nearby-dist-chip').forEach(el => {
            if (el.dataset.distance) {
                el.innerHTML = `<i class="fa-solid fa-route"></i> ${el.dataset.distance} ${isBn ? 'কিমি' : 'km'}`;
            }
        });
    }

    document.removeEventListener('appLangChanged', handleHomeLangChanged);
    document.addEventListener('appLangChanged', handleHomeLangChanged);

    window.handleDesktopSearch = function(e) {
        e.preventDefault();
        const service = document.getElementById('desktopServiceType').value;
        const district = document.getElementById('desktopDistrict').value;
        const query = document.getElementById('desktopQuery').value.trim();

        let searchTerm = query;
        if (district) {
            searchTerm = searchTerm ? district + ' ' + searchTerm : district;
        }

        if (service === 'blood') {
            if (district) {
                window.location.href = "/blood/donors?district=" + encodeURIComponent(district);
            } else {
                window.location.href = "/blood";
            }
        } else {
            let url = "/services/" + service;
            if (searchTerm) {
                url += "?search=" + encodeURIComponent(searchTerm);
            }
            window.location.href = url;
        }
    };

    window.openFirstAidModal = function(type) {
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        let isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        let title = '';
        let html = '';

        if (type === 'bleeding') {
            title = isBn ? '🩹 তীব্র রক্তপাত বন্ধের প্রাথমিক নিয়ম' : '🩹 Severe Bleeding Protocol';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. ক্ষতস্থানে সরাসরি চাপ দিন:</strong> পরিষ্কার গজ বা সুতি কাপড় দিয়ে ক্ষতস্থানের ওপর দু'হাত দিয়ে শক্ত করে চেপে ধরে রাখুন।</p>
                    <p><strong>২. ক্ষতস্থান উঁচুতে রাখুন:</strong> হাত বা পায়ে আঘাত হলে তা রোগীর হার্টের চেয়ে উঁচুতে তুলে রাখুন।</p>
                    <p><strong>৩. রক্তভেজা কাপড় সরাবেন না:</strong> প্রথম কাপড় ভিজে গেলে তা না সরিয়ে তার ওপর আরও কাপড় দিয়ে চাপ দিন।</p>
                    <p><strong>৪. অবিলম্বে হাসপাতালে নিন:</strong> রক্তপাত বন্ধ না হলে তাৎক্ষণিক ৯৯৯ ডায়াল করুন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Apply Direct Pressure:</strong> Firmly press clean gauze or sterile cloth directly onto the wound using both hands.</p>
                    <p><strong>2. Elevate Injured Limb:</strong> If an arm or leg is injured, raise it above the heart level if possible.</p>
                    <p><strong>3. Do Not Remove Blood-Soaked Cloth:</strong> Add more layers of cloth on top and maintain constant pressure.</p>
                    <p><strong>4. Seek Immediate Medical Help:</strong> Call 999 or proceed immediately to the nearest hospital emergency room.</p>
                </div>
            `;
        } else if (type === 'cpr') {
            title = isBn ? '🫀 সিপিআর (CPR) ও কার্ডিয়াক অ্যারেস্ট' : '🫀 CPR & Cardiac Emergency';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. সাড়া ও শ্বাস পরীক্ষা করুন:</strong> রোগীকে শক্ত মেঝেতে চিৎ করে শোয়ান। কাঁধে চাপ দিয়ে ডাকুন।</p>
                    <p><strong>২. তাৎক্ষণিক ৯৯৯ বা অ্যাম্বুলেন্স ডাকুন:</strong> জরুরি সাহায্য চেয়ে অন্য কাউকে কল দিতে বলুন।</p>
                    <p><strong>৩. বুকে অবিরাম চাপ (Hands-Only CPR):</strong> বুকের ঠিক মাঝখানে এক হাতের ওপর অন্য হাত রেখে প্রতি মিনিটে ১০০-১২০ বার গতিতে ২ ইঞ্চি গভীরে অবিরাম চাপুন।</p>
                    <p><strong>৪. বিরতিহীন চালিয়ে যান:</strong> অ্যাম্বুলেন্স পৌঁছানো পর্যন্ত সিপিআর বজায় রাখুন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Check Responsiveness:</strong> Place patient flat on their back on a firm surface. Tap shoulders and call loudly.</p>
                    <p><strong>2. Call 999 / Ambulance:</strong> Instruct someone nearby to call emergency services right away.</p>
                    <p><strong>3. Hands-Only Chest Compressions:</strong> Place hands in center of chest and push hard and fast (100–120 bpm, ~2 inches deep).</p>
                    <p><strong>4. Continue Uninterrupted:</strong> Keep performing compressions continuously until paramedics arrive or an AED is ready.</p>
                </div>
            `;
        } else if (type === 'burn') {
            title = isBn ? '🔥 আগুনে পোড়া ও দগ্ধ রোগীর যত্ন' : '🔥 Burn Care Protocol';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>১. বহমান স্বাভাবিক পানি ঢালুন:</strong> পোড়া অংশে অবিলম্বে কমপক্ষে ২০ মিনিট স্বাভাবিক তাপমাত্রার পানি ঢালুন।</p>
                    <p><strong>২. ভুলেও বরফ বা তেল দেবেন না:</strong> পোড়া জায়গায় বরফ, ডিম, টুথপেস্ট বা তেল ব্যবহার মারাত্মক ক্ষতি করে।</p>
                    <p><strong>৩. ফোসকা ফুটো করবেন না:</strong> চামড়ার ফোসকা কখনোই ফুটো করবেন না। পাতলা পরিষ্কার কাপড় দিয়ে আলতো ঢাকুন।</p>
                    <p><strong>৪. বার্ন ইউনিটে নিন:</strong> গভীর বা বড় পোড়ার ক্ষেত্রে দ্রুত বিশেষায়িত বার্ন ইউনিটে নিয়ে যান।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>1. Cool with Running Water:</strong> Immediately run cool or room-temperature water over the burn for at least 20 minutes.</p>
                    <p><strong>2. Never Use Ice or Toothpaste:</strong> Do not apply ice, eggs, butter, oil, or toothpaste as they damage burned tissue.</p>
                    <p><strong>3. Do Not Pop Blisters:</strong> Leave blisters intact to prevent infection. Cover loosely with a clean, sterile cloth.</p>
                    <p><strong>4. Proceed to Burn Unit:</strong> Seek urgent medical attention for deep, extensive, or chemical burns.</p>
                </div>
            `;
        } else if (type === 'stroke') {
            title = isBn ? '🧠 স্ট্রোক চেনার \'FAST\' জীবনরক্ষাকারী টেস্ট' : '🧠 Stroke FAST Recognition';
            html = isBn ? `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>F - Face (মুখ):</strong> রোগীকে হাসতে বলুন। মুখের একপাশ কি ঝুলে পড়ছে?</p>
                    <p><strong>A - Arms (হাত):</strong> দুটি হাত একসাথে ওপরে তুলতে বলুন। একটি হাত কি অবশ হয়ে নেমে যাচ্ছে?</p>
                    <p><strong>S - Speech (কথা):</strong> সহজ কথা বলতে বলুন। কথা কি জড়িয়ে যাচ্ছে বা বুঝতে পারছে না?</p>
                    <p><strong>T - Time (সময়):</strong> এই লক্ষণগুলোর একটিও দেখা দিলে প্রতি মিনিট অমূল্য—অবিলম্বে ৯৯৯ কল দিয়ে স্ট্রোক হাসপাতালে নিন।</p>
                </div>
            ` : `
                <div style="text-align: left; line-height: 1.7; font-size: 0.95rem;">
                    <p><strong>F - Face Drooping:</strong> Ask the person to smile. Does one side of the face droop or feel numb?</p>
                    <p><strong>A - Arm Weakness:</strong> Ask the person to raise both arms. Does one arm drift downward?</p>
                    <p><strong>S - Speech Difficulty:</strong> Ask them to repeat a simple sentence. Is their speech slurred or strange?</p>
                    <p><strong>T - Time to Call 999:</strong> If you observe any of these symptoms, call 999 immediately. Every minute saves brain cells!</p>
                </div>
            `;
        }

        Swal.fire({
            title: title,
            html: html,
            icon: 'info',
            confirmButtonText: isBn ? 'বুঝেছি (Close)' : 'Got It',
            confirmButtonColor: '#ef4444',
            background: isDark ? '#1c1c1e' : '#ffffff',
            color: isDark ? '#ffffff' : '#111111',
            customClass: { popup: 'rounded-4' }
        });
    };

    window.splideInstances = window.splideInstances || {};

    window.initMobileSplides = function() {
        if (typeof Splide === 'undefined') return;

        const splideConfigs = [
            { id: 'mobileNearbySplide', key: 'nearby' },
            { id: 'mobileBloodSplide', key: 'blood' },
            { id: 'mobileTrafficSplide', key: 'traffic' },
            { id: 'mobileMissingSplide', key: 'missing' },
            { id: 'mobileFirstAidSplide', key: 'firstaid' },
        ];

        splideConfigs.forEach(item => {
            const el = document.getElementById(item.id);
            if (!el) return;

            if (window.splideInstances[item.key]) {
                try { window.splideInstances[item.key].destroy(true); } catch(e){}
                window.splideInstances[item.key] = null;
            }

            const slides = el.querySelectorAll('.splide__slide');
            const isMobile = window.innerWidth < 576;
            const isTablet = window.innerWidth < 768;
            if (slides.length >= 2) {
                try {
                    const inst = new Splide(el, {
                        type: 'loop',
                        perPage: isMobile ? 1 : (isTablet ? 2 : 3),
                        focus: isMobile ? 'center' : 0,
                        padding: isMobile ? { left: '12%', right: '15.6%' } : { left: '16px', right: '16px' },
                        gap: '12px',
                        arrows: false,
                        pagination: false,
                        drag: true,
                        flickMaxPages: 1,
                        trimSpace: false,
                        updateOnMove: true,
                        breakpoints: {
                            768: {
                                perPage: 2,
                                padding: { left: '16px', right: '16px' },
                            },
                            576: {
                                perPage: 1,
                                focus: 'center',
                                padding: { left: '12%', right: '15.6%' },
                            }
                        }
                    });
                    inst.mount();
                    window.splideInstances[item.key] = inst;
                } catch(e) {
                    console.warn('Splide mount error for ' + item.id, e);
                }
            } else if (slides.length === 1) {
                try {
                    const inst = new Splide(el, {
                        type: 'slide',
                        perPage: 1,
                        focus: 'center',
                        padding: isMobile ? { left: '14%', right: '14%' } : { left: '16px', right: '16px' },
                        arrows: false,
                        pagination: false,
                        drag: false
                    });
                    inst.mount();
                    window.splideInstances[item.key] = inst;
                } catch(e) {
                    console.warn('Splide mount error for ' + item.id, e);
                }
            }
        });
    };
    window.initNearbySplide = window.initMobileSplides;

    window.updateNearbyChipsMask = function() {
        const c = document.getElementById('nearbyChipsContainer');
        if (!c) return;
        const sl = c.scrollLeft;
        const max = c.scrollWidth - c.clientWidth;
        const leftFade = sl > 6;
        const rightFade = sl < (max - 6);
        let mask = 'none';
        if (leftFade && rightFade) {
            mask = 'linear-gradient(to right, transparent 0%, black 20px, black calc(100% - 20px), transparent 100%)';
        } else if (leftFade) {
            mask = 'linear-gradient(to right, transparent 0%, black 20px, black 100%)';
        } else if (rightFade) {
            mask = 'linear-gradient(to right, black 0%, black calc(100% - 20px), transparent 100%)';
        }
        c.style.maskImage = mask;
        c.style.webkitMaskImage = mask;
    };

    function initHomeView() {
        window.initMobileSplides();
        if (document.getElementById('desktop-name-police') || document.getElementById('mobile-name-police')) {
            if (typeof window.recalculateNearestUnits === 'function') {
                window.recalculateNearestUnits(23.8041, 90.3667);
            }
        }
        const chipsContainer = document.getElementById('nearbyChipsContainer');
        if (chipsContainer && !chipsContainer.dataset.maskBound) {
            chipsContainer.dataset.maskBound = 'true';
            chipsContainer.addEventListener('scroll', window.updateNearbyChipsMask, { passive: true });
            window.updateNearbyChipsMask();
        }
        setTimeout(() => {
            if (window.splideInstances) {
                Object.values(window.splideInstances).forEach(inst => {
                    if (inst && typeof inst.refresh === 'function') {
                        inst.refresh();
                    }
                });
            }
            if (window.updateNearbyChipsMask) {
                window.updateNearbyChipsMask();
            }
        }, 50);
        const locModalEl = document.getElementById('locationModal');
        if (locModalEl && !locModalEl.dataset.synced) {
            locModalEl.dataset.synced = 'true';
            locModalEl.addEventListener('show.bs.modal', function() {
                if (typeof window.renderLocationModalCards === 'function') {
                    window.renderLocationModalCards();
                }
                if (typeof window.syncLocationModalState === 'function') {
                    window.syncLocationModalState();
                }
                let searchInp = document.getElementById('areaModalSearch');
                if (searchInp) {
                    searchInp.value = '';
                    if (typeof window.filterAreaCards === 'function') {
                        window.filterAreaCards('');
                    }
                }
            });
        }
    }

    document.addEventListener('turbo:before-cache', function() {
        if (window.splideInstances) {
            Object.keys(window.splideInstances).forEach(k => {
                if (window.splideInstances[k]) {
                    try { window.splideInstances[k].destroy(true); } catch(e){}
                    window.splideInstances[k] = null;
                }
            });
        }
    });

    document.addEventListener('turbo:load', initHomeView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initHomeView();
    } else {
        document.addEventListener('DOMContentLoaded', initHomeView);
    }