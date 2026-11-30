
<footer class="app-footer desktop-footer w-100 mt-5 d-none d-lg-block">
    <div class="site-main-container py-5">
        <div class="row g-4 g-xl-5 align-items-start">
            
            <div class="col-lg-4 col-md-6 col-12">
                <div class="d-flex align-items-center gap-1 mb-3">
                    <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" class="desktop-brand-badge">
                    <span class="desktop-brand-title lang" data-en="Proyojon" data-bn="প্রয়োজন">প্রয়োজন</span>
                </div>
                <p class="text-sub small pe-lg-4 mb-3 lang" style="line-height: 1.65;" data-en="Proyojon is an open emergency response and citizen support network in Bangladesh. Instantly find nearest police stations, ambulances, fire brigades, hospitals, and voluntary blood donors in your area." data-bn="প্রয়োজন একটি উন্মুক্ত জরুরি সেবা ও নাগরিক সহায়তা প্ল্যাটফর্ম। আপনার এলাকায় নিকটস্থ পুলিশ থানা, অ্যাম্বুলেন্স, ফায়ার সার্ভিস, হাসপাতাল ও রক্তদাতাদের তথ্য পান নিমিষেই।">
                    প্রয়োজন একটি উন্মুক্ত জরুরি সেবা ও নাগরিক সহায়তা প্ল্যাটফর্ম। আপনার এলাকায় নিকটস্থ পুলিশ থানা, অ্যাম্বুলেন্স, ফায়ার সার্ভিস, হাসপাতাল ও রক্তদাতাদের তথ্য পান নিমিষেই।
                </p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="tel:999" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-phone"></i> <span class="lang" data-en="999 Emergency" data-bn="৯৯৯ জাতীয় জরুরি">৯৯৯ জাতীয় জরুরি</span>
                    </a>
                    <a href="tel:333" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-phone"></i> <span class="lang" data-en="333 Citizen Info" data-bn="৩৩৩ সরকারি সেবা">৩৩৩ সরকারি সেবা</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="fw-bold mb-3 text-main lang" data-en="Emergency Services" data-bn="জরুরি সেবাসমূহ">জরুরি সেবাসমূহ</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ url('/services/police') }}" class="text-decoration-none footer-link lang" data-en="Police Stations" data-bn="থানা ও পুলিশ ফাঁড়ি">থানা ও পুলিশ ফাঁড়ি</a></li>
                    <li><a href="{{ url('/services/ambulance') }}" class="text-decoration-none footer-link lang" data-en="Ambulance Services" data-bn="অ্যাম্বুলেন্স সার্ভিস">অ্যাম্বুলেন্স সার্ভিস</a></li>
                    <li><a href="{{ url('/services/fire_service') }}" class="text-decoration-none footer-link lang" data-en="Fire Brigades" data-bn="ফায়ার সার্ভিস স্টেশন">ফায়ার সার্ভিস স্টেশন</a></li>
                    <li><a href="{{ url('/services/hospital') }}" class="text-decoration-none footer-link lang" data-en="Hospitals & ICU" data-bn="হাসপাতাল ও আইসিইউ">হাসপাতাল ও আইসিইউ</a></li>
                    <li><a href="{{ url('/services/pharmacy') }}" class="text-decoration-none footer-link lang" data-en="24/7 Pharmacies" data-bn="২৪/৭ ফার্মেসি">২৪/৭ ফার্মেসি</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-3 col-6">
                <h6 class="fw-bold mb-3 text-main lang" data-en="Blood & Community" data-bn="ব্লাড ও কমিউনিটি">ব্লাড ও কমিউনিটি</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ url('/blood') }}" class="text-decoration-none footer-link lang" data-en="Blood Bank Home" data-bn="ব্লাড ব্যাংক হোম">ব্লাড ব্যাংক হোম</a></li>
                    <li><a href="{{ url('/blood/donors') }}" class="text-decoration-none footer-link lang" data-en="Find Ready Donors" data-bn="প্রস্তুত রক্তদাতা খুঁজুন">প্রস্তুত রক্তদাতা খুঁজুন</a></li>
                    <li><a href="{{ url('/blood/requests') }}" class="text-decoration-none footer-link lang" data-en="Urgent Blood Requests" data-bn="জরুরি রক্তের আবেদন">জরুরি রক্তের আবেদন</a></li>
                    <li><a href="{{ url('/traffic') }}" class="text-decoration-none footer-link lang" data-en="Community Traffic" data-bn="কমিউনিটি ট্রাফিক">কমিউনিটি ট্রাফিক</a></li>
                    <li><a href="{{ route('map') }}" class="text-decoration-none footer-link lang" data-en="Live Map" data-bn="লাইভ ম্যাপ">লাইভ ম্যাপ</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="footer-sos-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 28px; height: 28px; font-size: 0.8rem;">
                            <i class="fa-solid fa-tower-broadcast"></i>
                        </span>
                        <h6 class="fw-bold mb-0 text-main lang" data-en="Emergency SOS" data-bn="জরুরি এসওএস">জরুরি এসওএস</h6>
                    </div>
                    <p class="small text-sub mb-3 lang" style="font-size: 0.8rem; line-height: 1.55;" data-en="In a critical emergency, trigger instant SOS to alert your Family Circle members with your live location." data-bn="মারাত্মক বিপদে অবিলম্বে এসওএস চেপে আপনার ফ্যামিলি সার্কেলের সদস্যদের তাৎক্ষণিক অ্যালার্ট ও লাইভ লোকেশন পাঠান।">
                        মারাত্মক বিপদে অবিলম্বে এসওএস চেপে আপনার ফ্যামিলি সার্কেলের সদস্যদের তাৎক্ষণিক অ্যালার্ট ও লাইভ লোকেশন পাঠান।
                    </p>
                    <button type="button" onclick="triggerSOS()" class="btn footer-sos-btn rounded-pill px-3 py-2 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> <span class="lang" data-en="Trigger SOS Alert" data-bn="এসওএস অ্যালার্ট পাঠান">এসওএস অ্যালার্ট পাঠান</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="footer-disclaimer-box p-3 rounded-4 mt-4">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-shield-halved text-primary flex-shrink-0"></i>
                <div class="text-sub small" style="line-height: 1.6;">
                    <span class="lang" data-en="Information Notice: Proyojon is an open citizen information directory. All helpline numbers, including 999 and 333, are in the public domain. This platform is not a government or law enforcement agency." data-bn="তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
                </div>
            </div>
        </div>

        <div class="border-top mt-4 pt-4 d-flex flex-wrap justify-content-between align-items-center small text-sub">
            <div>
                <span class="lang" data-en="© {{ date('Y') }} Proyojon. All Rights Reserved. Dedicated to citizen safety in Bangladesh." data-bn="© {{ date('Y') }} প্রয়োজন। সর্বস্বত্ব সংরক্ষিত। বাংলাদেশের নাগরিকদের নিরাপত্তা সহায়তায় নিবেদিত।">© {{ date('Y') }} প্রয়োজন। সর্বস্বত্ব সংরক্ষিত। বাংলাদেশের নাগরিকদের নিরাপত্তা সহায়তায় নিবেদিত।</span>
            </div>
            <div class="d-flex flex-wrap gap-3 mt-2 mt-md-0">
                <a href="{{ route('privacy.policy') }}" class="text-decoration-none footer-link lang" data-en="Privacy Policy" data-bn="গোপনীয়তা নীতি">গোপনীয়তা নীতি</a>
                <a href="{{ route('terms') }}" class="text-decoration-none footer-link lang" data-en="Terms & Conditions" data-bn="শর্তাবলী">শর্তাবলী</a>
                <a href="{{ route('delete.account') }}" class="text-decoration-none footer-link lang" data-en="Delete Account" data-bn="অ্যাকাউন্ট ডিলিট">অ্যাকাউন্ট ডিলিট</a>
            </div>
        </div>
    </div>
</footer>
